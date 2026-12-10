<?php

namespace App\Filament\Resources\Kematians;

use App\Filament\Clusters\Kependudukan;
use App\Filament\Resources\Kematians\Pages\CreateKematian;
use App\Filament\Resources\Kematians\Pages\EditKematian;
use App\Filament\Resources\Kematians\Pages\ListKematians;
use App\Filament\Resources\Kematians\Pages\ViewKematian;
use App\Filament\Resources\Kematians\Schemas\KematianForm;
use App\Filament\Resources\Kematians\Schemas\KematianInfolist;
use App\Filament\Resources\Kematians\Tables\KematiansTable;
use App\Models\Kematian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KematianResource extends Resource
{
    protected static ?string $model = Kematian::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static ?string $cluster = Kependudukan::class;

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'Kematian';

    protected static ?string $pluralModelLabel = 'Data Kematian';

    public static function form(Schema $schema): Schema
    {
        return KematianForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KematianInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KematiansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKematians::route('/'),
            'create' => CreateKematian::route('/create'),
            'view' => ViewKematian::route('/{record}'),
            'edit' => EditKematian::route('/{record}/edit'),
        ];
    }
}
