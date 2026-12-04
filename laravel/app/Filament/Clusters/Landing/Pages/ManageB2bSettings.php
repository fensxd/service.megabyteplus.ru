<?php

namespace App\Filament\Clusters\Landing\Pages;

use App\Filament\Clusters\Landing\LandingCluster;
use App\Models\SiteSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageB2bSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.pages.manage-b2b-settings';
    protected static ?string $cluster = LandingCluster::class;
    protected static ?string $navigationLabel = 'Прайс-листы, сертификаты, патенты';
    protected static ?string $title = 'Управление документами на основном сайте';
    public ?array $data = [];

    protected static ?int $navigationSort = 2;

    public function mount(): void
    {
        $settings = SiteSetting::whereIn('key', [
            'price_page_data',
            'b2b_seo',
            'calculator_pricing',
            'b2b_certificates',
            'b2b_media',
        ])->pluck('value', 'key');

        $this->form->fill([

            'b2b_seo' => $settings['b2b_seo'] ?? [],

            'price_page_data' => $settings['price_page_data'] ?? [
                    'yandexdisk_price_url' => 'https://disk.yandex.ru/d/4qD3eY38I_ClYg',
                    'umb_price_url' => 'https://disk.yandex.ru/i/soStH05c9EP58g',
                    'umb_price_update_date' => '20.04.2026',
                    'uma_price_url' => 'https://disk.yandex.ru/i/0829R8VGcuZa6g',
                    'uma_price_update_date' => '20.04.2026',
                    'umb_price_future_url' => 'https://disk.yandex.ru/i/2yvdd8Da6uawkA',
                    'uma_price_future_url' => 'https://disk.yandex.ru/i/SpFvKOGrsRzMqA',
                ],

            'calculator_pricing' => $settings['calculator_pricing'] ?? [
                    'annual_discount' => 15,
                    'platform_price' => 20100,
                    'tiers_bolnitsa' => [
                        ['id' => 't1', 'name' => 'Минимальный', 'points' => '1 точка', 'price' => 13672, 'hours' => 5, 'updates' => '1 раз в месяц'],
                        ['id' => 't2', 'name' => 'Максимальный', 'points' => 'От 2 до 10 точек', 'price' => 19953, 'hours' => 15, 'updates' => 'Еженедельно'],
                        ['id' => 't3', 'name' => 'Максимальный+', 'points' => 'От 11 до 20 точек', 'price' => 24640, 'hours' => 18, 'updates' => 'Еженедельно'],
                        ['id' => 't4', 'name' => 'Максимальный++', 'points' => 'От 21 до 30 точек', 'price' => 29328, 'hours' => 20, 'updates' => 'Еженедельно'],
                        ['id' => 't5', 'name' => 'Максимальный - 3+', 'points' => 'От 31 до 40 точек', 'price' => 34015, 'hours' => 23, 'updates' => 'Еженедельно'],
                        ['id' => 't6', 'name' => 'Максимальный - 4+', 'points' => 'От 41 до 50 точек', 'price' => 40265, 'hours' => 25, 'updates' => 'Еженедельно'],
                    ],
                    'tiers_apteka' => [
                        ['id' => 't1', 'name' => 'Минимальный', 'points' => '1 точка с ККМ', 'price' => 11839, 'hours' => 5, 'updates' => 'Еженедельно'],
                        ['id' => 't2', 'name' => 'Максимальный', 'points' => 'От 2 до 10 точек', 'price' => 19921, 'hours' => 15, 'updates' => 'Еженедельно'],
                        ['id' => 't3', 'name' => 'Максимальный+', 'points' => 'От 11 до 20 точек', 'price' => 24609, 'hours' => 18, 'updates' => 'Еженедельно'],
                        ['id' => 't4', 'name' => 'Максимальный++', 'points' => 'От 21 до 30 точек', 'price' => 29296, 'hours' => 20, 'updates' => 'Еженедельно'],
                        ['id' => 't5', 'name' => 'Максимальный - 3+', 'points' => 'От 31 до 40 точек', 'price' => 33984, 'hours' => 23, 'updates' => 'Еженедельно'],
                        ['id' => 't6', 'name' => 'Максимальный - 4+', 'points' => 'От 41 до 50 точек', 'price' => 40234, 'hours' => 25, 'updates' => 'Еженедельно'],
                    ],
                ],

            'b2b_certificates' => $settings['b2b_certificates'] ?? [
                    'registry_extract_url' => 'https://reestr.digital.gov.ru/reestr/305787/?PRINT=Y',
                    'rcis' => [],
                    'patents' => [],
                ],

            'b2b_media' => $settings['b2b_media'] ?? [
                    'videos' => [],
                ],
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('settingsTabs')
                    ->tabs([
                        Tab::make('Управление SEO')
                            ->icon(Heroicon::GlobeAlt)
                            ->schema([
                                Section::make('Метатеги')
                                    ->schema([
                                        Tabs::make('PagesSeoTabs')->tabs([
                                            $this->makeSeoFieldsFor('home', 'Главная'),
                                            $this->makeSeoFieldsFor('price', 'Стоимомть (/price)'),
                                            $this->makeSeoFieldsFor('cert', 'Сертификация (/cert)'),
                                            $this->makeSeoFieldsFor('media', 'Галерея (/media)'),

                                            $this->makeSeoFieldsFor('bolnitsa', 'УМБ (/services/bolnitsa)'),
                                            $this->makeSeoFieldsFor('apteka', 'УМА (/services/apteka)'),
                                            $this->makeSeoFieldsFor('mobile', 'МА (/services/mobile)'),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('Тарифы в калькуляторе')
                            ->icon(Heroicon::Calculator)
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('calculator_pricing.annual_discount')
                                        ->label('Скидка за годовую подписку в %')
                                        ->numeric()->default(15)->required(),

                                    TextInput::make('calculator_pricing.platform_price')
                                        ->label('Цена за поставку 1C Платформы')
                                        ->numeric()->default(20100)->required(),
                                ]),

                                Section::make('Сетка тарифов: УМБ')
                                    ->schema([
                                        Repeater::make('calculator_pricing.tiers_bolnitsa')
                                            ->label('Уровни тарифов')
                                            ->schema([
                                                TextInput::make('name')
                                                    ->label('Название')
                                                    ->required(),

                                                TextInput::make('points')
                                                    ->label('Кол-во точек')
                                                    ->required(),

                                                TextInput::make('price')
                                                    ->label('Цена в мес.')
                                                    ->numeric()
                                                    ->required(),

                                                TextInput::make('hours')
                                                    ->label('Часы доработок')
                                                    ->numeric()
                                                    ->required(),

                                                TextInput::make('updates')
                                                    ->label('Обновления')
                                                    ->default('автоматически'),
                                            ])->columns(4)->reorderableWithButtons(),
                                    ]),

                                Section::make('Сетка тарифов: УМА')
                                    ->schema([
                                        Repeater::make('calculator_pricing.tiers_apteka')
                                            ->label('Уровни тарифов')
                                            ->schema([
                                                TextInput::make('name')
                                                    ->label('Название')
                                                    ->required(),

                                                TextInput::make('points')
                                                    ->label('Кол-во точек')
                                                    ->required(),

                                                TextInput::make('price')
                                                    ->label('Цена в мес.')
                                                    ->numeric()
                                                    ->required(),

                                                TextInput::make('hours')
                                                    ->label('Часы доработок')
                                                    ->numeric()
                                                    ->required(),

                                                TextInput::make('updates')
                                                    ->label('Обновления')
                                                    ->default('автоматически'),
                                            ])->columns(4)->reorderableWithButtons(),
                                    ]),
                            ]),

                        Tab::make('Документы с прайсом')
                            ->icon(Heroicon::Document)
                            ->schema([
                                Section::make('Облако прайс-листов')
                                    ->schema([
                                        TextInput::make('price_page_data.yandexdisk_price_url')
                                            ->label('Облачный архив всех прайс-листов'),

                                        Grid::make(2)->schema([
                                            TextInput::make('price_page_data.umb_price_url')
                                                ->label('ссылка на прайс УМБ')
                                                ->required(),
                                            TextInput::make('price_page_data.umb_price_update_date')
                                                ->label('дата обновления (УМБ)')
                                                ->required(),
                                            TextInput::make('price_page_data.uma_price_url')
                                                ->label('ссылка на прайс УМА')
                                                ->required(),
                                            TextInput::make('price_page_data.uma_price_update_date')
                                                ->label('дата обновления УМА')
                                                ->required(),
                                        ]),

                                        Grid::make(2)->schema([
                                            TextInput::make('umb_price_future_url')
                                                ->label('ссылка на будущий прайс УМБ (необязательно)'),
                                            TextInput::make('uma_price_future_url')
                                                ->label('ссылка на будущий прайс УМА (необязательно)'),
                                        ]),
                                    ]),
                            ]),

                        Tab::make('Сертификация')
                            ->icon(Heroicon::AcademicCap)
                            ->schema([
                                TextInput::make('b2b_certificates.registry_extract_url')
                                    ->label('ссылка на выписку из Реестра отеч. ПО')
                                    ->required(),

                                Section::make('Сертификаты РЦИС')
                                    ->schema([

                                        Repeater::make('b2b_certificates.rcis')
                                            ->label('Сертификаты РЦИС')
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Название')
                                                    ->required(),

                                                FileUpload::make('image')
                                                    ->label('Изображения')
                                                    ->disk('public')->directory('b2b/certs')->image()->required(),
                                            ])->columns(2),
                                    ]),

                                Section::make('Патенты роспатент')
                                    ->schema([
                                        Repeater::make('b2b_certificates.patents')
                                            ->label('Список патентов')
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Название')
                                                    ->required(),

                                                FileUpload::make('image')
                                                    ->label('Изображения')
                                                    ->disk('public')->directory('b2b/certs')->image()->required(),
                                            ])->columns(2),
                                    ]),
                            ]),

                        Tab::make('Фото-видео галерея')
                            ->icon(Heroicon::VideoCamera)
                            ->schema([
                                Repeater::make('b2b_media.videos')
                                    ->label('Видеоматериал и презентации')
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Название')
                                            ->required(),

                                        TextInput::make('category')
                                            ->label('Категория (УМА, УМБ, Мобильное, ...)'),

                                        TextInput::make('video_url')
                                            ->label('Ссылка')
                                            ->required(),

                                        FileUpload::make('preview')
                                            ->label('Обложка (необяз.)')
                                            ->disk('public')->directory('b2b/media')->image()->required(),
                                    ])
                            ])->columns(2),
                    ]),
            ])->statePath('data');
    }

    protected function makeSeoFieldsFor(string $pageKey, string $pageLabel): Tab
    {
        return Tab::make($pageLabel)->schema([
            TextInput::make("b2b_seo.{$pageKey}.title")
                ->label('Title')
                ->placeholder('[Заголовок ...] | Мегабайт Плюс')
                ->required(),

            Textarea::make("b2b_seo.{$pageKey}.description")
                ->label('Description')
                ->rows(3)
                ->placeholder('Описание для поисковой выдачи, >150 символов'),

            FileUpload::make("b2b_seo.{$pageKey}.image")
                ->label('OpenGraph заставка для ссылки и мессенжеров (необяз.)')
                ->disk('public')->directory('b2b/seo')->image()->imageCropAspectRatio('1200:630'),
        ]);
    }

    public function save(): void
    {
        $formData = $this->form->getState();

        foreach ($formData as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        Notification::make()
            ->title('Настройки применены')
            ->success()
            ->send();
    }
}
