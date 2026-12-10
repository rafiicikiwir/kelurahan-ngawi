<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Akun Pengguna')
                    ->icon('heroicon-o-user')
                    ->description('Rincian data akun dan hak akses pengguna sistem.')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama Lengkap'),
                        TextEntry::make('email')
                            ->label('Alamat Email'),
                        TextEntry::make('roles.name')
                            ->label('Peran (Role)')
                            ->badge()
                            ->placeholder('-'),
                        IconEntry::make('is_active')
                            ->label('Status Akun Aktif')
                            ->boolean(),
                        TextEntry::make('rw.nomor')
                            ->label('RW Penugasan')
                            ->formatStateUsing(fn (?string $state): string => $state ? 'RW '.$state : '-')
                            ->placeholder('-'),
                        TextEntry::make('rt.nomor')
                            ->label('RT Penugasan')
                            ->formatStateUsing(fn (?string $state): string => $state ? 'RT '.$state : '-')
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->label('Waktu Pendaftaran')
                            ->dateTime('d-m-Y H:i')
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->label('Terakhir Diperbarui')
                            ->dateTime('d-m-Y H:i')
                            ->placeholder('-'),
                    ])
                    ->columns(2),
            ]);
    }
}
