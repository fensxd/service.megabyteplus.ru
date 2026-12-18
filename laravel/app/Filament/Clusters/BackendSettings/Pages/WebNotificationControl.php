<?php

namespace App\Filament\Clusters\BackendSettings\Pages;

use App\Filament\Clusters\BackendSettings\BackendSettingsCluster;
use App\Models\SiteSetting;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;

class WebNotificationControl extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.clusters.backend-settings.pages.web-notification-control';
    protected static ?string $cluster = BackendSettingsCluster::class;
    protected static ?string $navigationLabel = 'Управление оповещениями';
    protected static ?string $title = 'Настройка SMTP, управление ботами TG, MAX.';
    public ?array $data = [];

    public function mount(): void
    {
        $mailSettings = SiteSetting::getValue('b2b_mail', []);
        if (isset($mailSettings['value']) && is_array($mailSettings['value'])) {
            $mailSettings = $mailSettings['value'];
        }
        if (is_string($mailSettings)) {
            $mailSettings = json_decode($mailSettings, true) ?: [];
        }

        $recipients = $mailSettings['recipients'] ?? ['megabyteplus@yandex.ru'];
        if (is_string($recipients)) {
            $recipients = json_decode($recipients, true) ?: [];
        }

        $this->form->fill([
            'b2b_mail' => [
                'enabled' => (bool)($mailSettings['enabled'] ?? true),
                'recipients' => array_values((array)$recipients),
            ]
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Уведомления на почту')
                    ->schema([
                        Toggle::make('b2b_mail.enabled')
                            ->label('Уведомлять о новых заявках?')
                            ->default(true),

                        TagsInput::make('b2b_mail.recipients')
                            ->label('Адрес получателя')
                            ->placeholder('email@example.ru')
                            ->default(['megabyteplus@yandex.ru'])
                            ->nestedRecursiveRules(['email']),
                    ]),

                Section::make('Уведомления на почту')
                    ->schema([
                        Toggle::make('b2b_mail.enabled')
                            ->label('Уведомлять о новых заявках?')
                            ->default(true),

                        TagsInput::make('b2b_mail.recipients')
                            ->label('Адрес получателя')
                            ->placeholder('email@example.ru')
                            ->default(['megabyteplus@yandex.ru'])
                            ->nestedRecursiveRules(['email']),
                    ]),

            ])->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        if (isset($state['b2b_mail'])) {
            SiteSetting::setValue('b2b_mail', $state['b2b_mail']);
        }

        Notification::make()
            ->title('Сохранено')
            ->success()
            ->send();
    }
}
