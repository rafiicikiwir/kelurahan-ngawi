<?php

namespace App\Filament\Resources\Rts;

use App\Filament\Clusters\Pengaturan;
use App\Filament\Resources\Rts\Pages\CreateRt;
use App\Filament\Resources\Rts\Pages\EditRt;
use App\Filament\Resources\Rts\Pages\ListRts;
use App\Filament\Resources\Rts\Pages\ViewRt;
use App\Filament\Resources\Rts\Schemas\RtForm;
use App\Filament\Resources\Rts\Schemas\RtInfolist;
use App\Filament\Resources\Rts\Tables\RtsTable;
use App\Models\Rt;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RtResource extends Resource
{
    protected static ?string $model = Rt::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?string $cluster = Pengaturan::class;

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'RT';

    protected static ?string $pluralModelLabel = 'Data RT';

    public static function form(Schema $schema): Schema
    {
        return RtForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return RtInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RtsTable::configure($table);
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
            'index' => ListRts::route('/'),
            'create' => CreateRt::route('/create'),
            'view' => ViewRt::route('/{record}'),
            'edit' => EditRt::route('/{record}/edit'),
        ];
    }
}
