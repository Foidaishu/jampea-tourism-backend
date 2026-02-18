<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ChatService;

class ChatbotController extends Controller
{
    protected ChatService $chatService;

    public function __construct(ChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    public function chat(Request $request)
    {
        $message = $request->input('message');

        if (!$message) {
            return response()->json([
                'error' => 'Message is required'
            ], 400);
        }

        try {
            $reply = $this->chatService->handleChat($message);

            return response()->json([
                'reply' => $reply
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan pada sistem AI',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
