<?php

namespace App\Services;

use Carbon\Carbon;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RegistrationsService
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
    public function fetchRegistrationRequestRows(string $stationId): array
    {
        $stationId = trim($stationId);
        if ($stationId === '' || ! $this->isConfigured()) {
            return [];
        }

        $v = (int) cache()->get('rider_reg_requests_version', 0);

        return cache()->remember("rider_reg_requests_{$stationId}_v{$v}", 30, function () use ($stationId) {
            $accessToken = $this->fetchAccessToken();
            if ($accessToken === null) {
                return [];
            }

            $projectId = config('firestore.project_id');
            $docs = $this->queryRegistrationsByStationId($accessToken, $projectId, $stationId);
            if ($docs === []) {
                return [];
            }

            $rows = [];
            foreach ($docs as $doc) {
                if (! is_array($doc)) {
                    continue;
                }
                $docId = $this->documentIdFromName((string) ($doc['name'] ?? ''));
                $fields = FirestoreFieldDecoder::decodeDocument($doc);
                $rows[] = $this->buildRow($docId, $fields);
            }

            usort($rows, function (array $a, array $b): int {
                $ta = $a['created_at_sort'] ?? null;
                $tb = $b['created_at_sort'] ?? null;
                if ($ta === null && $tb === null) {
                    return 0;
                }
                if ($ta === null) {
                    return 1;
                }
                if ($tb === null) {
                    return -1;
                }

                return $tb <=> $ta;
            });

            return $rows;
        });
    }

    /**
     * @param  array<string, mixed>  $fields
     * @return array<string, mixed>
     */
    private function buildRow(string $docId, array $fields): array
    {
        $fname = $this->stringFrom($fields, ['fname', 'first_name', 'firstName']);
        $lname = $this->stringFrom($fields, ['lname', 'last_name', 'lastName']);
        $fullName = trim($fname.' '.$lname);
        if ($fullName === '') {
            $fullName = $this->stringFrom($fields, ['full_name', 'fullName', 'name', 'rider_name']);
        }
        if ($fullName === '') {
            $fullName = 'Unknown';
        }

        $email = $this->stringFrom($fields, ['email', 'Email', 'email_address']);
        $stationName = $this->stringFrom($fields, ['station_name', 'stationName']);
        $stationAddress = $this->stringFrom($fields, ['station_address', 'stationAddress', 'address']);
        $statusRaw = $this->stringFrom($fields, ['status', 'Status']);
        $status = strtolower(trim($statusRaw)) ?: 'pending';
        $createdAtRaw = $fields['createdAt'] ?? $fields['created_at'] ?? $fields['CreatedAt'] ?? null;

        return [
            'doc_id' => $docId,
            'full_name' => $fullName,
            'email' => $email !== '' ? $email : '—',
            'station_name' => $stationName !== '' ? $stationName : '—',
            'station_address' => $stationAddress !== '' ? $stationAddress : '—',
            'status' => $status,
            'status_label' => ucfirst($status),
            'status_badge' => in_array($status, ['approved', 'pending'], true) ? $status : 'pending',
            'created_at_display' => $this->formatTimestamp($createdAtRaw),
            'created_at_sort' => $this->timestampForSort($createdAtRaw),
        ];
    }

    /**
     * Full approval flow:
     * 1. Fetch the registration request document to get rider fields
     * 2. Register the rider in Firebase Auth (email + password)
     * 3. Create a document in the `riders` Firestore collection
     * 4. Mark the registration request status as "approved"
     *
     * Returns null on success, or an error message string on failure.
     */
    public function approveRegistration(string $docId): ?string
    {
        $docId = trim($docId);
        if ($docId === '' || ! $this->isConfigured()) {
            return 'Service not configured.';
        }

        $accessToken = $this->fetchAccessToken();
        if ($accessToken === null) {
            return 'Could not authenticate with Firestore.';
        }

        $projectId = config('firestore.project_id');

        // Step 1: Fetch the full registration request document
        $regFields = $this->fetchRegistrationDocument($accessToken, $projectId, $docId);
        if ($regFields === null) {
            return 'Registration request not found.';
        }

        $email = $this->stringFrom($regFields, ['email', 'Email']);
        $password = $this->stringFrom($regFields, ['password', 'Password']);
        $fname = $this->stringFrom($regFields, ['fname', 'first_name', 'firstName']);
        $lname = $this->stringFrom($regFields, ['lname', 'last_name', 'lastName']);
        $phone = $this->stringFrom($regFields, ['phone_number', 'phoneNumber', 'phone']);
        $stationId = $this->stringFrom($regFields, ['station_id', 'stationId']);
        $stationName = $this->stringFrom($regFields, ['station_name', 'stationName']);
        $stationAddress = $this->stringFrom($regFields, ['station_address', 'stationAddress', 'address']);

        if ($email === '' || $password === '') {
            return 'Registration request is missing email or password.';
        }

        // Step 2: Register in Firebase Auth
        $authResult = $this->registerFirebaseAuthUser($email, $password);
        if (! is_array($authResult)) {
            return $authResult; // string error message
        }
        $firebaseUid = (string) ($authResult['localId'] ?? '');
        if ($firebaseUid === '') {
            return 'Firebase Auth did not return a UID.';
        }

        // Step 3: Create the rider document in Firestore
        $riderId = (int) round(microtime(true) * 1000);
        $createError = $this->createRiderDocument($accessToken, $projectId, $firebaseUid, [
            'email' => $email,
            'firebase_uid' => $firebaseUid,
            'fname' => $fname,
            'lname' => $lname,
            'password' => $password,
            'phone_number' => $phone,
            'rider_id' => $riderId,
            'station_address' => $stationAddress,
            'station_id' => $stationId,
            'station_name' => $stationName,
        ]);
        if ($createError !== null) {
            return $createError;
        }

        // Step 4: Mark the registration request as approved
        $patchUrl = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents/rider_register_requests/%s?updateMask.fieldPaths=%s',
            $projectId,
            rawurlencode($docId),
            rawurlencode('status'),
        );

        $patchResponse = Http::withToken($accessToken)
            ->timeout(25)
            ->acceptJson()
            ->asJson()
            ->patch($patchUrl, ['fields' => ['status' => ['stringValue' => 'approved']]]);

        if (! $patchResponse->successful()) {
            Log::warning('RegistrationsService: PATCH status failed after rider creation.', [
                'doc_id' => $docId,
                'status' => $patchResponse->status(),
                'body' => $patchResponse->body(),
            ]);

            return 'Rider account created but could not update request status.';
        }

        cache()->increment('rider_reg_requests_version');
        cache()->forget('riders_'.md5($stationId));

        return null;
    }

    /**
     * @return array<string, mixed>|null  Decoded Firestore fields, or null if not found
     */
    private function fetchRegistrationDocument(string $accessToken, string $projectId, string $docId): ?array
    {
        $url = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents/rider_register_requests/%s',
            $projectId,
            rawurlencode($docId),
        );

        $response = Http::withToken($accessToken)
            ->timeout(20)
            ->acceptJson()
            ->get($url);

        if (! $response->successful()) {
            Log::warning('RegistrationsService: GET registration doc failed.', [
                'doc_id' => $docId,
                'status' => $response->status(),
            ]);

            return null;
        }

        $doc = $response->json();
        if (! is_array($doc)) {
            return null;
        }

        return FirestoreFieldDecoder::decodeDocument($doc);
    }

    /**
     * Register a new user via Firebase Identity Toolkit REST API.
     *
     * @return array<string, mixed>|string  Auth user data on success, error message string on failure
     */
    private function registerFirebaseAuthUser(string $email, string $password): array|string
    {
        $apiKey = config('firestore.firebase_web_api_key');
        if (! is_string($apiKey) || $apiKey === '') {
            return 'Firebase Web API key is not configured.';
        }

        $url = 'https://identitytoolkit.googleapis.com/v1/accounts:signUp?key='.urlencode($apiKey);

        $response = Http::asJson()
            ->timeout(20)
            ->post($url, [
                'email' => $email,
                'password' => $password,
                'returnSecureToken' => true,
            ]);

        if (! $response->successful()) {
            $errorCode = $response->json('error.message') ?? 'UNKNOWN';
            Log::warning('RegistrationsService: Firebase Auth signUp failed.', [
                'email' => $email,
                'error' => $errorCode,
                'status' => $response->status(),
            ]);

            return match (true) {
                str_contains((string) $errorCode, 'EMAIL_EXISTS') => 'This email is already registered in Firebase Auth.',
                str_contains((string) $errorCode, 'WEAK_PASSWORD') => 'Password is too weak (minimum 6 characters).',
                str_contains((string) $errorCode, 'INVALID_EMAIL') => 'The email address is invalid.',
                default => 'Firebase Auth error: '.$errorCode,
            };
        }

        $data = $response->json();

        return is_array($data) ? $data : 'Unexpected response from Firebase Auth.';
    }

    /**
     * Create a document in the `riders` collection, keyed by firebase_uid.
     *
     * Returns null on success, or an error message string on failure.
     *
     * @param  array<string, mixed>  $data
     */
    private function createRiderDocument(string $accessToken, string $projectId, string $firebaseUid, array $data): ?string
    {
        $url = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents/riders?documentId=%s',
            $projectId,
            rawurlencode($firebaseUid),
        );

        $fields = [
            'email' => ['stringValue' => $data['email']],
            'firebase_uid' => ['stringValue' => $data['firebase_uid']],
            'fname' => ['stringValue' => $data['fname']],
            'lname' => ['stringValue' => $data['lname']],
            'password' => ['stringValue' => $data['password']],
            'phone_number' => ['stringValue' => $data['phone_number']],
            'rider_id' => ['integerValue' => (string) $data['rider_id']],
            'station_address' => ['stringValue' => $data['station_address']],
            'station_id' => ['stringValue' => $data['station_id']],
            'station_name' => ['stringValue' => $data['station_name']],
        ];

        $response = Http::withToken($accessToken)
            ->timeout(25)
            ->acceptJson()
            ->asJson()
            ->post($url, ['fields' => $fields]);

        if (! $response->successful()) {
            Log::warning('RegistrationsService: POST riders document failed.', [
                'firebase_uid' => $firebaseUid,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return 'Could not create rider record in Firestore.';
        }

        return null;
    }

    public function removeRegistration(string $docId): bool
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
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents/rider_register_requests/%s',
            $projectId,
            rawurlencode($docId),
        );

        $response = Http::withToken($accessToken)
            ->timeout(25)
            ->acceptJson()
            ->delete($url);

        if (! $response->successful()) {
            Log::warning('RegistrationsService: DELETE failed.', [
                'doc_id' => $docId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        }

        cache()->increment('rider_reg_requests_version');

        return true;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function queryRegistrationsByStationId(string $accessToken, string $projectId, string $stationId): array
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
                    'from' => [['collectionId' => 'rider_register_requests']],
                    'where' => [
                        'fieldFilter' => [
                            'field' => ['fieldPath' => 'station_id'],
                            'op' => 'EQUAL',
                            'value' => ['stringValue' => $stationId],
                        ],
                    ],
                    'limit' => 500,
                ],
            ]);

        if (! $response->successful()) {
            Log::warning('RegistrationsService: runQuery station_id failed.', [
                'station_id' => $stationId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [];
        }

        $rows = $response->json();
        $docs = [];
        if (is_array($rows)) {
            foreach ($rows as $row) {
                if (is_array($row) && isset($row['document']) && is_array($row['document'])) {
                    $docs[] = $row['document'];
                }
            }
        }

        return $docs;
    }

    private function formatTimestamp(mixed $raw): string
    {
        if ($raw === null || $raw === '') {
            return '—';
        }
        if (is_int($raw) || is_float($raw)) {
            try {
                $ts = (float) $raw > 1e12 ? (float) $raw / 1000.0 : (float) $raw;

                return Carbon::createFromTimestamp((int) $ts)->timezone(config('app.timezone'))->format('M j, Y g:i A');
            } catch (\Throwable) {
                return '—';
            }
        }
        if ($raw instanceof \DateTimeInterface) {
            return Carbon::instance($raw)->timezone(config('app.timezone'))->format('M j, Y g:i A');
        }
        if (is_string($raw)) {
            try {
                return Carbon::parse($raw)->timezone(config('app.timezone'))->format('M j, Y g:i A');
            } catch (\Throwable) {
                return trim($raw) !== '' ? trim($raw) : '—';
            }
        }

        return '—';
    }

    private function timestampForSort(mixed $raw): ?float
    {
        if ($raw === null || $raw === '') {
            return null;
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
            return null;
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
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
            Log::error('RegistrationsService: auth failed.', ['exception' => $e]);

            return null;
        }
    }
}
