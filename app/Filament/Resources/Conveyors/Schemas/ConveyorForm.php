<?php

namespace App\Filament\Resources\Conveyors\Schemas;

use App\Models\Conveyor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ConveyorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Conveyor')->columns(2)->schema([
                TextInput::make('name')
                    ->label('Name')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (string $operation, $state, Set $set): void {
                        if ($operation === 'create') {
                            $set('slug', Str::slug((string) $state));
                        }
                    }),

                TextInput::make('slug')
                    ->label('Slug')
                    ->disabled()
                    ->dehydrated()
                    ->maxLength(255)
                    ->unique(Conveyor::class, 'slug', ignoreRecord: true),

                TextInput::make('type')->label('Type')->maxLength(255),
                TextInput::make('location')->label('Location')->maxLength(255),

                Textarea::make('description')->label('Description')->rows(4)->columnSpanFull(),
                TextInput::make('image')->label('Image Path')->maxLength(255),
            ]),
        ]);
    }
}
