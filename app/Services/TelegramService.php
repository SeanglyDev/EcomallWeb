<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TelegramService
{
    public function sendMessage(string $message): void
    {
        $token = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        if (!$token || !$chatId) {
            throw new \RuntimeException('Telegram bot token or chat ID is not configured.');
        }

        $response = Http::asForm()->post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true,
        ]);

        if (!$response->successful() || !$response->json('ok')) {
            throw new \RuntimeException('Telegram sendMessage failed: ' . $response->body());
        }
    }
}
