<?php

namespace App\Filament\Clusters\AptekaService\Resources\Aptekas\Pages;

use App\Filament\Clusters\AptekaService\Resources\Aptekas\AptekaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAptekas extends ListRecords
{
    protected static string $resource = AptekaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
