<?php

namespace App\Services;

use Carbon\Carbon;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatsService
{
    private const SCOPE = 'https://www.googleapis.com/auth/datastore';

    public function isConfigured(): bool
    {
        $path = $this->resolvedServiceAccountPath();

        return $path !== null && is_readable($path)
            && is_string(config('firestore.project_id')) && config('firestore.project_id') !== '';
    }

    private function resolvedServiceAccountPath(): ?string
    {
        $path = config('firestore.service_account_path');
        if (! is_string($path) || $path === '') {
            return null;
        }
        if (is_file($path)) {
            return $path;
        }

        $relative = base_path($path);

        return is_file($relative) ? $relative : null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listConversations(string $stationId): array
    {
        $stationId = trim($stationId);
        if ($stationId === '' || ! $this->isConfigured()) {
            return [];
        }

        return cache()->remember('chats_convs_'.md5($stationId), 30, function () use ($stationId) {
            $accessToken = $this->fetchAccessToken();
            if ($accessToken === null) {
                return [];
            }

            $projectId = config('firestore.project_id');
            $docs = $this->queryChatsForParticipant($accessToken, $projectId, $stationId);

            $rows = [];
            foreach ($docs as $doc) {
                if (! is_array($doc)) {
                    continue;
                }
                $chatId = $this->documentIdFromName((string) ($doc['name'] ?? ''));
                if ($chatId === '') {
                    continue;
                }
                $fields = FirestoreFieldDecoder::decodeDocument($doc);

                $userName = $this->stringFrom($fields, ['userName', 'user_name', 'displayName', 'name']);
                $userId = $this->stringFrom($fields, ['userId', 'user_id', 'uid', 'firebase_uid']);
                $lastMessage = $this->stringFrom($fields, ['lastMessage', 'last_message', 'lastMsg', 'lastmessage']);
                $userPhoto = $this->stringFrom($fields, ['userPhoto', 'user_photo', 'photoURL', 'profilePhoto', 'photo_url']);
                $lastAt = $fields['lastMessageAt'] ?? $fields['last_message_at'] ?? $fields['updatedAt'] ?? $fields['updated_at'] ?? null;

                if ($userPhoto !== '' && ! filter_var($userPhoto, FILTER_VALIDATE_URL)) {
                    $userPhoto = '';
                }
                if ($userPhoto === '' && $userId !== '') {
                    $userPhoto = $this->fetchUserPhotoByUid($accessToken, $projectId, $userId) ?? '';
                }

                $rows[] = [
                    'id' => $chatId,
                    'user_id' => $userId,
                    'user_name' => $userName !== '' ? $userName : 'Unknown User',
                    'user_photo' => $userPhoto !== '' ? $userPhoto : null,
                    'last_message' => $lastMessage !== '' ? $lastMessage : null,
                    'last_message_at' => $this->formatTimestamp($lastAt),
                    'last_message_sort' => $this->timestampForSort($lastAt),
                ];
            }

            usort($rows, fn ($a, $b) => ($b['last_message_sort'] ?? 0) <=> ($a['last_message_sort'] ?? 0));

            return $rows;
        });
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function queryChatsForParticipant(string $accessToken, string $projectId, string $stationId): array
    {
        $url = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents:runQuery',
            $projectId,
        );

        $response = Http::withToken($accessToken)
            ->timeout(30)
            ->acceptJson()
            ->asJson()
            ->post($url, [
                'structuredQuery' => [
                    'from' => [['collectionId' => 'chats']],
                    'where' => [
                        'fieldFilter' => [
                            'field' => ['fieldPath' => 'participants'],
                            'op' => 'ARRAY_CONTAINS',
                            'value' => ['stringValue' => $stationId],
                        ],
                    ],
                    'limit' => 300,
                ],
            ]);

        if (! $response->successful()) {
            Log::warning('ChatsService: participant query failed.', [
                'station_id' => $stationId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [];
        }

        $docs = [];
        foreach ((array) $response->json() as $row) {
            if (is_array($row) && isset($row['document']) && is_array($row['document'])) {
                $docs[] = $row['document'];
            }
        }

        return $docs;
    }

    private function stringFrom(array $data, array $keys): string
    {
        foreach ($keys as $k) {
            if (! array_key_exists($k, $data)) {
                continue;
            }
            $v = $data[$k];
            if ($v === null) {
                continue;
            }
            if (is_scalar($v)) {
                return trim((string) $v);
            }
        }

        return '';
    }

    private function formatTimestamp(mixed $raw): ?string
    {
        if ($raw === null || $raw === '') {
            return null;
        }
        try {
            if ($raw instanceof \DateTimeInterface) {
                return Carbon::instance($raw)->diffForHumans();
            }
            if (is_int($raw) || is_float($raw)) {
                $v = (float) $raw;
                if ($v > 1e12) {
                    $v /= 1000.0;
                }

                return Carbon::createFromTimestamp((int) $v)->diffForHumans();
            }
            if (is_string($raw)) {
                return Carbon::parse($raw)->diffForHumans();
            }
        } catch (\Throwable) {
        }

        return null;
    }

    private function timestampForSort(mixed $raw): float
    {
        if ($raw === null || $raw === '') {
            return 0.0;
        }
        try {
            if ($raw instanceof \DateTimeInterface) {
                return (float) $raw->getTimestamp();
            }
            if (is_int($raw) || is_float($raw)) {
                $v = (float) $raw;

                return $v > 1e12 ? $v / 1000.0 : $v;
            }
            if (is_string($raw)) {
                return (float) Carbon::parse($raw)->getTimestamp();
            }
        } catch (\Throwable) {
        }

        return 0.0;
    }

    private function documentIdFromName(string $name): string
    {
        if ($name === '' || ! str_contains($name, '/')) {
            return '';
        }

        return substr($name, strrpos($name, '/') + 1);
    }

    private function fetchAccessToken(): ?string
    {
        $cached = cache()->get('firestore_svc_token');
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        try {
            $credentials = new ServiceAccountCredentials(
                self::SCOPE,
                $this->resolvedServiceAccountPath(),
            );
            $token = $credentials->fetchAuthToken();
            $accessToken = $token['access_token'] ?? null;

            if (is_string($accessToken) && $accessToken !== '') {
                cache()->put('firestore_svc_token', $accessToken, 3300);

                return $accessToken;
            }

            return null;
        } catch (\Throwable $e) {
            Log::error('ChatsService: auth failed.', ['exception' => $e]);

            return null;
        }
    }

    private function fetchUserPhotoByUid(string $accessToken, string $projectId, string $userId): ?string
    {
        return cache()->remember('user_photo_'.md5($userId), 300, function () use ($accessToken, $projectId, $userId) {
            $fieldPath = config('firestore.user_firebase_uid_field', 'firebase_uid');
            $userCollection = config('firestore.users_collection', 'user');

            $url = sprintf(
                'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents:runQuery',
                $projectId,
            );

            $response = Http::withToken($accessToken)
                ->timeout(15)
                ->acceptJson()
                ->asJson()
                ->post($url, [
                    'structuredQuery' => [
                        'from' => [['collectionId' => $userCollection]],
                        'where' => [
                            'fieldFilter' => [
                                'field' => ['fieldPath' => $fieldPath],
                                'op' => 'EQUAL',
                                'value' => ['stringValue' => $userId],
                            ],
                        ],
                        'limit' => 1,
                    ],
                ]);

            if (! $response->successful()) {
                return null;
            }

            $rows = $response->json();
            if (! is_array($rows) || ! isset($rows[0]['document'])) {
                return null;
            }

            $fields = FirestoreFieldDecoder::decodeDocument($rows[0]['document']);

            foreach (['profile', 'Profile'] as $key) {
                if (array_key_exists($key, $fields)) {
                    $url = $this->profileFieldToUrl($fields[$key]);
                    if ($url !== null) {
                        return $url;
                    }
                }
            }

            return null;
        });
    }

    private function profileFieldToUrl(mixed $raw): ?string
    {
        if ($raw === null) {
            return null;
        }
        if (is_string($raw)) {
            $t = trim($raw);
            if ($t === '' || str_starts_with(strtolower($t), 'javascript:') || str_starts_with(strtolower($t), 'data:')) {
                return null;
            }

            return filter_var($t, FILTER_VALIDATE_URL) ? $t : null;
        }
        if (is_array($raw)) {
            if (isset($raw['url'])) {
                $inner = $this->profileFieldToUrl($raw['url']);
                if ($inner !== null) {
                    return $inner;
                }
            }
            foreach ($raw as $item) {
                $inner = $this->profileFieldToUrl($item);
                if ($inner !== null) {
                    return $inner;
                }
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function listCollectionDocuments(string $accessToken, string $projectId, string $collectionId): array
    {
        $base = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents/%s',
            $projectId,
            $collectionId,
        );

        $all = [];
        $pageToken = null;

        do {
            $params = ['pageSize' => 300];
            if ($pageToken !== null) {
                $params['pageToken'] = $pageToken;
            }

            $response = Http::withToken($accessToken)
                ->timeout(30)
                ->acceptJson()
                ->get($base, $params);

            if (! $response->successful()) {
                Log::warning('ChatsService: list documents failed.', [
                    'collection' => $collectionId,
                    'status' => $response->status(),
                ]);

                return [];
            }

            $json = $response->json();
            if (! is_array($json)) {
                break;
            }
            $docs = $json['documents'] ?? [];
            if (is_array($docs)) {
                foreach ($docs as $d) {
                    if (is_array($d)) {
                        $all[] = $d;
                    }
                }
            }
            $pageToken = $json['nextPageToken'] ?? null;
        } while (is_string($pageToken) && $pageToken !== '');

        return $all;
    }
}
