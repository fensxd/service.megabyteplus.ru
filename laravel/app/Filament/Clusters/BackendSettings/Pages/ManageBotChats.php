<?php

namespace App\Filament\Clusters\BackendSettings\Pages;

use App\Filament\Clusters\BackendSettings\BackendSettingsCluster;
use App\Models\BotChat;
use App\Models\BotMessage;
use App\Services\BotService;
use Filament\Pages\Page;

class ManageBotChats extends Page
{
    protected string $view = 'filament.clusters.backend-settings.pages.manage-bot-chats';
    protected static ?string $cluster = BackendSettingsCluster::class;
    protected static ?string $navigationLabel = 'Настройка Чат-Ботов';
    protected static ?string $title = 'Центр управления ботами';

    public ?int $selectedChatId = null;
    public string $messageText = '';

    public function selectChat(int $chatId): void
    {
        $this->selectedChatId = $chatId;
    }

    public function sendMessage(BotService $botService): void
    {
        if (!$this->selectedChatId || empty(trim($this->messageText))) {
            return;
        }

        $chat = BotChat::findOrFail($this->selectedChatId);
        $message = $botService->sendMessage($chat, $this->messageText);

        if ($message) {
            $this->messageText = '';
        }
    }

    public function getChatsProperty()
    {
        return BotChat::with('bot')->orderByDesc('last_message_at')->get();
    }

    public function getMessagesProperty()
    {
        if (!$this->selectedChatId) {
            return [];
        }
        return BotMessage::where('bot_chat_id', $this->selectedChatId)->orderBy('created_at')->get();
    }

}
