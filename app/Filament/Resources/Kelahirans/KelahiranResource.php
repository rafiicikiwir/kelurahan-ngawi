<?php

namespace App\Filament\Resources\Kelahirans;

use App\Filament\Clusters\Kependudukan;
use App\Filament\Resources\Kelahirans\Pages\CreateKelahiran;
use App\Filament\Resources\Kelahirans\Pages\EditKelahiran;
use App\Filament\Resources\Kelahirans\Pages\ListKelahirans;
use App\Filament\Resources\Kelahirans\Pages\ViewKelahiran;
use App\Filament\Resources\Kelahirans\Schemas\KelahiranForm;
use App\Filament\Resources\Kelahirans\Schemas\KelahiranInfolist;
use App\Filament\Resources\Kelahirans\Tables\KelahiransTable;
use App\Models\Kelahiran;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KelahiranResource extends Resource
{
    protected static ?string $model = Kelahiran::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $cluster = Kependudukan::class;

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Kelahiran';

    protected static ?string $pluralModelLabel = 'Data Kelahiran';

    public static function form(Schema $schema): Schema
    {
        return KelahiranForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KelahiranInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KelahiransTable::configure($table);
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
            'index' => ListKelahirans::route('/'),
            'create' => CreateKelahiran::route('/create'),
            'view' => ViewKelahiran::route('/{record}'),
            'edit' => EditKelahiran::route('/{record}/edit'),
        ];
    }
}
