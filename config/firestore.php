<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Google Cloud project ID (same as Firebase project)
    |--------------------------------------------------------------------------
    */

    'project_id' => env('FIRESTORE_PROJECT_ID', env('VITE_FIREBASE_PROJECT_ID')),

    /*
    |--------------------------------------------------------------------------
    | Service account JSON (server key)
    |--------------------------------------------------------------------------
    |
    | Download from Firebase Console → Project settings → Service accounts
    | → Generate new private key. Store outside version control, e.g.:
    | storage/app/firebase-service-account.json
    |
    */

    'service_account_path' => env('FIREBASE_SERVICE_ACCOUNT_PATH'),

    /*
    |--------------------------------------------------------------------------
    | Firestore collection for app users (fname, lname, phone_number, …)
    |--------------------------------------------------------------------------
    */

    'users_collection' => env('FIRESTORE_USERS_COLLECTION', 'user'),

    /*
    |--------------------------------------------------------------------------
    | Field on user documents that stores the Firebase Auth UID (for queries)
    |--------------------------------------------------------------------------
    */

    'user_firebase_uid_field' => env('FIRESTORE_USER_FIREBASE_UID_FIELD', 'firebase_uid'),

    /*
    |--------------------------------------------------------------------------
    | Firebase Web API key (Identity Toolkit — lookup user by UID)
    |--------------------------------------------------------------------------
    |
    | Same value as Firebase Console → Project settings → General → Web API key.
    | Falls back to VITE_FIREBASE_API_KEY if set in .env
    |
    */

    'firebase_web_api_key' => env('FIREBASE_WEB_API_KEY', env('VITE_FIREBASE_API_KEY')),

];
