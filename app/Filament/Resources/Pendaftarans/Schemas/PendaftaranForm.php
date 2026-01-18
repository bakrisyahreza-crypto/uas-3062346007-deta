<?php

namespace App\Filament\Resources\Pendaftarans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class PendaftaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               TextInput::make('nomor_identitas')
                    ->label('Nomor Identitas')
                    ->required()
                    ->maxLength(255),
                TextInput::make('nama')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                TextInput::make('tempat_lahir')
                    ->label('Tempat Lahir')
                    ->required()
                    ->maxLength(255),
                TextInput::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->required()
                    ->maxLength(255),
                    Select::make('agama')
                    ->label('agama')
                    ->options([
                        'islam' => 'islam',
                        'kristen' => 'kristen',
                        'katolik' => 'katolik',
                        'hindu' => 'hindu',
                        'budha' => 'budha',
                    ])
                    ->required(),

                TextInput::make('alamat')
                    ->label('alamat')
                    ->required(),
                TextInput::make('nomor_telepon')
                    ->label('Nomor Telepon')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('email')
                    ->required()
                    ->maxLength(255),
                TextInput::make('latitude')
                    ->label('Latitude')
                    ->numeric()
                    ->step('any')
                    ->nullable()
                    ->helperText('Contoh: -3.28947692'),
                TextInput::make('longitude')
                    ->label('Longitude')
                    ->numeric()
                    ->step('any')
                    ->nullable()
                    ->helperText('Contoh: 114.5895968'),
            ]);
    }
}