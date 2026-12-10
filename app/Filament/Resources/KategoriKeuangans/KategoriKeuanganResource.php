<?php

namespace App\Filament\Resources\KategoriKeuangans;

use App\Filament\Clusters\Keuangan;
use App\Filament\Resources\KategoriKeuangans\Pages\CreateKategoriKeuangan;
use App\Filament\Resources\KategoriKeuangans\Pages\EditKategoriKeuangan;
use App\Filament\Resources\KategoriKeuangans\Pages\ListKategoriKeuangans;
use App\Filament\Resources\KategoriKeuangans\Schemas\KategoriKeuanganForm;
use App\Filament\Resources\KategoriKeuangans\Tables\KategoriKeuangansTable;
use App\Models\KategoriKeuangan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KategoriKeuanganResource extends Resource
{
    protected static ?string $model = KategoriKeuangan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $cluster = Keuangan::class;

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Kategori Keuangan';

    protected static ?string $modelLabel = 'Kategori Keuangan';

    protected static ?string $pluralModelLabel = 'Kategori Keuangan';

    public static function form(Schema $schema): Schema
    {
        return KategoriKeuanganForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KategoriKeuangansTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKategoriKeuangans::route('/'),
            'create' => CreateKategoriKeuangan::route('/create'),
            'edit' => EditKategoriKeuangan::route('/{record}/edit'),
        ];
    }
}
