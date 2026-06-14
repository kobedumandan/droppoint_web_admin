<?php

namespace App\Http\Middleware;

use App\Services\FirestoreStationAuthService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class RefreshAdminFirestoreSnapshot
{
    public function __construct(
        private FirestoreStationAuthService $stationAuth,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->isMethod('GET')
            && $request->session()->has('admin_email')
            && $this->stationAuth->isConfigured()
        ) {
            $email = (string) $request->session()->get('admin_email');
            $station = $this->stationAuth->findStationByEmail($email);
            if ($station !== null) {
                $request->session()->put([
                    'admin_photo_url' => $station['photo_url'] ?? null,
                    'admin_lab_results' => $station['lab_results'] ?? [],
                    'admin_station_latitude' => $station['latitude'] ?? null,
                    'admin_station_longitude' => $station['longitude'] ?? null,
                ]);
            }
        }

        if ($request->session()->has('admin_station_id')) {
            View::share('adminStationHub', $this->stationHubForView($request));
        }

        $response = $next($request);

        if ($request->session()->has('admin_station_id')) {
            $response->headers->set('Cache-Control', 'private, no-cache, no-store, must-revalidate');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
        }

        return $response;
    }

    /**
     * Map center / routing origin for Leaflet (fallback Manila when coords missing).
     *
     * @return array{lat: float, lng: float}
     */
    private function stationHubForView(Request $request): array
    {
        $lat = $request->session()->get('admin_station_latitude');
        $lng = $request->session()->get('admin_station_longitude');
        $ok = $lat !== null && $lng !== null && is_numeric($lat) && is_numeric($lng);

        return [
            'lat' => $ok ? (float) $lat : 14.5932,
            'lng' => $ok ? (float) $lng : 120.9730,
        ];
    }
}
