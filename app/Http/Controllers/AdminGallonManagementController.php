<?php

namespace App\Http\Controllers;

use App\Services\GallonManagementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminGallonManagementController extends Controller
{
    public function __construct(
        private GallonManagementService $gallonService,
    ) {}

    public function __invoke(Request $request): View
    {
        $stationId = (string) $request->session()->get('admin_station_id', '');
        $gallons = $this->gallonService->fetchDeliveredOrdersByStationId($stationId);

        $adminStationHub = [
            'lat' => is_numeric($request->session()->get('admin_station_latitude'))
                ? (float) $request->session()->get('admin_station_latitude')
                : 14.5932,
            'lng' => is_numeric($request->session()->get('admin_station_longitude'))
                ? (float) $request->session()->get('admin_station_longitude')
                : 120.9730,
        ];

        return view('admin_gallon_management', [
            'gallons' => $gallons,
            'adminStationHub' => $adminStationHub,
        ]);
    }

    public function markReturned(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'doc_id' => ['required', 'string', 'max:512'],
        ]);

        if (! $this->gallonService->markGallonsReturned($validated['doc_id'])) {
            return response()->json(['message' => 'Could not mark gallons as returned.'], 422);
        }

        return response()->json(['ok' => true]);
    }
}
