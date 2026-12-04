<?php

namespace App\Filament\Clusters\Landing\Resources\Pages;

use App\Filament\Clusters\Landing\LandingCluster;
use App\Filament\Clusters\Landing\Resources\Pages\Pages\CreatePage;
use App\Filament\Clusters\Landing\Resources\Pages\Pages\EditPage;
use App\Filament\Clusters\Landing\Resources\Pages\Pages\ListPages;
use App\Filament\Clusters\Landing\Resources\Pages\Schemas\PageForm;
use App\Filament\Clusters\Landing\Resources\Pages\Tables\PagesTable;
use App\Models\Page;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';
    protected static ?string $cluster = LandingCluster::class;
    protected static ?string $navigationLabel = 'Новая страница';
    protected static ?string $modelLabel = 'Новостная страница';
    protected static ?string $pluralModelLabel = 'Страницы';

    protected static ?int $navigationSort = 5;


    public static function form(Schema $schema): Schema
    {
        return PageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PagesTable::configure($table);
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
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
