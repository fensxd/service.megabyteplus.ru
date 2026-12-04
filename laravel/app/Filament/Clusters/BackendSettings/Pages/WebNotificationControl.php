<?php

namespace App\Filament\Clusters\BackendSettings\Pages;

use App\Filament\Clusters\BackendSettings\BackendSettingsCluster;
use App\Models\SiteSetting;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WebNotificationControl extends Page
{
    protected string $view = 'filament.pages.web-notification-control';
    protected static ?string $cluster = BackendSettingsCluster::class;
    protected static ?string $navigationLabel = 'Управление оповещениями';
    protected static ?string $title = 'Настройка SMTP, управление ботами TG, MAX.';
    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::whereIn('key', [
            'b2b_mail',
        ])->pluck('value', 'key');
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

                        TagsInput::make('b2b_mail.recepients')
                            ->label('Адрес получателя')
                            ->placeholder('email@example.ru')
                            ->default(['megabyteplus@yandex.ru'])
                            ->nestedRecursiveRules(['email']),
                    ]),

            ])->statePath('data');
    }
}
