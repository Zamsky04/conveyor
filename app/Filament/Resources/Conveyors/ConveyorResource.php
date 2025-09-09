<?php

namespace App\Filament\Resources\Conveyors;

use App\Filament\Resources\Conveyors\Pages\CreateConveyor;
use App\Filament\Resources\Conveyors\Pages\EditConveyor;
use App\Filament\Resources\Conveyors\Pages\ListConveyors;
use App\Filament\Resources\Conveyors\Schemas\ConveyorForm;
use App\Filament\Resources\Conveyors\Tables\ConveyorsTable;
use App\Models\Conveyor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ConveyorResource extends Resource
{
    protected static ?string $model = Conveyor::class;

    // v4: tipe harus string|BackedEnum|null
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ConveyorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ConveyorsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListConveyors::route('/'),
            'create' => CreateConveyor::route('/create'),
            'edit'   => EditConveyor::route('/{record}/edit'),
        ];
    }
}
