<?php

namespace App\Services;

use Carbon\Carbon;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RequestOrdersService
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
    public function fetchDeliveryRequestRows(): array
    {
        if (! $this->isConfigured()) {
            return [];
        }

        $v = (int) cache()->get('req_orders_version', 0);

        return cache()->remember("req_orders_all_v{$v}", 30, function () {
            $accessToken = $this->fetchAccessToken();
            if ($accessToken === null) {
                return [];
            }

            $projectId = config('firestore.project_id');
            $orderDocs = $this->listCollectionDocuments($accessToken, $projectId, 'request_orders');
            if ($orderDocs === []) {
                return [];
            }

            return $this->buildRowsFromOrderDocuments($orderDocs, $accessToken, $projectId);
        });
    }

    /**
     * `request_orders` with `transit_status == in_transit`, FCFS by `order_timestamp`.
     * Adds `distance_km` (from hub when coords exist). `customer_initials` / `customer_profile_photo_url` come from {@see buildRow}.
     *
     * @return list<array<string, mixed>>
     */
    public function fetchInTransitRequestRows(?float $hubLatitude = null, ?float $hubLongitude = null): array
    {
        if (! $this->isConfigured()) {
            return [];
        }

        $hubLat = $hubLatitude ?? 14.5932;
        $hubLng = $hubLongitude ?? 120.9730;
        $v = (int) cache()->get('req_orders_version', 0);
        $cacheKey = sprintf('req_orders_intransit_v%d_%s_%s', $v, round($hubLat, 2), round($hubLng, 2));

        return cache()->remember($cacheKey, 30, function () use ($hubLat, $hubLng) {
            $accessToken = $this->fetchAccessToken();
            if ($accessToken === null) {
                return [];
            }

            $projectId = config('firestore.project_id');
            $orderDocs = $this->runQueryRequestOrdersByTransitStatus($accessToken, $projectId, 'in_transit');
            if ($orderDocs === []) {
                return [];
            }

            $rows = $this->buildRowsFromOrderDocuments($orderDocs, $accessToken, $projectId);

            foreach ($rows as &$row) {
                $lat = $row['locate_lat'] ?? null;
                $lng = $row['locate_lng'] ?? null;
                $row['distance_km'] = ($lat !== null && $lng !== null && is_numeric($lat) && is_numeric($lng))
                    ? round($this->haversineDistanceKm($hubLat, $hubLng, (float) $lat, (float) $lng), 1)
                    : null;
            }
            unset($row);

            return $rows;
        });
    }

    /**
     * @param  list<array<string, mixed>>  $orderDocs  Firestore document payloads
     * @return list<array<string, mixed>>
     */
    private function buildRowsFromOrderDocuments(array $orderDocs, string $accessToken, string $projectId): array
    {
        $userCollection = config('firestore.users_collection', 'user');
        $userCache = [];

        $rows = [];
        foreach ($orderDocs as $doc) {
            if (! is_array($doc)) {
                continue;
            }
            $orderId = $this->documentIdFromName((string) ($doc['name'] ?? ''));
            $fields = FirestoreFieldDecoder::decodeDocument($doc);
            $firebaseUid = $this->extractFirebaseUidFromOrder($fields);

            if ($firebaseUid !== null && ! array_key_exists($firebaseUid, $userCache)) {
                $firestoreUser = $this->findUserByFirebaseUidField($accessToken, $projectId, $userCollection, $firebaseUid);
                $authUser = $this->lookupFirebaseAuthAccount($firebaseUid);
                $userCache[$firebaseUid] = $this->mergeCustomerFromUid($firestoreUser, $authUser);
            }

            $customer = $firebaseUid !== null ? ($userCache[$firebaseUid] ?? null) : null;
            $rows[] = $this->buildRow($orderId, $fields, $customer);
        }

        usort($rows, function (array $a, array $b): int {
            $ta = $a['order_timestamp_sort'] ?? null;
            $tb = $b['order_timestamp_sort'] ?? null;
            if ($ta === null && $tb === null) {
                return 0;
            }
            if ($ta === null) {
                return 1;
            }
            if ($tb === null) {
                return -1;
            }

            return $ta <=> $tb;
        });

        return $rows;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function runQueryRequestOrdersByTransitStatus(string $accessToken, string $projectId, string $transitStatus): array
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
                        'fieldFilter' => [
                            'field' => ['fieldPath' => 'transit_status'],
                            'op' => 'EQUAL',
                            'value' => ['stringValue' => $transitStatus],
                        ],
                    ],
                    'limit' => 500,
                ],
            ]);

        if (! $response->successful()) {
            Log::warning('RequestOrdersService: runQuery transit_status failed.', [
                'transit_status' => $transitStatus,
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

    private function haversineDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $earthKm * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    private function customerInitials(string $name): string
    {
        $name = trim($name);
        if ($name === '') {
            return '?';
        }
        $parts = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if ($parts === []) {
            return '?';
        }
        if (count($parts) === 1) {
            $w = $parts[0];

            return mb_strtoupper(mb_substr($w, 0, min(2, mb_strlen($w))));
        }

        return mb_strtoupper(mb_substr($parts[0], 0, 1).mb_substr($parts[1], 0, 1));
    }

    /**
     * @param  array<string, mixed>  $orderFields
     * @param  array<string, mixed>|null  $customer  From {@see mergeCustomerFromUid} (name, contact, location, coords)
     * @return array<string, mixed>
     */
    private function buildRow(string $orderId, array $orderFields, ?array $customer): array
    {
        $name = $customer['customer_name'] ?? 'Unknown customer';
        $contact = $customer['contact'] ?? '—';

        $gallons = $this->numberFrom($orderFields, ['gallons_ordered', 'gallonsOrdered']);
        $bottles = $this->numberFrom($orderFields, ['bottled_qty', 'bottledQty']);
        $total = $this->numberFrom($orderFields, ['total_amount', 'totalAmount']);

        $paymentStatusRaw = $this->stringFrom($orderFields, ['payment_status', 'paymentStatus']);
        $paymentMethodRaw = $this->stringFrom($orderFields, ['payment_method', 'paymentMethod']);

        $psVal = $orderFields['payment_status'] ?? $orderFields['paymentStatus'] ?? null;
        if (is_bool($psVal)) {
            $paid = $psVal;
        } elseif (is_int($psVal) || is_float($psVal)) {
            $paid = ((float) $psVal) >= 1.0;
        } elseif (is_string($paymentStatusRaw)) {
            $paid = $this->isPaidStatus($paymentStatusRaw);
        } else {
            $paid = false;
        }

        $methodLabel = $this->formatPaymentMethod($paymentMethodRaw);

        $addr = $customer !== null ? $this->stringFrom($customer, ['location_label']) : '';

        $userLat = $customer !== null ? ($customer['latitude'] ?? null) : null;
        $userLng = $customer !== null ? ($customer['longitude'] ?? null) : null;
        $locLat = $userLat ?? $this->numberFrom($orderFields, ['latitude', 'lat', 'delivery_lat']);
        $locLng = $userLng ?? $this->numberFrom($orderFields, ['longitude', 'lng', 'delivery_lng']);

        $instructions = $this->stringFrom($orderFields, ['Spdetails', 'spDetails', 'spdetails', 'SPDetails', 'specific_details', 'specificDetails']);
        $orderTsRaw = $orderFields['order_timestamp'] ?? $orderFields['orderTimestamp'] ?? null;
        $transitRaw = $this->stringFrom($orderFields, ['transit_status', 'transitStatus']);

        $profileUrl = $customer !== null ? ($customer['profile_photo_url'] ?? null) : null;

        return [
            'order_id' => $orderId,
            'customer_name' => $name,
            'contact' => $contact,
            'customer_initials' => $this->customerInitials($name),
            'customer_profile_photo_url' => is_string($profileUrl) && $profileUrl !== '' ? $profileUrl : null,
            'gallons_ordered' => $gallons,
            'bottled_qty' => $bottles,
            'total_amount' => $total,
            'payment_status_raw' => $paymentStatusRaw,
            'payment_status_paid' => $paid,
            'payment_method' => $methodLabel,
            'transit_status' => $transitRaw,
            'transit_status_label' => $this->formatTransitStatusLabel($transitRaw),
            'transit_status_badge' => $this->transitStatusBadgeVariant($transitRaw),
            'locate_lat' => $locLat,
            'locate_lng' => $locLng,
            'locate_address' => $addr !== '' ? $addr : '—',
            'locate_instructions' => $instructions !== '' ? $instructions : '—',
            'order_timestamp_display' => $this->formatOrderTimestamp($orderTsRaw),
            'order_timestamp_sort' => $this->orderTimestampForSort($orderTsRaw),
        ];
    }

    /**
     * Unix seconds for sorting (earlier = smaller). Null when unknown (sorted last).
     */
    private function orderTimestampForSort(mixed $raw): ?float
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
                if ($v > 1e12) {
                    $v = $v / 1000.0;
                }

                return $v;
            }
            if (is_string($raw)) {
                return (float) Carbon::parse($raw)->getTimestamp();
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    private function formatOrderTimestamp(mixed $raw): string
    {
        if ($raw === null || $raw === '') {
            return '—';
        }
        if (is_int($raw) || is_float($raw)) {
            try {
                return Carbon::createFromTimestamp((int) $raw)->timezone(config('app.timezone'))->format('M j, Y g:i A');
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

    private function formatTransitStatusLabel(string $raw): string
    {
        $t = trim($raw);
        if ($t === '') {
            return 'Pending';
        }

        return ucwords(str_replace('_', ' ', strtolower($t)));
    }

    /**
     * @return 'pending'|'in_transit'|'delivered'|'other'
     */
    private function transitStatusBadgeVariant(string $raw): string
    {
        $n = strtolower(str_replace([' ', '-'], '_', trim($raw)));
        if ($n === '' || $n === 'pending') {
            return 'pending';
        }
        if ($n === 'in_transit' || $n === 'intransit') {
            return 'in_transit';
        }
        if ($n === 'delivered') {
            return 'delivered';
        }

        return 'other';
    }

    /**
     * Set `transit_status` to `in_transit` on the `request_orders` document.
     * Optionally assigns a `rider_id` to the order at the same time.
     */
    public function setOrderTransitStatusInTransit(string $orderDocumentId, string $riderId = ''): bool
    {
        $orderDocumentId = trim($orderDocumentId);
        $riderId = trim($riderId);
        if ($orderDocumentId === '' || ! $this->isConfigured()) {
            return false;
        }

        $accessToken = $this->fetchAccessToken();
        if ($accessToken === null) {
            return false;
        }

        $projectId = config('firestore.project_id');
        $maskFields = 'updateMask.fieldPaths='.rawurlencode('transit_status');
        if ($riderId !== '') {
            $maskFields .= '&updateMask.fieldPaths='.rawurlencode('rider_id');
        }

        $url = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/(default)/documents/request_orders/%s?%s',
            $projectId,
            rawurlencode($orderDocumentId),
            $maskFields,
        );

        $fields = [
            'transit_status' => ['stringValue' => 'in_transit'],
        ];
        if ($riderId !== '') {
            $fields['rider_id'] = ['stringValue' => $riderId];
        }

        $response = Http::withToken($accessToken)
            ->timeout(25)
            ->acceptJson()
            ->asJson()
            ->patch($url, ['fields' => $fields]);

        if (! $response->successful()) {
            Log::warning('RequestOrdersService: PATCH transit_status failed.', [
                'order_id' => $orderDocumentId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        }

        cache()->increment('req_orders_version');

        return true;
    }

    /**
     * Fetch riders from the `riders` collection where station_id matches.
     *
     * @return list<array{id: string, name: string}>
     */
    public function fetchRidersByStationId(string $stationId): array
    {
        $stationId = trim($stationId);
        if ($stationId === '' || ! $this->isConfigured()) {
            return [];
        }

        return cache()->remember('riders_'.md5($stationId), 300, function () use ($stationId) {
            $accessToken = $this->fetchAccessToken();
            if ($accessToken === null) {
                return [];
            }

            $projectId = config('firestore.project_id');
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
                        'from' => [['collectionId' => 'riders']],
                        'where' => [
                            'fieldFilter' => [
                                'field' => ['fieldPath' => 'station_id'],
                                'op' => 'EQUAL',
                                'value' => ['stringValue' => $stationId],
                            ],
                        ],
                        'limit' => 100,
                    ],
                ]);

            if (! $response->successful()) {
                Log::warning('RequestOrdersService: fetchRidersByStationId failed.', [
                    'station_id' => $stationId,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return [];
            }

            $riders = [];
            foreach ((array) $response->json() as $item) {
                $doc = $item['document'] ?? null;
                if (! is_array($doc)) {
                    continue;
                }
                $riderId = $this->documentIdFromName((string) ($doc['name'] ?? ''));
                $fields = FirestoreFieldDecoder::decodeDocument($doc);
                $fname = (string) ($fields['fname'] ?? $fields['first_name'] ?? '');
                $lname = (string) ($fields['lname'] ?? $fields['last_name'] ?? '');
                $name = trim($fname.' '.$lname);
                if ($name === '') {
                    $name = (string) ($fields['name'] ?? $fields['full_name'] ?? $fields['rider_name'] ?? $riderId);
                }
                $riders[] = ['id' => $riderId, 'name' => $name];
            }

            return $riders;
        });
    }

    private function isPaidStatus(string $raw): bool
    {
        $s = strtolower(trim($raw));

        return $s !== '' && str_contains($s, 'paid') && ! str_contains($s, 'unpaid');
    }

    private function formatPaymentMethod(string $raw): string
    {
        $u = strtolower(trim($raw));
        if ($u === '') {
            return '—';
        }
        if (in_array($u, ['cod', 'cash', 'cash on delivery', 'cash_on_delivery'], true) || $u === 'c.o.d.') {
            return 'COD';
        }

        return 'Online';
    }

    /**
     * @param  array<string, mixed>|null  $data
     */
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

    /**
     * @param  array<string, mixed>  $data
     */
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

    /**
     * Firebase Auth UID on request_orders — matches `firebase_uid` on the user profile document.
     */
    private function extractFirebaseUidFromOrder(array $fields): ?string
    {
        $keys = [
            'firebase_uid',
            'firebaseUid',
            'user_id',
            'userId',
            'uid',
            'UID',
            'auth_uid',
            'authUid',
        ];

        foreach ($keys as $key) {
            if (! array_key_exists($key, $fields)) {
                continue;
            }
            $id = $this->normalizeFirebaseUidValue($fields[$key]);
            if ($id !== null && $id !== '') {
                return $id;
            }
        }

        return null;
    }

    /**
     * Merge Firestore profile (user doc matched by `firebase_uid` field) with Firebase Auth account (name, phone).
     *
     * @param  array<string, mixed>|null  $firestoreUser
     * @param  array<string, mixed>|null  $authUser
     * @return array{customer_name: string, contact: string, location_label: string, latitude: ?float, longitude: ?float, profile_photo_url: ?string}
     */
    private function mergeCustomerFromUid(?array $firestoreUser, ?array $authUser): array
    {
        $fname = $this->stringFrom($firestoreUser, ['fname', 'Fname', 'firstName', 'first_name', 'given_name', 'givenName']);
        $lname = $this->stringFrom($firestoreUser, ['lname', 'Lname', 'lastName', 'last_name', 'family_name', 'familyName']);
        $phone = $this->stringFrom($firestoreUser, ['phone_number', 'Phone_number', 'phoneNumber', 'phone', 'mobile', 'contact', 'contact_number']);
        $locationLabel = $this->stringFrom($firestoreUser, ['locationLabel', 'location_label']);

        $displayName = is_array($authUser) ? trim((string) ($authUser['displayName'] ?? '')) : '';
        if (trim($fname.$lname) === '' && $displayName !== '') {
            $parts = preg_split('/\s+/u', $displayName, 2, PREG_SPLIT_NO_EMPTY) ?: [];
            $fname = $fname !== '' ? $fname : (string) ($parts[0] ?? '');
            $lname = $lname !== '' ? $lname : (string) ($parts[1] ?? '');
        }

        if ($phone === '' && is_array($authUser)) {
            $phone = trim((string) ($authUser['phoneNumber'] ?? ''));
        }

        $name = trim($fname.' '.$lname);
        if ($name === '' && $displayName !== '') {
            $name = $displayName;
        }
        if ($name === '') {
            $name = 'Unknown customer';
        }

        $lat = $firestoreUser !== null ? $this->numberFrom($firestoreUser, ['latitude', 'lat']) : null;
        $lng = $firestoreUser !== null ? $this->numberFrom($firestoreUser, ['longitude', 'lng', 'long', 'lon']) : null;

        return [
            'customer_name' => $name,
            'contact' => $phone !== '' ? $phone : '—',
            'location_label' => $locationLabel,
            'latitude' => $lat,
            'longitude' => $lng,
            'profile_photo_url' => $this->profilePhotoUrlFromUserDocument($firestoreUser),
        ];
    }

    /**
     * Image URL from the `user` document `profile` field (string, array of URLs, or map with `url`).
     */
    private function profilePhotoUrlFromUserDocument(?array $firestoreUser): ?string
    {
        if ($firestoreUser === null) {
            return null;
        }
        foreach (['profile', 'Profile'] as $key) {
            if (! array_key_exists($key, $firestoreUser)) {
                continue;
            }
            $url = $this->profileFieldValueToUrl($firestoreUser[$key]);
            if ($url !== null) {
                return $url;
            }
        }

        return null;
    }

    private function profileFieldValueToUrl(mixed $raw): ?string
    {
        if ($raw === null) {
            return null;
        }
        if (is_string($raw)) {
            $t = trim($raw);
            if ($t === '') {
                return null;
            }
            $lower = strtolower($t);
            if (str_starts_with($lower, 'javascript:') || str_starts_with($lower, 'data:')) {
                return null;
            }
            if (filter_var($t, FILTER_VALIDATE_URL)) {
                return $t;
            }
            if (preg_match('#^https?://#i', $t)) {
                return $t;
            }

            return null;
        }
        if (is_array($raw)) {
            if (isset($raw['url'])) {
                $inner = $this->profileFieldValueToUrl($raw['url']);
                if ($inner !== null) {
                    return $inner;
                }
            }
            foreach ($raw as $item) {
                $inner = $this->profileFieldValueToUrl($item);
                if ($inner !== null) {
                    return $inner;
                }
            }
        }

        return null;
    }

    /**
     * Firebase Identity Toolkit — resolve phone / displayName for a UID.
     *
     * @return array<string, mixed>|null
     */
    private function lookupFirebaseAuthAccount(string $firebaseUid): ?array
    {
        $apiKey = config('firestore.firebase_web_api_key');
        if (! is_string($apiKey) || $apiKey === '') {
            return null;
        }

        return cache()->remember('user_auth_'.md5($firebaseUid), 600, function () use ($firebaseUid, $apiKey) {
            $url = 'https://identitytoolkit.googleapis.com/v1/accounts:lookup?key='.urlencode($apiKey);

            $response = Http::asJson()
                ->timeout(15)
                ->post($url, [
                    'localId' => [$firebaseUid],
                ]);

            if (! $response->successful()) {
                Log::warning('RequestOrdersService: Firebase Auth accounts:lookup failed.', [
                    'uid' => $firebaseUid,
                    'status' => $response->status(),
                ]);

                return null;
            }

            $users = $response->json('users');
            if (! is_array($users) || $users === [] || ! is_array($users[0])) {
                return null;
            }

            return $users[0];
        });
    }

    private function normalizeFirebaseUidValue(mixed $raw): ?string
    {
        if ($raw === null) {
            return null;
        }
        if (is_int($raw) || is_float($raw)) {
            return (string) $raw;
        }
        if (is_string($raw)) {
            $raw = trim($raw);
            if ($raw === '') {
                return null;
            }
            if (str_contains($raw, '/')) {
                return substr($raw, strrpos($raw, '/') + 1) ?: null;
            }

            return $raw;
        }

        return null;
    }

    /**
     * Find user profile where field `firebase_uid` equals the Auth UID (document id may differ).
     *
     * @return array<string, mixed>|null
     */
    private function findUserByFirebaseUidField(
        string $accessToken,
        string $projectId,
        string $userCollection,
        string $firebaseUid,
    ): ?array {
        return cache()->remember('user_fs_'.md5($firebaseUid), 300, function () use ($accessToken, $projectId, $userCollection, $firebaseUid) {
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
                        'from' => [['collectionId' => $userCollection]],
                        'where' => [
                            'fieldFilter' => [
                                'field' => ['fieldPath' => $fieldPath],
                                'op' => 'EQUAL',
                                'value' => ['stringValue' => $firebaseUid],
                            ],
                        ],
                        'limit' => 2,
                    ],
                ]);

            if (! $response->successful()) {
                Log::warning('RequestOrdersService: user query by firebase_uid failed.', [
                    'collection' => $userCollection,
                    'firebase_uid' => $firebaseUid,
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

            if (isset($rows[1])) {
                Log::notice('RequestOrdersService: multiple user docs share the same firebase_uid; using the first.');
            }

            return FirestoreFieldDecoder::decodeDocument($first['document']);
        });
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
            Log::error('RequestOrdersService: auth failed.', ['exception' => $e]);

            return null;
        }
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
                ->timeout(60)
                ->acceptJson()
                ->get($base, $params);

            if (! $response->successful()) {
                Log::warning('RequestOrdersService: list documents failed.', [
                    'collection' => $collectionId,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return [];
            }

            $json = $response->json();
            if (! is_array($json)) {
                break;
            }
            $docs = $json['documents'] ?? [];
            if (is_array($docs)) {
                foreach ($docs as $doc) {
                    if (is_array($doc)) {
                        $all[] = $doc;
                    }
                }
            }
            $pageToken = isset($json['nextPageToken']) && is_string($json['nextPageToken'])
                ? $json['nextPageToken']
                : null;
        } while ($pageToken !== null);

        return $all;
    }

}
