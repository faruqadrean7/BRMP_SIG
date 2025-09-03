<?php

// 4. TabBulanResource.php
namespace App\Filament\Resources;

use App\Filament\Resources\TabBulanResource\Pages;
use App\Models\TabBulan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TabBulanResource extends Resource
{
    protected static ?string $model = TabBulan::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Geographic Data';
    protected static ?string $navigationLabel = 'Bulan';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_bulan')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('angka_bulan')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(12),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('angka_bulan')
                    ->sortable()
                    ->label('No'),
                Tables\Columns\TextColumn::make('nama_bulan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('kecamatan_count')
                    ->counts('kecamatan')
                    ->label('Terkait Kecamatan'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('angka_bulan')
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTabBulans::route('/'),
            'create' => Pages\CreateTabBulan::route('/create'),
            'edit' => Pages\EditTabBulan::route('/{record}/edit'),
        ];
    }
}