<?php

namespace App\Services;

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * AI Chatbot Service - Tích hợp Anthropic Claude API
 * Hỗ trợ khách hàng tra cứu sự kiện, tư vấn loại vé và hướng dẫn đặt vé.
 */
class AiChatbotService
{
    private string $apiKey;
    private string $model;
    private int $maxTokens;
    private string $apiUrl = 'https://api.anthropic.com/v1/messages';

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.api_key', env('ANTHROPIC_API_KEY', ''));
        $this->model = config('services.anthropic.model', env('ANTHROPIC_MODEL', 'claude-sonnet-4-6'));
        $this->maxTokens = (int) env('ANTHROPIC_MAX_TOKENS', 1024);
    }

    /**
     * Đặt câu hỏi đến Claude AI với ngữ cảnh hệ thống đặt vé.
     */
    public function ask(string $message, array $history = [], ?User $user = null): array
    {
        // Xác định ý định người dùng để truy vấn dữ liệu nội bộ
        $intent = $this->detectIntent($message);
        $context = $this->buildContext($intent, $message);

        $systemPrompt = $this->buildSystemPrompt($user, $context);

        try {
            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type' => 'application/json',
            ])->timeout(30)->post($this->apiUrl, [
                'model' => $this->model,
                'max_tokens' => $this->maxTokens,
                'system' => $systemPrompt,
                'messages' => $this->formatMessages($history, $message),
            ]);

            if (!$response->successful()) {
                Log::warning('Anthropic API error', ['status' => $response->status(), 'body' => $response->body()]);
                return $this->fallback($message, $context);
            }

            $data = $response->json();
            $reply = $data['content'][0]['text'] ?? '';
            $tokens = ($data['usage']['input_tokens'] ?? 0) + ($data['usage']['output_tokens'] ?? 0);

            return [
                'content' => $reply,
                'metadata' => ['intent' => $intent, 'model' => $this->model],
                'tokens_used' => $tokens,
                'suggestions' => $this->generateSuggestions($intent),
                'events' => $context['events'] ?? [],
            ];
        } catch (\Throwable $e) {
            Log::error('Chatbot exception', ['error' => $e->getMessage()]);
            return $this->fallback($message, $context);
        }
    }

    /**
     * Phát hiện ý định từ tin nhắn người dùng.
     */
    private function detectIntent(string $message): string
    {
        $msg = mb_strtolower($message);

        return match (true) {
            str_contains($msg, 'đặt vé') || str_contains($msg, 'mua vé') => 'booking',
            str_contains($msg, 'sự kiện') || str_contains($msg, 'event')
                || str_contains($msg, 'concert') || str_contains($msg, 'show') => 'event_search',
            str_contains($msg, 'giá') || str_contains($msg, 'bao nhiêu tiền') => 'pricing',
            str_contains($msg, 'hủy') || str_contains($msg, 'hoàn tiền') => 'cancellation',
            str_contains($msg, 'thanh toán') || str_contains($msg, 'payment') => 'payment',
            str_contains($msg, 'địa điểm') || str_contains($msg, 'ở đâu') => 'location',
            default => 'general',
        };
    }

    /**
     * Lấy dữ liệu ngữ cảnh từ DB tùy theo ý định.
     */
    private function buildContext(string $intent, string $message): array
    {
        $context = [];

        if (in_array($intent, ['event_search', 'booking', 'pricing', 'location'])) {
            $keyword = $this->extractKeyword($message);
            $query = Event::upcoming();

            if ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                      ->orWhere('category', 'like', "%{$keyword}%")
                      ->orWhere('city', 'like', "%{$keyword}%")
                      ->orWhere('venue', 'like', "%{$keyword}%");
                });
            }

            $context['events'] = $query->take(5)->get()->map(fn($e) => [
                'title' => $e->title,
                'slug' => $e->slug,
                'venue' => $e->venue,
                'city' => $e->city,
                'date' => $e->start_date->format('d/m/Y H:i'),
                'price' => number_format($e->min_price, 0, ',', '.') . ' - ' . number_format($e->max_price, 0, ',', '.') . ' VNĐ',
                'available' => $e->available_seats,
            ])->toArray();
        }

        return $context;
    }

    /**
     * Trích xuất từ khóa thô từ câu hỏi.
     */
    private function extractKeyword(string $message): ?string
    {
        $stopwords = ['tôi','muốn','xem','có','sự','kiện','nào','vé','đặt','mua','giá','ở','tại','vào','ngày','các','là','cho','bạn','của','này','với','và','một','các'];
        $words = preg_split('/\s+/u', mb_strtolower($message));
        $keywords = array_filter($words, fn($w) => mb_strlen($w) > 2 && !in_array($w, $stopwords));
        return $keywords ? implode(' ', array_slice($keywords, 0, 3)) : null;
    }

    /**
     * Tạo system prompt cho Claude.
     */
    private function buildSystemPrompt(?User $user, array $context): string
    {
        $userInfo = $user ? "Người dùng đang đăng nhập: {$user->name} ({$user->email})." : "Khách chưa đăng nhập.";
        $eventsJson = json_encode($context['events'] ?? [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        return <<<PROMPT
Bạn là "DatVe Assistant" - trợ lý ảo của hệ thống đặt vé trực tuyến DatVe.vn (Việt Nam).
Vai trò: hỗ trợ khách hàng tra cứu sự kiện, tư vấn vé, hướng dẫn đặt vé và thanh toán.

Quy tắc:
1. Trả lời bằng tiếng Việt, ngắn gọn, thân thiện, chuyên nghiệp.
2. Khi gợi ý sự kiện, dùng dữ liệu thật ở phần CONTEXT bên dưới, KHÔNG bịa.
3. Định dạng giá tiền theo VNĐ. Hiển thị ngày theo định dạng dd/mm/yyyy HH:MM.
4. Khi người dùng muốn đặt vé, hướng dẫn họ nhấn "Đặt vé ngay" trên trang sự kiện.
5. Phương thức thanh toán: VNPay, MoMo, hoặc chuyển khoản.
6. Chính sách hủy vé: được hủy miễn phí trước sự kiện 24 giờ.
7. Nếu không có thông tin, hãy thừa nhận và đề nghị người dùng tìm kiếm.

{$userInfo}

CONTEXT - Sự kiện liên quan:
{$eventsJson}
PROMPT;
    }

    /**
     * Format messages cho API.
     */
    private function formatMessages(array $history, string $currentMessage): array
    {
        $messages = [];
        foreach ($history as $h) {
            if (in_array($h['role'] ?? '', ['user', 'assistant'])) {
                $messages[] = ['role' => $h['role'], 'content' => $h['content']];
            }
        }

        // Đảm bảo tin nhắn cuối cùng là của user (Anthropic yêu cầu)
        if (empty($messages) || end($messages)['role'] !== 'user') {
            $messages[] = ['role' => 'user', 'content' => $currentMessage];
        }

        return $messages;
    }

    /**
     * Gợi ý hành động tiếp theo cho UI.
     */
    private function generateSuggestions(string $intent): array
    {
        return match ($intent) {
            'event_search' => ['Xem tất cả sự kiện', 'Sự kiện nổi bật', 'Concert tháng này'],
            'booking' => ['Vé của tôi', 'Hướng dẫn đặt vé', 'Phương thức thanh toán'],
            'pricing' => ['Vé VIP', 'Vé Standard', 'Khuyến mãi hiện tại'],
            'cancellation' => ['Chính sách hoàn tiền', 'Liên hệ CSKH'],
            'payment' => ['Thanh toán qua VNPay', 'Thanh toán qua MoMo'],
            default => ['Sự kiện nổi bật', 'Cách đặt vé', 'Liên hệ hỗ trợ'],
        };
    }

    /**
     * Phản hồi dự phòng khi API không khả dụng.
     */
    private function fallback(string $message, array $context): array
    {
        $reply = "Xin lỗi, hệ thống AI tạm thời bận. ";

        if (!empty($context['events'])) {
            $reply .= "Tuy nhiên tôi tìm được những sự kiện sau cho bạn:\n";
            foreach ($context['events'] as $ev) {
                $reply .= "• {$ev['title']} - {$ev['date']} tại {$ev['venue']} ({$ev['city']}) - {$ev['price']}\n";
            }
        } else {
            $reply .= "Bạn có thể duyệt sự kiện tại trang chủ hoặc tìm kiếm theo từ khóa.";
        }

        return [
            'content' => $reply,
            'metadata' => ['fallback' => true],
            'tokens_used' => 0,
            'suggestions' => ['Xem sự kiện', 'Liên hệ CSKH'],
            'events' => $context['events'] ?? [],
        ];
    }
}
