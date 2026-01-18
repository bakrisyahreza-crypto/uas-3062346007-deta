<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Pendaftaran;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
class TitikLokasi extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';
    protected string $view = 'filament.pages.titik-lokasi';
    protected static ?string $navigationLabel = 'Titik Lokasi';
    protected static ?string $title = 'Titik Lokasi Pendaftran';
    protected static ?int $navigationSort = 2;

    public function getViewData(): array
    {
       $pendaftarans = Pendaftaran::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($pendaftaran) {
                return [
                    'id' => $pendaftaran->id,
                    'nomor_identitas' => $pendaftaran->nomor_identitas,
                    'nama' => $pendaftaran->nama,
                    'email' => $pendaftaran->email,
                    'latitude' => (float) $pendaftaran->latitude,
                    'longitude' => (float) $pendaftaran->longitude,
                ];
            });
        return [
            'pendaftarans' => $pendaftarans,
        ];
    }
}