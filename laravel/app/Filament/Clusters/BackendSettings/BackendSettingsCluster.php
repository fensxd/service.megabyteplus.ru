<?php

namespace App\Filament\Clusters\BackendSettings;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Support\Icons\Heroicon;

class BackendSettingsCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Cog6Tooth;
    protected static ?string $navigationLabel = 'Настройки панели';
    protected static ?string $title = 'Управление service.megabyteplus.ru';

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;
}
