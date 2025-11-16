<?php

namespace App\Filament\Resources\PortfolioResource\RelationManagers;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

class ImagesRelationManager extends RelationManager
{
    // nama relasi di model Portofolio
    protected static string $relationship = 'images';

    protected static ?string $title = 'Images';

    // v4: pakai Schema, bukan Forms\Form
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            // simpan satu gambar per row
            FileUpload::make('image_path')
                ->label('Image')
                ->image()
                ->directory('portfolios')
                ->required(),

            // opsional: caption
            // TextInput::make('caption')->maxLength(255),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')->label('Image')->square(),
            ])
            ->headerActions([
                // default: CreateAction sudah tersedia oleh RelationManager
            ])
            ->recordActions([
                DeleteAction::make(),
            ])
            ->toolbarActions([]);
    }
}
