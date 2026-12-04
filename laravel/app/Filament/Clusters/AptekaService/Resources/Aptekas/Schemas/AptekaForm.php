<?php

namespace App\Filament\Clusters\AptekaService\Resources\Aptekas\Schemas;

use App\Filament\Resources\Aptekas\Schemas\Forms;
use App\Filament\Resources\Aptekas\Schemas\get;
use Filament\Forms\Section;
use Filament\Forms\TextInput;
use Filament\Forms\Toggle;
use Filament\Schemas\Schema;

class AptekaForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        Section::make('Информация')
          ->schema([
            Forms\Components\TextInput::make('name')
              ->label('Название')
              ->required(),
            Forms\Components\TextInput::make('address')
              ->label('Адрес')
              ->required(),
            Forms\Components\Toggle::make('is_active')
              ->label('Отображение на сайте ?')
              ->disabled(),
          ])->columns(2),

        Section::make('Отображение в справочной')
          ->description('Отключает отображение аптеки на справочной вне зависимости от ее статуса в системе')
          ->schema([
            Forms\Components\Toggle::make('is_force_hidden')
              ->label('Принудительно скрыть')
              ->onColor('danger')
              ->offColor('gray'),
            Forms\Components\TextInput::make('override_reason')
              ->label('Причина отключения'),
          ]),
      ]);
  }
}
