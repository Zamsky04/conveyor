<?php

namespace App\Filament\Resources\PortfolioResource\Schemas;

use App\Models\Portofolio;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PortfolioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Portfolio')->columns(2)->schema([
                TextInput::make('title')
                    ->label('Title')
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
                    ->unique(Portofolio::class, 'slug', ignoreRecord: true),

                RichEditor::make('description')
                    ->label('Description')
                    ->columnSpanFull(),

                FileUpload::make('cover_image')
                    ->label('Cover Image')
                    ->image()
                    ->directory('portfolios') // sesuaikan kalau perlu
                    ->columnSpanFull(),
            ]),
        ]);
    }
}
