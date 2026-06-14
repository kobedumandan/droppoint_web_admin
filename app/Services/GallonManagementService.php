<?php

namespace App\Services;

use Carbon\Carbon;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GallonManagementService
{
    private const SCOPE = 'https://www.googleapis.com/auth/datastore';

    public function isConfigured(): bool
    {
        $path = $this->resolvedServiceAccountPath();

        return $path !== null && is_readable($path)
            && is_string(config('firestore.project_id')) && config('firestore.project_id') !== '';
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function fetchDeliveredOrdersByStationId(string $stationId): array
    {
        $stationId = trim($stationId);
        if ($stationId === '' || ! $this->isConfigured()) {
            return [];
        }

        $v = (int) cache()->get('gallon_mgmt_version', 0);
        $cacheKey = "gallon_mgmt_v{$v}_".md5($stationId);

        return cache()->remember($cacheKey, 30, function () use ($stationId) {
            $accessToken = $this->fetchAccessToken();
            if ($accessToken === null) {
                return [];
            }

            $projectId = config('firestore.project_id');
            $docs = $this->runQueryDeliveredByStation($accessToken, $projectId, $stationId);
            if ($docs === []) {
                return [];
            }

            $userCache = [];
            $rows = [];

            foreach ($docs as $doc) {
                if (! is_array($doc)) {
                    continue;
                }
                $docId = $this->documentIdFromName((string) ($doc['name'] ?? ''));
                $fields = FirestoreFieldDecoder::decodeDocument($doc);
                $firebaseUid = $this->extractFirebaseUid($fields);

                if ($firebaseUid !== null && ! array_key_exists($firebaseUid, $userCache)) {
                    $userCache[$firebaseUid] = $this->fetchUserByFirebaseUid($accessToken, $projectId, $firebaseUid);
                }

                $userDoc = $firebaseUid !== null ? ($userCache[$firebaseUid] ?? null) : null;
                $rows[] = $this->buildRow($docId, $fields, $userDoc);
            }

            usort($rows, fn ($a, $b) => ($b['delivered_at_sort'] ?? 0) <=> ($a['delivered_at_sort'] ?? 0));

            return $rows;
        });
    }

    public function markGallonsReturned(string $docId): bool
    {
        $docId = trim($docId);
        if ($docId === '' || ! $this->isConfigured()) {
            return false;
        }

        $accessToken = $this->fetchAccessToken();
        if ($accessToken === null) {
            return false;
        }

        $projectId = config('firestore.project_id');
        $url = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents/request_orders/%s?updateMask.fieldPaths=%s&updateMask.fieldPaths=%s',
            $projectId,
            rawurlencode($docId),
            rawurlencode('gallon_status'),
            rawurlencode('gallon_collected_at'),
        );

        $response = Http::withToken($accessToken)
            ->timeout(25)
            ->acceptJson()
            ->asJson()
            ->patch($url, ['fields' => [
                'gallon_status'       => ['stringValue' => 'Collected'],
                'gallon_collected_at' => ['timestampValue' => now()->toIso8601String()],
            ]]);

        if (! $response->successful()) {
            Log::warning('GallonManagementService: markGallonsReturned failed.', [
                'doc_id' => $docId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        }

        cache()->increment('gallon_mgmt_version');

        return true;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function runQueryDeliveredByStation(string $accessToken, string $projectId, string $stationId): array
    {
        $url = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents:runQuery',
            $projectId,
        );

        $response = Http::withToken($accessToken)
            ->timeout(35)
            ->acceptJson()
            ->asJson()
            ->post($url, [
                'structuredQuery' => [
                    'from' => [['collectionId' => 'request_orders']],
                    'where' => [
                        'compositeFilter' => [
                            'op' => 'AND',
                            'filters' => [
                                [
                                    'fieldFilter' => [
                                        'field' => ['fieldPath' => 'transit_status'],
                                        'op' => 'EQUAL',
                                        'value' => ['stringValue' => 'delivered'],
                                    ],
                                ],
                                [
                                    'fieldFilter' => [
                                        'field' => ['fieldPath' => 'station_id'],
                                        'op' => 'EQUAL',
                                        'value' => ['stringValue' => $stationId],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'limit' => 500,
                ],
            ]);

        if (! $response->successful()) {
            Log::warning('GallonManagementService: runQuery failed.', [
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

    /**
     * @param  array<string, mixed>  $orderFields
     * @param  array<string, mixed>|null  $userDoc
     * @return array<string, mixed>
     */
    private function buildRow(string $docId, array $orderFields, ?array $userDoc): array
    {
        $fname = $this->stringFrom($userDoc, ['fname', 'first_name', 'firstName']);
        $lname = $this->stringFrom($userDoc, ['lname', 'last_name', 'lastName']);
        $name = trim($fname.' '.$lname);
        if ($name === '') {
            $name = $this->stringFrom($userDoc, ['name', 'full_name', 'displayName']) ?: 'Unknown';
        }

        $contact = $this->stringFrom($userDoc, ['phone_number', 'Phone_number', 'phoneNumber', 'phone', 'mobile', 'contact']);

        $barangayArea = $this->stringFrom($orderFields, ['barangay', 'Barangay', 'area', 'purok', 'district']);
        if ($barangayArea === '') {
            $barangayArea = $this->stringFrom($userDoc, ['barangay', 'Barangay', 'area', 'purok']);
        }

        $location = $this->stringFrom($userDoc, ['locationLabel', 'location_label', 'address', 'full_address']);
        if ($location === '') {
            $location = $this->stringFrom($orderFields, ['address', 'delivery_address', 'deliveryAddress', 'Spdetails', 'spDetails']);
        }

        $deliveredAtRaw = $orderFields['delivered_at'] ?? $orderFields['deliveredAt'] ?? $orderFields['order_timestamp'] ?? $orderFields['orderTimestamp'] ?? null;
        $deliveredAtTs = $this->timestampToUnix($deliveredAtRaw);
        $deliveredAtDisplay = $deliveredAtTs !== null
            ? Carbon::createFromTimestamp($deliveredAtTs)->timezone(config('app.timezone'))->format('M j, Y')
            : '—';

        $daysSince = $deliveredAtTs !== null
            ? (int) max(0, floor((now()->timestamp - $deliveredAtTs) / 86400))
            : 0;

        if ($daysSince < 3) {
            $status = 'normal';
        } elseif ($daysSince <= 14) {
            $status = 'warning';
        } else {
            $status = 'overdue';
        }

        $gallons = $orderFields['gallons_ordered'] ?? $orderFields['gallonsOrdered'] ?? null;
        $gallons = is_numeric($gallons) ? (int) $gallons : 0;

        $gallonStatusRaw = $this->stringFrom($orderFields, ['gallon_status', 'gallonStatus']);
        $isCollected = strtolower(trim($gallonStatusRaw)) === 'collected';

        $collectedAtRaw = $orderFields['gallon_collected_at'] ?? $orderFields['gallonCollectedAt'] ?? null;
        $collectedAtTs = $this->timestampToUnix($collectedAtRaw);
        $collectedAtDisplay = $collectedAtTs !== null
            ? Carbon::createFromTimestamp($collectedAtTs)->timezone(config('app.timezone'))->format('M j, Y g:i A')
            : null;

        $lat = $this->numberFrom($userDoc ?? [], ['latitude', 'lat']);
        $lng = $this->numberFrom($userDoc ?? [], ['longitude', 'lng', 'lon']);
        if ($lat === null) {
            $lat = $this->numberFrom($orderFields, ['latitude', 'lat', 'delivery_lat']);
        }
        if ($lng === null) {
            $lng = $this->numberFrom($orderFields, ['longitude', 'lng', 'delivery_lng']);
        }

        return [
            'doc_id' => $docId,
            'customer_name' => $name,
            'contact' => $contact !== '' ? $contact : '—',
            'barangay_area' => $barangayArea !== '' ? $barangayArea : '—',
            'location' => $location !== '' ? $location : '—',
            'delivered_at_display' => $deliveredAtDisplay,
            'delivered_at_sort' => $deliveredAtTs,
            'gallons_delivered' => $gallons,
            'days_since_delivery' => $daysSince,
            'status' => $status,
            'is_collected' => $isCollected,
            'gallon_collected_at_display' => $collectedAtDisplay,
            'lat' => $lat,
            'lng' => $lng,
        ];
    }

    private function extractFirebaseUid(array $fields): ?string
    {
        foreach (['firebase_uid', 'firebaseUid', 'user_id', 'userId', 'uid', 'UID'] as $key) {
            if (! array_key_exists($key, $fields)) {
                continue;
            }
            $v = $fields[$key];
            if (! is_string($v) && ! is_int($v)) {
                continue;
            }
            $s = trim((string) $v);
            if ($s === '') {
                continue;
            }
            if (str_contains($s, '/')) {
                $s = substr($s, strrpos($s, '/') + 1);
            }

            return $s !== '' ? $s : null;
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function fetchUserByFirebaseUid(string $accessToken, string $projectId, string $uid): ?array
    {
        return cache()->remember('user_fs_'.md5($uid), 300, function () use ($accessToken, $projectId, $uid) {
            $collection = config('firestore.users_collection', 'user');
            $fieldPath = config('firestore.user_firebase_uid_field', 'firebase_uid');

            $url = sprintf(
                'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents:runQuery',
                $projectId,
            );

            $response = Http::withToken($accessToken)
                ->timeout(25)
                ->acceptJson()
                ->asJson()
                ->post($url, [
                    'structuredQuery' => [
                        'from' => [['collectionId' => $collection]],
                        'where' => [
                            'fieldFilter' => [
                                'field' => ['fieldPath' => $fieldPath],
                                'op' => 'EQUAL',
                                'value' => ['stringValue' => $uid],
                            ],
                        ],
                        'limit' => 1,
                    ],
                ]);

            if (! $response->successful()) {
                return null;
            }

            $rows = $response->json();
            if (! is_array($rows) || $rows === []) {
                return null;
            }
            $first = $rows[0] ?? null;
            if (! is_array($first) || ! isset($first['document'])) {
                return null;
            }

            return FirestoreFieldDecoder::decodeDocument($first['document']);
        });
    }

    private function timestampToUnix(mixed $raw): ?int
    {
        if ($raw === null || $raw === '') {
            return null;
        }
        try {
            if (is_int($raw) || is_float($raw)) {
                $v = (float) $raw;

                return (int) ($v > 1e12 ? $v / 1000 : $v);
            }
            if ($raw instanceof \DateTimeInterface) {
                return $raw->getTimestamp();
            }
            if (is_string($raw)) {
                return Carbon::parse($raw)->getTimestamp();
            }
        } catch (\Throwable) {
        }

        return null;
    }

    private function stringFrom(?array $data, array $keys): string
    {
        if ($data === null) {
            return '';
        }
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

    private function numberFrom(array $data, array $keys): ?float
    {
        foreach ($keys as $k) {
            if (! array_key_exists($k, $data)) {
                continue;
            }
            $v = $data[$k];
            if ($v === null) {
                continue;
            }
            if (is_numeric($v)) {
                return (float) $v;
            }
        }

        return null;
    }

    private function documentIdFromName(string $name): string
    {
        if ($name === '' || ! str_contains($name, '/')) {
            return '';
        }

        return substr($name, strrpos($name, '/') + 1);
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

    private function fetchAccessToken(): ?string
    {
        $cached = cache()->get('firestore_svc_token');
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        try {
            $credentials = new ServiceAccountCredentials(self::SCOPE, $this->resolvedServiceAccountPath());
            $token = $credentials->fetchAuthToken();
            $accessToken = $token['access_token'] ?? null;
            if (is_string($accessToken) && $accessToken !== '') {
                cache()->put('firestore_svc_token', $accessToken, 3300);

                return $accessToken;
            }

            return null;
        } catch (\Throwable $e) {
            Log::error('GallonManagementService: auth failed.', ['exception' => $e]);

            return null;
        }
    }
}
