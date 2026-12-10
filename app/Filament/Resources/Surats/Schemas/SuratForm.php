<?php

namespace App\Filament\Resources\Surats\Schemas;

use App\Models\JenisSurat;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class SuratForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengajuan')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Select::make('jenis_surat_id')
                            ->label('Jenis Surat')
                            ->relationship('jenisSurat', 'nama', fn ($query) => $query->where('is_active', true))
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn ($state, callable $set) => $set('data_tambahan', []))
                            ->required(),
                        Select::make('pemohon_id')
                            ->label('Pemohon')
                            ->relationship('pemohon', 'nama')
                            ->getOptionLabelFromRecordUsing(fn ($record): string => $record->nama.' (NIK: '.($record->nik ?? 'belum terbit').')')
                            ->searchable(['nama', 'nik'])
                            ->preload()
                            ->required(),
                        Textarea::make('keperluan')
                            ->label('Keperluan')
                            ->placeholder('Contoh: Keperluan pengurusan bank')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Data Tambahan')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->visible(fn (Get $get): bool => self::fieldTambahanSchema($get('jenis_surat_id')) !== [])
                    ->schema(fn (Get $get): array => self::fieldTambahanSchema($get('jenis_surat_id')))
                    ->columns(2),
            ]);
    }

    /**
     * @return array<Component>
     */
    private static function fieldTambahanSchema(mixed $jenisSuratId): array
    {
        $fields = JenisSurat::query()->find($jenisSuratId)?->field_tambahan ?? [];

        $components = [];

        foreach ($fields as $field) {
            $key = is_array($field) ? ($field['key'] ?? null) : $field;
            if (! $key) {
                continue;
            }

            $label = is_array($field) ? ($field['label'] ?? $key) : $key;
            $type = is_array($field) ? ($field['type'] ?? 'text') : 'text';

            $component = match ($type) {
                'textarea' => Textarea::make('data_tambahan.'.$key)->rows(2),
                'number' => TextInput::make('data_tambahan.'.$key)->numeric(),
                'date' => DatePicker::make('data_tambahan.'.$key)->displayFormat('d-m-Y'),
                default => TextInput::make('data_tambahan.'.$key),
            };

            $components[] = $component
                ->label($label)
                ->columnSpanFull();
        }

        return $components;
    }
}
