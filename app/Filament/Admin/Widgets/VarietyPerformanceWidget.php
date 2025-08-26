<?php

namespace App\Filament\Widgets;

use App\Models\VarietasKedelai;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class VarietyPerformanceWidget extends BaseWidget
{
    protected static ?string $heading = 'Top 10 Varietas Kedelai Berdasarkan Potensi Hasil';
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                VarietasKedelai::whereNotNull('potensi_hasil')
                    ->orderBy('potensi_hasil', 'desc')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->circular()
                    ->size(40),
                Tables\Columns\TextColumn::make('nama_varietas')
                    ->label('Nama Varietas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun'),
                Tables\Columns\TextColumn::make('potensi_hasil')
                    ->label('Potensi Hasil')
                    ->numeric(2)
                    ->suffix(' ton/ha')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('kadar_protein')
                    ->label('Protein')
                    ->numeric(2)
                    ->suffix('%'),
                Tables\Columns\TextColumn::make('umur_masak')
                    ->label('Umur Masak'),
                Tables\Columns\TextColumn::make('organisme.nama_opt')
                    ->label('Ketahanan OPT')
                    ->limit(20)
                    ->placeholder('Tidak ada'),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Lihat')
                    ->url(fn ($record) => route('filament.admin.resources.varietas-kedelais.view', $record))
                    ->icon('heroicon-o-eye'),
            ]);
    }
}
