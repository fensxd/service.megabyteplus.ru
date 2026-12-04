<?php

namespace App\Filament\Clusters\AptekaService\Resources\Aptekas;

use App\Filament\Clusters\AptekaService\AptekaServiceCluster;
use App\Filament\Clusters\AptekaService\Resources\Aptekas\Pages\CreateApteka;
use App\Filament\Clusters\AptekaService\Resources\Aptekas\Pages\EditApteka;
use App\Filament\Clusters\AptekaService\Resources\Aptekas\Pages\ListAptekas;
use App\Filament\Clusters\AptekaService\Resources\Aptekas\Schemas\AptekaForm;
use App\Filament\Clusters\AptekaService\Resources\Aptekas\Tables\AptekasTable;
use App\Models\Apteka;
use BackedEnum;
use Filament\Forms\Section;
use Filament\Forms\TextInput;
use Filament\Forms\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AptekaResource extends Resource
{
  protected static ?string $model = Apteka::class;

  protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

  protected static ?string $recordTitleAttribute = 'name';
  protected static ?string $cluster = AptekaServiceCluster::class;
  protected static ?string $navigationLabel = 'Аптеки';
  protected static ?string $modelLabel = 'Аптека';
  protected static ?string $pluralModelLabel = 'Аптеки';

  public static function form(Schema $schema): Schema
  {
    return AptekaForm::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return AptekasTable::configure($table);
  }

  public static function getRelations(): array
  {
    return [
      //
    ];
  }

  public static function getPages(): array
  {
    return [
      'index' => ListAptekas::route('/'),
      'create' => CreateApteka::route('/create'),
      'edit' => EditApteka::route('/{record}/edit'),
    ];
  }
}
