<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PortfolioResource\Pages;
use App\Filament\Resources\PortfolioResource\Schemas\PortfolioForm;
use App\Filament\Resources\PortfolioResource\Tables\PortfoliosTable;
use App\Filament\Resources\PortfolioResource\RelationManagers\ImagesRelationManager;
use App\Models\Portofolio;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class PortfolioResource extends Resource
{
    protected static ?string $model = Portofolio::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return PortfolioForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PortfoliosTable::configure($table);
    }

    // === tampilkan relasi Images di halaman record (Edit) ===
    public static function getRelations(): array
    {
        return [
            ImagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPortfolios::route('/'),
            'create' => Pages\CreatePortfolio::route('/create'),
            'edit'   => Pages\EditPortfolio::route('/{record}/edit'),
        ];
    }
}
