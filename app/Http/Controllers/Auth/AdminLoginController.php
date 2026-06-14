<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\FirestoreStationAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminLoginController extends Controller
{
    public function __construct(
        private FirestoreStationAuthService $stationAuth,
    ) {}

    public function showLoginForm(): View|RedirectResponse
    {
        if (session()->has('admin_station_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('landing.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! $this->stationAuth->isConfigured()) {
            throw ValidationException::withMessages([
                'email' => __('Server login is not configured. Add FIREBASE_SERVICE_ACCOUNT_PATH and FIRESTORE_PROJECT_ID to the environment.'),
            ]);
        }

        $station = $this->stationAuth->findStationByEmail($credentials['email']);

        if (
            $station === null
            || ($station['id'] ?? '') === ''
            || ! $this->stationAuth->verifyPassword($credentials['password'], $station['password'])
        ) {
            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }

        $request->session()->regenerate();

        session([
            'admin_station_id' => $station['id'],
            'admin_email' => $station['email'],
            'admin_photo_url' => $station['photo_url'] ?? null,
            'admin_lab_results' => $station['lab_results'] ?? [],
            'admin_station_latitude' => $station['latitude'] ?? null,
            'admin_station_longitude' => $station['longitude'] ?? null,
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing.home');
    }
}
