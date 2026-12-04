<?php

namespace App\Filament\Clusters\AptekaService\Resources\Aptekas\Pages;

use App\Filament\Clusters\AptekaService\Resources\Aptekas\AptekaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditApteka extends EditRecord
{
    protected static string $resource = AptekaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
