<?php

namespace App\Filament\Resources\Conveyors\Pages;

use App\Filament\Resources\Conveyors\ConveyorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditConveyor extends EditRecord
{
    protected static string $resource = ConveyorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
