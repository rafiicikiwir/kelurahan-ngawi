<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Rt;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Akun')
                ->schema([
                    TextInput::make('name')
                        ->label('Nama')
                        ->placeholder('Nama lengkap pengguna')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('email')
                        ->label('Email')
                        ->placeholder('Contoh: nama@email.com')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true),
                    TextInput::make('password')
                        ->label('Kata Sandi')
                        ->placeholder('Isi untuk mengubah kata sandi')
                        ->helperText('Kosongkan bila tidak ingin mengubah kata sandi')
                        ->password()
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->dehydrated(fn (?string $state): bool => filled($state)),
                    Toggle::make('is_active')
                        ->label('Aktif')
                        ->helperText('Pengguna nonaktif tidak dapat mengakses panel.')
                        ->default(true)
                        ->required()
                        ->columnSpanFull(),
                ])
                ->columns(2),
            Section::make('Penugasan Wilayah')
                ->description('Tentukan wilayah kerja pengguna agar data yang tampil otomatis dibatasi sesuai wilayahnya.')
                ->schema([
                    Select::make('roles')
                        ->label('Peran')
                        ->relationship('roles', 'name')
                        ->preload()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function (Set $set, mixed $state): void {
                            $role = self::resolveRoleName($state);

                            if (in_array($role, ['super_admin', 'admin', 'lurah'], true)) {
                                $set('rw_id', null);
                                $set('rt_id', null);
                            } elseif ($role === 'rw') {
                                $set('rt_id', null);
                            } elseif ($role === 'rt') {
                                $set('rw_id', null);
                            }
                        })
                        ->rules([
                            function (Get $get): \Closure {
                                return function (string $attribute, mixed $value, \Closure $fail) use ($get): void {
                                    $role = self::resolveRoleName($value);
                                    $rwId = $get('rw_id');
                                    $rtId = $get('rt_id');

                                    if (in_array($role, ['super_admin', 'admin', 'lurah'], true) && ($rwId !== null || $rtId !== null)) {
                                        $fail('Role ini tidak boleh memiliki penugasan wilayah.');
                                    } elseif ($role === 'rt' && ($rtId === null || ($rwId !== null && (int) Rt::query()->whereKey($rtId)->value('rw_id') !== (int) $rwId))) {
                                        $fail('Role RT wajib memiliki RT yang sesuai.');
                                    } elseif ($role === 'rw' && ($rwId === null || $rtId !== null)) {
                                        $fail('Role RW wajib memiliki RW tanpa RT.');
                                    } elseif ($role === 'kader' && $rwId === null && $rtId === null) {
                                        $fail('Role Kader wajib memiliki wilayah.');
                                    }
                                };
                            },
                        ])
                        ->columnSpanFull(),
                    Select::make('rw_id')
                        ->label('RW Penugasan')
                        ->validationAttribute('RW Penugasan')
                        ->relationship('rw', 'nomor')
                        ->getOptionLabelFromRecordUsing(fn ($record): string => 'RW '.$record->nomor)
                        ->searchable(['nomor'])
                        ->preload()
                        ->visible(fn (Get $get): bool => self::tampilkanRw($get('roles')))
                        ->required(fn (Get $get): bool => self::resolveRoleName($get('roles')) === 'rw')
                        ->dehydratedWhenHidden()
                        ->dehydrateStateUsing(fn (Get $get, mixed $state): mixed => self::tampilkanRw($get('roles')) ? $state : null),
                    Select::make('rt_id')
                        ->label('RT Penugasan')
                        ->validationAttribute('RT Penugasan')
                        ->relationship('rt', 'nomor')
                        ->getOptionLabelFromRecordUsing(fn ($record): string => 'RT '.$record->nomor.' / RW '.($record->rw?->nomor ?? '-'))
                        ->searchable(['nomor'])
                        ->preload()
                        ->visible(fn (Get $get): bool => self::tampilkanRt($get('roles')))
                        ->required(fn (Get $get): bool => self::resolveRoleName($get('roles')) === 'rt')
                        ->dehydratedWhenHidden()
                        ->dehydrateStateUsing(fn (Get $get, mixed $state): mixed => self::tampilkanRt($get('roles')) ? $state : null),
                ])
                ->columns(2),
        ]);
    }

    private static function resolveRoleName(mixed $roleValue): ?string
    {
        $roleId = is_array($roleValue) ? ($roleValue[0] ?? null) : $roleValue;

        if ($roleId === null || $roleId === '') {
            return null;
        }

        return Role::query()->whereKey($roleId)->value('name');
    }

    private static function tampilkanRw(mixed $roleValue): bool
    {
        $role = self::resolveRoleName($roleValue);

        if ($role === null) {
            return false;
        }

        return ! in_array($role, ['super_admin', 'admin', 'lurah', 'rt'], true);
    }

    private static function tampilkanRt(mixed $roleValue): bool
    {
        $role = self::resolveRoleName($roleValue);

        if ($role === null) {
            return false;
        }

        return ! in_array($role, ['super_admin', 'admin', 'lurah', 'rw'], true);
    }
}
