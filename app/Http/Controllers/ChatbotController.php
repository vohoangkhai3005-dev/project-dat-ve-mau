<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Services\AiChatbotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function __construct(private AiChatbotService $chatbot) {}

    public function send(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string|max:2000',
            'session_id' => 'nullable|string|max:64',
        ]);

        $sessionId = $data['session_id'] ?? $request->session()->get('chatbot_session_id');
        if (!$sessionId) {
            $sessionId = (string) Str::uuid();
            $request->session()->put('chatbot_session_id', $sessionId);
        }

        // Lưu tin nhắn người dùng
        ChatMessage::create([
            'user_id' => Auth::id(),
            'session_id' => $sessionId,
            'role' => 'user',
            'content' => $data['message'],
        ]);

        // Lấy lịch sử để duy trì ngữ cảnh
        $history = ChatMessage::forSession($sessionId)
            ->orderBy('created_at')
            ->take(20)
            ->get(['role', 'content'])
            ->toArray();

        // Gọi AI để xử lý
        $reply = $this->chatbot->ask($data['message'], $history, Auth::user());

        // Lưu phản hồi của trợ lý
        ChatMessage::create([
            'user_id' => Auth::id(),
            'session_id' => $sessionId,
            'role' => 'assistant',
            'content' => $reply['content'],
            'metadata' => $reply['metadata'] ?? null,
            'tokens_used' => $reply['tokens_used'] ?? 0,
        ]);

        return response()->json([
            'session_id' => $sessionId,
            'reply' => $reply['content'],
            'suggestions' => $reply['suggestions'] ?? [],
            'events' => $reply['events'] ?? [],
        ]);
    }

    public function history(Request $request)
    {
        $sessionId = $request->session()->get('chatbot_session_id');
        if (!$sessionId) {
            return response()->json(['messages' => []]);
        }

        $messages = ChatMessage::forSession($sessionId)
            ->where(function ($q) {
                $q->where('user_id', Auth::id())->orWhereNull('user_id');
            })
            ->get(['role', 'content', 'created_at']);

        return response()->json(['messages' => $messages]);
    }

    public function reset(Request $request)
    {
        $request->session()->forget('chatbot_session_id');
        return response()->json(['ok' => true]);
    }
}
