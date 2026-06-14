<?php

namespace App\Http\Controllers;

use App\Services\RequestOrdersService;
use Illuminate\View\View;

class AdminRoutingController extends Controller
{
    public function __construct(
        private RequestOrdersService $requestOrders,
    ) {}

    public function __invoke(): View
    {
        $hubLat = session('admin_station_latitude');
        $hubLng = session('admin_station_longitude');
        $hubLat = is_numeric($hubLat) ? (float) $hubLat : null;
        $hubLng = is_numeric($hubLng) ? (float) $hubLng : null;

        $routingDeliveries = $this->requestOrders->fetchInTransitRequestRows($hubLat, $hubLng);

        return view('admin_routing', [
            'routing_deliveries' => $routingDeliveries,
        ]);
    }
}
