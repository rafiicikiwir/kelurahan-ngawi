<?php

namespace App\Filament\Resources\KelurahanProfils;

use App\Filament\Clusters\Pengaturan;
use App\Filament\Resources\KelurahanProfils\Pages\CreateKelurahanProfil;
use App\Filament\Resources\KelurahanProfils\Pages\EditKelurahanProfil;
use App\Filament\Resources\KelurahanProfils\Pages\ListKelurahanProfils;
use App\Filament\Resources\KelurahanProfils\Pages\ViewKelurahanProfil;
use App\Filament\Resources\KelurahanProfils\Schemas\KelurahanProfilForm;
use App\Filament\Resources\KelurahanProfils\Schemas\KelurahanProfilInfolist;
use App\Filament\Resources\KelurahanProfils\Tables\KelurahanProfilsTable;
use App\Models\KelurahanProfil;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KelurahanProfilResource extends Resource
{
    protected static ?string $model = KelurahanProfil::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $cluster = Pengaturan::class;

    protected static ?string $navigationLabel = 'Profil Kelurahan';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Profil Kelurahan';

    protected static ?string $pluralModelLabel = 'Profil Kelurahan';

    public static function form(Schema $schema): Schema
    {
        return KelurahanProfilForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return KelurahanProfilInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KelurahanProfilsTable::configure($table);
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
            'index' => ListKelurahanProfils::route('/'),
            'create' => CreateKelurahanProfil::route('/create'),
            'view' => ViewKelurahanProfil::route('/{record}'),
            'edit' => EditKelurahanProfil::route('/{record}/edit'),
        ];
    }
}
