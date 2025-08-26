<?php

namespace App\Filament\Widgets;

use App\Models\DeteksiHama;
use App\Models\OrgPenTan;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TopOptDetectedWidget extends BaseWidget
{
    protected static ?string $heading = 'OPT Paling Sering Terdeteksi';
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                OrgPenTan::withCount('deteksiHama')
                    ->orderBy('deteksi_hama_count', 'desc')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->circular()
                    ->size(40),
                Tables\Columns\TextColumn::make('nama_opt')
                    ->label('Nama OPT')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jenis')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Hama' => 'danger',
                        'Penyakit' => 'warning',
                        'Gulma' => 'success',
                        'Vertebrata' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('deteksi_hama_count')
                    ->label('Total Deteksi')
                    ->badge()
                    ->color('success'),
            ])
            ->defaultSort('deteksi_hama_count', 'desc');
    }
}