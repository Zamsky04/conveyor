<?php

namespace App\Filament\Resources\Conveyors\Pages;

use App\Filament\Resources\Conveyors\ConveyorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListConveyors extends ListRecords
{
    protected static string $resource = ConveyorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
