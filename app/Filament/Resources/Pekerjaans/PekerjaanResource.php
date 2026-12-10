<?php

namespace App\Filament\Resources\Pekerjaans;

use App\Filament\Clusters\Pengaturan;
use App\Filament\Resources\Pekerjaans\Pages\CreatePekerjaan;
use App\Filament\Resources\Pekerjaans\Pages\EditPekerjaan;
use App\Filament\Resources\Pekerjaans\Pages\ListPekerjaans;
use App\Filament\Resources\Pekerjaans\Pages\ViewPekerjaan;
use App\Filament\Resources\Pekerjaans\Schemas\PekerjaanForm;
use App\Filament\Resources\Pekerjaans\Schemas\PekerjaanInfolist;
use App\Filament\Resources\Pekerjaans\Tables\PekerjaansTable;
use App\Models\Pekerjaan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PekerjaanResource extends Resource
{
    protected static ?string $model = Pekerjaan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $cluster = Pengaturan::class;

    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'Pekerjaan';

    protected static ?string $pluralModelLabel = 'Data Pekerjaan';

    public static function form(Schema $schema): Schema
    {
        return PekerjaanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PekerjaanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PekerjaansTable::configure($table);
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
            'index' => ListPekerjaans::route('/'),
            'create' => CreatePekerjaan::route('/create'),
            'view' => ViewPekerjaan::route('/{record}'),
            'edit' => EditPekerjaan::route('/{record}/edit'),
        ];
    }
}
