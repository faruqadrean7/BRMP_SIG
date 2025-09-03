<?php

// 3. TabKecamatanResource.php
namespace App\Filament\Resources;

use App\Filament\Resources\TabKecamatanResource\Pages;
use App\Models\TabKecamatan;
use App\Models\TabKabupaten;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TabKecamatanResource extends Resource
{
    protected static ?string $model = TabKecamatan::class;
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationGroup = 'Geographic Data';
    protected static ?string $navigationLabel = 'Kecamatan';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('tab_kabupaten_id')
                    ->relationship('kabupaten', 'nama_kabupaten')
                    ->required()
                    ->searchable()
                    ->preload(),
                
                Forms\Components\TextInput::make('nama_kecamatan')
                    ->required()
                    ->maxLength(255),
                
                Forms\Components\Section::make('Koordinat')
                    ->schema([
                        Forms\Components\TextInput::make('latitude')
                            ->numeric()
                            ->step(0.00000001),
                        Forms\Components\TextInput::make('longitude')
                            ->numeric()
                            ->step(0.00000001),
                    ])->columns(2),
                
                Forms\Components\Section::make('Data Lahan')
                    ->schema([
                        Forms\Components\TextInput::make('ip_lahan')
                            ->numeric()
                            ->step(0.01)
                            ->label('IP Lahan'),
                        Forms\Components\TextInput::make('kdr_p')
                            ->numeric()
                            ->step(0.01)
                            ->label('Kadar P'),
                        Forms\Components\TextInput::make('kdr_c')
                            ->numeric()
                            ->step(0.01)
                            ->label('Kadar C'),
                        Forms\Components\TextInput::make('kdr_k')
                            ->numeric()
                            ->step(0.01)
                            ->label('Kadar K'),
                        Forms\Components\TextInput::make('ktk')
                            ->numeric()
                            ->step(0.01)
                            ->label('KTK'),
                    ])->columns(3),
                
                Forms\Components\Section::make('Komoditas')
                    ->schema([
                        Forms\Components\Select::make('kom_kedelai_id')
                            ->relationship('komoditasKedelai', 'id')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('kom_kacang_tanah_id')
                            ->relationship('komoditasKacangTanah', 'id')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('kom_kacang_hijau_id')
                            ->relationship('komoditasKacangHijau', 'id')
                            ->searchable()
                            ->preload(),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kabupaten.provinsi.nama_provinsi')
                    ->sortable()
                    ->searchable()
                    ->label('Provinsi'),
                Tables\Columns\TextColumn::make('kabupaten.nama_kabupaten')
                    ->sortable()
                    ->searchable()
                    ->label('Kabupaten'),
                Tables\Columns\TextColumn::make('nama_kecamatan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ip_lahan')
                    ->numeric(2)
                    ->sortable()
                    ->label('IP Lahan'),
                Tables\Columns\TextColumn::make('kdr_p')
                    ->numeric(2)
                    ->sortable()
                    ->label('Kadar P'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kabupaten')
                    ->relationship('kabupaten', 'nama_kabupaten')
                    ->searchable()
                    ->preload(),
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
            'index' => Pages\ListTabKecamatans::route('/'),
            'create' => Pages\CreateTabKecamatan::route('/create'),
            'edit' => Pages\EditTabKecamatan::route('/{record}/edit'),
        ];
    }
}
