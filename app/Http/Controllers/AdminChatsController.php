<?php

namespace App\Http\Controllers;

use App\Services\ChatsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminChatsController extends Controller
{
    public function __construct(
        private ChatsService $chats,
    ) {}

    public function __invoke(Request $request): View
    {
        $stationId = (string) $request->session()->get('admin_station_id', '');
        $conversations = $this->chats->listConversations($stationId);

        return view('admin_chats', [
            'conversations' => $conversations,
        ]);
    }
}
