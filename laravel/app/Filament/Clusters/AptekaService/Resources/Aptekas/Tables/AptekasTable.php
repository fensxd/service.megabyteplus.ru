<?php

namespace App\Filament\Clusters\AptekaService\Resources\Aptekas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns;
use Filament\Tables\Filters;
use Filament\Tables\Table;

class AptekasTable
{
  public static function configure(Table $table): Table
  {
    return $table

      ->columns([
        Columns\TextColumn::make('name')
          ->label('Название')
          ->searchable()
          ->sortable(),
        Columns\TextColumn::make('address')
          ->label('Адрес')
          ->searchable()
          ->limit(40),
        Columns\IconColumn::make('is_active')
          ->label('Статус')
          ->boolean(),
        Columns\ToggleColumn::make('is_force_hidden')
          ->label('Отображается на сайте ?')
          ->onColor('danger')
          ->offColor('gray'),
      ])

      ->filters([
        Filters\TernaryFilter::make('is_force_hidden')
          ->label('Только скрытые'),
      ])

      ->recordActions([
        EditAction::make(),
      ])
      ->toolbarActions([
        BulkActionGroup::make([
          DeleteBulkAction::make(),
        ]),
      ]);
  }
}
