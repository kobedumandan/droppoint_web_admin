<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FirestoreStationAuthService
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
     * Find a station document by email (stations collection).
     *
     * @return array{id: string, email: string, password: string, photo_url: ?string, lab_results: array<string, float|null>, latitude: ?float, longitude: ?float}|null
     */
    public function findStationByEmail(string $email): ?array
    {
        if (! $this->isConfigured()) {
            Log::warning('FirestoreStationAuthService: missing FIRESTORE_PROJECT_ID or FIREBASE_SERVICE_ACCOUNT_PATH.');

            return null;
        }

        $email = mb_strtolower(trim($email));

        $accessToken = $this->fetchAccessToken();
        if ($accessToken === null) {
            Log::error('FirestoreStationAuthService: could not obtain access token.');

            return null;
        }

        $projectId = config('firestore.project_id');
        $url = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents:runQuery',
            $projectId,
        );

        $response = Http::withToken($accessToken)
            ->timeout(20)
            ->acceptJson()
            ->asJson()
            ->post($url, [
                'structuredQuery' => [
                    'from' => [['collectionId' => 'stations']],
                    'where' => [
                        'fieldFilter' => [
                            'field' => ['fieldPath' => 'email'],
                            'op' => 'EQUAL',
                            'value' => ['stringValue' => $email],
                        ],
                    ],
                    'limit' => 2,
                ],
            ]);

        if (! $response->successful()) {
            Log::warning('FirestoreStationAuthService: runQuery failed.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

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

        $document = $first['document'];
        $name = $document['name'] ?? '';
        $id = is_string($name) && str_contains($name, '/')
            ? substr($name, strrpos($name, '/') + 1)
            : '';

        $fields = $this->decodeFields($document['fields'] ?? []);

        if (isset($rows[1])) {
            Log::notice('FirestoreStationAuthService: multiple stations share the same email; using the first match.');
        }

        $coords = $this->extractStationCoordinates($fields);

        return [
            'id' => $id,
            'email' => isset($fields['email']) ? (string) $fields['email'] : $email,
            'password' => isset($fields['password']) ? (string) $fields['password'] : '',
            'photo_url' => $this->pickProfilePhotoUrl($fields['imageUrls'] ?? null),
            'lab_results' => $this->normalizeLabResults($fields['labResults'] ?? null),
            'latitude' => $coords['latitude'],
            'longitude' => $coords['longitude'],
        ];
    }

    /**
     * @param  array<string, mixed>  $fields
     * @return array{latitude: ?float, longitude: ?float}
     */
    private function extractStationCoordinates(array $fields): array
    {
        $lat = $this->floatFromFields($fields, ['latitude', 'lat']);
        $lng = $this->floatFromFields($fields, ['longitude', 'lng', 'long', 'lon']);

        if ($lat === null || $lng === null) {
            foreach ($fields as $value) {
                if (! is_array($value)) {
                    continue;
                }
                if ($lat === null) {
                    $lat = $this->floatFromFields($value, ['latitude', 'lat']);
                }
                if ($lng === null) {
                    $lng = $this->floatFromFields($value, ['longitude', 'lng', 'long', 'lon']);
                }
                if ($lat !== null && $lng !== null) {
                    break;
                }
            }
        }

        return ['latitude' => $lat, 'longitude' => $lng];
    }

    /**
     * @param  array<string, mixed>  $fields
     * @param  list<string>  $keys
     */
    private function floatFromFields(array $fields, array $keys): ?float
    {
        foreach ($keys as $k) {
            if (! array_key_exists($k, $fields)) {
                continue;
            }
            $v = $fields[$k];
            if (is_int($v) || is_float($v)) {
                return (float) $v;
            }
            if (is_string($v) && is_numeric($v)) {
                return (float) $v;
            }
        }

        return null;
    }

    /**
     * Expects a Firestore map: ph, tds, turbidity, temperature, uvIntensity, volumetricFlowRate.
     *
     * @return array<string, float|null>
     */
    private function normalizeLabResults(mixed $labResults): array
    {
        $keys = ['ph', 'tds', 'turbidity', 'temperature', 'uvIntensity', 'volumetricFlowRate'];
        $empty = array_fill_keys($keys, null);

        if (! is_array($labResults)) {
            return $empty;
        }

        $out = $empty;
        foreach ($keys as $key) {
            if (! array_key_exists($key, $labResults)) {
                continue;
            }
            $raw = $labResults[$key];
            if (is_int($raw) || is_float($raw)) {
                $out[$key] = (float) $raw;
            } elseif (is_string($raw) && is_numeric($raw)) {
                $out[$key] = (float) $raw;
            }
        }

        return $out;
    }

    /**
     * @param  mixed  $imageUrls  Firestore string or array of URLs (e.g. Cloudinary)
     */
    public function pickProfilePhotoUrl(mixed $imageUrls): ?string
    {
        if (is_string($imageUrls)) {
            $t = trim($imageUrls);

            return filter_var($t, FILTER_VALIDATE_URL) ? $t : null;
        }

        if (is_array($imageUrls)) {
            foreach ($imageUrls as $item) {
                if (is_string($item)) {
                    $t = trim($item);
                    if (filter_var($t, FILTER_VALIDATE_URL)) {
                        return $t;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Supports bcrypt hashes stored in Firestore, or legacy plain text (not recommended).
     */
    public function verifyPassword(string $plain, string $stored): bool
    {
        if ($stored === '') {
            return false;
        }

        if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$2b$')) {
            return password_verify($plain, $stored);
        }

        return hash_equals($stored, $plain);
    }

    /**
     * @param  array<string, mixed>  $fields
     * @return array<string, mixed>
     */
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
            Log::error('FirestoreStationAuthService: auth failed.', ['exception' => $e]);

            return null;
        }
    }

    private function decodeFields(array $fields): array
    {
        $out = [];
        foreach ($fields as $key => $value) {
            if (! is_string($key) || ! is_array($value)) {
                continue;
            }
            $out[$key] = $this->decodeValue($value);
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>  $value
     */
    private function decodeValue(array $value): mixed
    {
        if (array_key_exists('stringValue', $value)) {
            return (string) $value['stringValue'];
        }
        if (array_key_exists('integerValue', $value)) {
            return (int) $value['integerValue'];
        }
        if (array_key_exists('doubleValue', $value)) {
            return (float) $value['doubleValue'];
        }
        if (array_key_exists('booleanValue', $value)) {
            return (bool) $value['booleanValue'];
        }
        if (array_key_exists('arrayValue', $value)) {
            $values = $value['arrayValue']['values'] ?? [];
            $out = [];
            if (is_array($values)) {
                foreach ($values as $item) {
                    if (is_array($item)) {
                        $out[] = $this->decodeValue($item);
                    }
                }
            }

            return $out;
        }
        if (array_key_exists('mapValue', $value)) {
            $fields = $value['mapValue']['fields'] ?? [];

            return is_array($fields) ? $this->decodeFields($fields) : [];
        }
        if (array_key_exists('geoPointValue', $value)) {
            $gp = $value['geoPointValue'] ?? [];

            return is_array($gp) ? [
                'latitude' => isset($gp['latitude']) ? (float) $gp['latitude'] : null,
                'longitude' => isset($gp['longitude']) ? (float) $gp['longitude'] : null,
            ] : [];
        }

        return null;
    }
}
