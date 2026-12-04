<?php

namespace App\Filament\Clusters\Landing\Pages;

use App\Filament\Clusters\Landing\LandingCluster;
use App\Models\B2bLead;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class B2bLeads extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.b2b-leads';
    protected static ?string $cluster = LandingCluster::class;
    protected static ?string $navigationLabel = 'Заявки на приобретение';
    protected static ?string $title = 'Список входящих заявок на приобретение лицензии.';
    protected static ?int $navigationSort = 1;

    public function getMaxContentWidth(): Width
    {
        return Width::Full;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = B2bLead::where('status', 'new')->count();
        return $count > 0 ? (string)$count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(B2bLead::query())
            ->defaultSort('created_at', 'desc')
            ->poll('30s')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Дата создания')
                    ->since()
                    ->tooltip(fn(B2bLead $record): string => $record->created_at->format('d.m.Y H:i'))
                    ->sortable(),

                TextColumn::make('company')
                    ->label('Организация/ИНН')
                    ->searchable(['company', 'company_inn'])
                    ->wrap()
                    ->description(
                        fn(B2bLead $record): string => $record->company_inn
                            ? "ИНН: {$record->company_inn}" . ($record->company_kpp ? " | КПП: {$record->company_kpp}" : '')
                            : "ИНН - отсутсвует"
                    )
                    ->copyable()
                    ->copyableState(
                        fn(B2bLead $record): string => $record->company_inn ?: $record->company
                    ),

                TextColumn::make('name')
                    ->label('Контактное лицо')
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Телефон')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('tariff_name')
                    ->label('Тариф')
                    ->badge()
                    ->description(fn(B2bLead $record): ?string => $record->from_calculator ? $record->tariff_terms : null)
                    ->state(function (B2bLead $record): string {
                        if (!$record->from_calculator) {
                            return 'Заявка без уточнения тарифа';
                        }
                        $prefix = $record->app_type === 'apteka' ? 'УМА' : 'УМБ';
                        return "{$prefix}: {$record->tariff_name}";
                    }),

                IconColumn::make('has_platform')
                    ->label('Поставка 1С')
                    ->boolean()
                    ->trueIcon(Heroicon::CheckCircle)
                    ->falseIcon(Heroicon::MinusCircle)
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->alignCenter(),

                TextColumn::make('licenses_seats')
                    ->label('Лицензии 1С:ПРОФ')
                    ->alignCenter()
                    ->badge(fn(B2bLead $record): bool => $record->licenses_seats > 0)
                    ->state(
                        fn(B2bLead $record): string => $record->licenses_seats > 0
                            ? "{$record->licenses_seats} раб. мест" : '-'
                    ),

                IconColumn::make('is_annual')
                    ->label('Годовая предоплата')
                    ->boolean()
                    ->trueIcon(Heroicon::CheckCircle)
                    ->falseIcon(Heroicon::MinusCircle)
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->alignCenter(),

                TextColumn::make('tariff_price')
                    ->label('Итого за подключение')
                    ->state(fn(B2bLead $record): string => $record->tariff_price ? "{$record->tariff_price} руб." : '-'),

                SelectColumn::make('status')
                    ->label('Статус')
                    ->options([
                        'new' => 'Новая',
                        'in_progress' => 'В работе',
                        'invoice_sent' => 'Счет выставлен',
                        'won' => 'Оплачено',
                        'rejected' => 'Отказ',
                    ])
                    ->default('new')
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        'new' => 'Новые',
                        'in_progress' => 'В работе',
                        'invoice_sent' => 'Счет выставлен',
                        'won' => 'Оплачено',
                        'rejected' => 'Отказ',
                    ]),

                TernaryFilter::make('from_calculator')
                    ->label('С деталями тарифа')
                    ->trueLabel('С выбранным тарифом')
                    ->falseLabel('Без уточнения тарифа'),
            ])
            ->recordActions([
                Action::make('process')
                    ->label('Карточка')
                    ->icon(Heroicon::ChatBubbleLeftEllipsis)
                    ->fillForm(fn(B2bLead $record): array => [
                        'status' => $record->status,
                        'manager_comment' => $record->manager_comment,
                    ])
                    ->schema([
                        Select::make('status')
                            ->label('Задать статус')
                            ->options([
                                'new' => 'Новая',
                                'in_progress' => 'В работе',
                                'invoice_sent' => 'Счет выставлен',
                                'won' => 'Оплачено',
                                'rejected' => 'Отказ',
                            ])
                            ->required(),

                        Textarea::make('manager_comment')
                            ->label('Комментарий / описание')
                            ->rows(4),

                    ])
                    ->action(function (B2bLead $record, array $data): void {
                        $record->update([
                            'status' => $data['status'],
                            'manager_comment' => $data['manager_comment'],
                        ]);
                    }),
            ]);
    }

}
