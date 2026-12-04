<?php

namespace App\Filament\Clusters\Landing;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Support\Icons\Heroicon;

class LandingCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Briefcase;
    protected static ?string $navigationLabel = 'Основной Сайт';
    protected static ?string $title = 'Управление megabyteplus.ru';

    protected static string | \UnitEnum | null $navigationGroup = 'Сайты';
    protected static ?int $navigationSort = 1;

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;
}
