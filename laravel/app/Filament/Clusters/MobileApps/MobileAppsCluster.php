<?php

namespace App\Filament\Clusters\MobileApps;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Support\Icons\Heroicon;

class MobileAppsCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::DevicePhoneMobile;
    protected static ?string $navigationLabel = 'Мобильные Приложения';
    protected static ?string $title = 'Управление приложениями';

    protected static string | \UnitEnum | null $navigationGroup = 'Приложения';
    protected static ?int $navigationSort = 1;

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;
}
