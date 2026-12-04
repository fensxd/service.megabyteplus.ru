<?php

namespace App\Filament\Clusters\AptekaService;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Support\Icons\Heroicon;

class AptekaServiceCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::PlusCircle;
    protected static ?string $navigationLabel = 'Справочная Система';
    protected static ?string $title = 'Управление apteka.megabyteplus.ru';

    protected static string | \UnitEnum | null $navigationGroup = 'Сайты';
    protected static ?int $navigationSort = 2;

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;
}
