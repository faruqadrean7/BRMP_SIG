<?php

namespace App\Filament\Widgets;

use App\Models\DeteksiHama;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentDetectionWidget extends BaseWidget
{
    protected static ?string $heading = 'Deteksi Hama Terbaru';
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                DeteksiHama::with(['organisme'])
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\ImageColumn::make('gambar_path')
                    ->label('Gambar')
                    ->square()
                    ->size(40),
                Tables\Columns\TextColumn::make('hasil_deteksi')
                    ->label('Hasil')
                    ->limit(30),
                Tables\Columns\TextColumn::make('confidence_score')
                    ->label('Confidence')
                    ->formatStateUsing(fn ($state) => $state ? round($state * 100, 1) . '%' : '-'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'completed' => 'success',
                        'failed' => 'danger',
                        'needs_review' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('M j, H:i'),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Lihat')
                    ->url(fn ($record) => route('filament.admin.resources.deteksi-hamas.view', $record))
                    ->icon('heroicon-o-eye'),
            ]);
    }
}