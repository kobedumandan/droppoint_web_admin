<?php

namespace App\Http\Controllers;

use App\Services\RequestOrdersService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOrdersController extends Controller
{
    public function __construct(
        private RequestOrdersService $requestOrders,
    ) {}

    public function __invoke(Request $request): View
    {
        $orders = $this->requestOrders->fetchDeliveryRequestRows();
        $total = count($orders);
        $pending = collect($orders)->where('payment_status_paid', false)->count();
        $confirmed = collect($orders)->where('payment_status_paid', true)->count();

        $stationId = (string) $request->session()->get('admin_station_id', '');
        $riders = $this->requestOrders->fetchRidersByStationId($stationId);

        return view('admin_orders', [
            'orders' => $orders,
            'orders_kpi_total' => $total,
            'orders_kpi_pending' => $pending,
            'orders_kpi_confirmed' => $confirmed,
            'riders' => $riders,
        ]);
    }

    public function approveInTransit(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'string', 'max:512'],
            'rider_id' => ['nullable', 'string', 'max:512'],
        ]);

        $riderId = $validated['rider_id'] ?? '';

        if (! $this->requestOrders->setOrderTransitStatusInTransit($validated['order_id'], (string) $riderId)) {
            return response()->json([
                'message' => __('Could not update delivery status.'),
            ], 422);
        }

        return response()->json(['ok' => true]);
    }
}
