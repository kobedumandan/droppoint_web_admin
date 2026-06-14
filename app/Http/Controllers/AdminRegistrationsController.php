<?php

namespace App\Http\Controllers;

use App\Services\RegistrationsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminRegistrationsController extends Controller
{
    public function __construct(
        private RegistrationsService $registrations,
    ) {}

    public function __invoke(Request $request): View
    {
        $stationId = (string) $request->session()->get('admin_station_id', '');
        $registrations = $this->registrations->fetchRegistrationRequestRows($stationId);

        return view('admin_registrations', [
            'registrations' => $registrations,
        ]);
    }

    public function approve(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'doc_id' => ['required', 'string', 'max:512'],
        ]);

        $stationId = (string) $request->session()->get('admin_station_id', '');
        if ($stationId === '') {
            return response()->json(['message' => __('Unauthorized.')], 403);
        }

        $error = $this->registrations->approveRegistration($validated['doc_id']);
        if ($error !== null) {
            return response()->json(['message' => $error], 422);
        }

        return response()->json(['ok' => true]);
    }

    public function remove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'doc_id' => ['required', 'string', 'max:512'],
        ]);

        $stationId = (string) $request->session()->get('admin_station_id', '');
        if ($stationId === '') {
            return response()->json(['message' => __('Unauthorized.')], 403);
        }

        if (! $this->registrations->removeRegistration($validated['doc_id'])) {
            return response()->json([
                'message' => __('Could not remove registration request.'),
            ], 422);
        }

        return response()->json(['ok' => true]);
    }
}
