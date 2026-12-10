<?php

namespace App\Filament\Resources\Mutasis;

use App\Filament\Clusters\Kependudukan;
use App\Filament\Resources\Mutasis\Pages\CreateMutasi;
use App\Filament\Resources\Mutasis\Pages\EditMutasi;
use App\Filament\Resources\Mutasis\Pages\ListMutasis;
use App\Filament\Resources\Mutasis\Pages\ViewMutasi;
use App\Filament\Resources\Mutasis\Schemas\MutasiForm;
use App\Filament\Resources\Mutasis\Schemas\MutasiInfolist;
use App\Filament\Resources\Mutasis\Tables\MutasisTable;
use App\Models\Mutasi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MutasiResource extends Resource
{
    protected static ?string $model = Mutasi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowRight;

    protected static ?string $cluster = Kependudukan::class;

    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'Mutasi';

    protected static ?string $pluralModelLabel = 'Data Mutasi';

    public static function form(Schema $schema): Schema
    {
        return MutasiForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MutasiInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MutasisTable::configure($table);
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
            'index' => ListMutasis::route('/'),
            'create' => CreateMutasi::route('/create'),
            'view' => ViewMutasi::route('/{record}'),
            'edit' => EditMutasi::route('/{record}/edit'),
        ];
    }
}
