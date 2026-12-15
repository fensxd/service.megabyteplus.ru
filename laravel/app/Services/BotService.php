<?php

namespace App\Services;

use App\Models\BotChat;
use App\Models\BotMessage;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Http;

class BotService
{
    public function sendMessage(BotChat $chat, string $text): BotMessage
    {
        $bot = $chat->bot;
        $extId = null;

        try {

            if ($bot->provider === 'telegram') {
                $response = Http::withOptions([
                    'ip_resolve' => 'v4',
                ])->timeout(20)
                    ->post('https://api.telegram.org/bot{$bot->token}/sendMessage', [
                        'chat_id' => $chat->external_chat_id,
                        'text' => $text,
                    ]);

                if ($response->failed()) {
                    throw new \Exception('TG ERROR: ' . $response->json('description') ?? $response->body());
                }

                $extId = $response->json('result.message_id');
            }

            elseif ($bot->provider === 'max') {
                $response = Http::withHeaders([
                    'Authorization' => $bot->token,
                ])->post('https://platform-api2.max.ru/messages', [
                    'chat_id' => $chat->external_chat_id,
                    'text' => $text,
                ]);

                if ($response->failed()) {
                    throw new \Exception('MAX ERROR: ' . $response->body());
                }

                $extId = $response->json('message_id');
            }

        } catch (\Throwable $e) {

            Log::error("SEND ERROR, BOT #{$bot->id} ({$bot->provider}): " . $e->getMessage());
            Notification::make()
                ->title('Сообщение не отправлено')
                ->body('Нет связи с сервером ' . $bot->provider . ':' . $e->getMessage())
                ->danger()
                ->send();

            return ;
        }

        return BotMessage::create([
            'bot_chat_id' => $chat->id,
            'direction' => 'outgoing',
            'text' => $text,
            'external_message_id' => $extId,
        ]);
    }
}
