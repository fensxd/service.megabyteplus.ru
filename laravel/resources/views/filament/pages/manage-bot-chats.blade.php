<x-filament-panels::page>
    <div class="grid grid-cols-12 gap-4 h-[750px] bg-white rounded-xl shadow border border-gray-200 overflow-hidden"
         wire:poll.3s>
        <div class="col-span-4 border-r border-gray-200 flex flex-col h-full bg-gray-50">
            <div class="p-3 border-b font-bold text-gray-700">Диалоги</div>
            <div class="overflow-y-auto flex-1">
                @foreach($this->chats as $chat)
                    <div wire:click="selectChat({{ $chat->id }})"
                         class="p-3 border-b cursor-pointer hover:bg-gray-100 transition {{ $selectedChatId === $chat->id ? 'bg-primary-50 border-l-4 border-primary-500' : '' }}">
                        <div class="flex justify-between items-center mb-1">
                            <span
                                class="font-semibold text-sm">{{ $chat->user_name ?? 'Пользователь #' . $chat->external_chat_id }}</span>
                            <span
                                class="text-xs px-2 py-0.5 rounded text-white {{ $chat->bot->provider === 'telegram' ? 'bg-sky-500' : 'bg-purple-600' }}">
                                {{ strtoupper($chat->bot->provider) }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-500 truncate">
                            {{ $chat->bot->name }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-span-8 flex flex-col h-full">
            @if($selectedChatId)
                <div class="p-3 border-b bg-gray-50 font-bold">
                    Чат с {{ $this->chats->firstWhere('id', $selectedChatId)?->user_name }}
                </div>

                {{-- Сообщения --}}
                <div class="flex-1 p-4 overflow-y-auto flex flex-col gap-3">
                    @foreach($this->messages as $msg)
                        <div
                            class="max-w-[70%] p-3 rounded-lg text-sm {{ $msg->direction === 'outgoing' ? 'ml-auto bg-primary-600 text-white' : 'mr-auto bg-gray-100 text-gray-800' }}">
                            {{ $msg->text }}
                            <div class="text-[10px] opacity-75 text-right mt-1">
                                {{ $msg->created_at->format('H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-3 border-t flex gap-2">
                    <input type="text"
                           wire:model="messageText"
                           wire:keydown.enter="sendMessage"
                           placeholder="Напишите ответ..."
                           class="flex-1 rounded-lg border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500">
                    <button wire:click="sendMessage"
                            class="px-4 py-2 bg-primary-600 text-white font-semibold rounded-lg text-sm hover:bg-primary-700">
                        Отправить
                    </button>
                </div>
            @else
                <div class="flex-1 flex items-center justify-center text-gray-400">
                    Выберите чат из списка слева для начала общения
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
