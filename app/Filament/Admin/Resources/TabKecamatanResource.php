<?php

namespace App\Filament\Admin\Resources;


use App\Filament\Admin\Resources\TabKecamatanResource\Pages;
use App\Models\TabKecamatan;
use App\Models\TabKabupaten;
use App\Models\TabBulan;
use App\Models\KomKedelai;
use App\Models\KomKacangTanah;
use App\Models\KomKacangHijau;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Forms\Get;

class TabKecamatanResource extends Resource
{
    protected static ?string $model = TabKecamatan::class;
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationLabel = 'Kecamatan';
    protected static ?string $modelLabel = 'Kecamatan';
    protected static ?string $pluralModelLabel = 'Kecamatan';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Lokasi')
                    ->schema([
                        Forms\Components\Select::make('tab_kabupaten_id')
                            ->label('Kabupaten')
                            ->relationship('kabupaten', 'nama_kabupaten')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live(),
                        Forms\Components\TextInput::make('nama_kecamatan')
                            ->label('Nama Kecamatan')
                            ->required()
                            ->maxLength(255),
                    ])->columns(2),
                
                Forms\Components\Section::make('Koordinat & Zoom')
                    ->schema([
                        Forms\Components\TextInput::make('latitude')
                            ->label('Latitude')
                            ->numeric()
                            ->step(0.00000001),
                        Forms\Components\TextInput::make('longitude')
                            ->label('Longitude')
                            ->numeric()
                            ->step(0.00000001),
                        Forms\Components\TextInput::make('zoom_level')
                            ->label('Zoom Level')
                            ->numeric()
                            ->default(14)
                            ->minValue(1)
                            ->maxValue(20),
                    ])->columns(3),

                Forms\Components\Section::make('Data Tanah & Kimia')
                    ->schema([
                        Forms\Components\TextInput::make('ip_lahan')
                            ->label('IP Lahan')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\TextInput::make('kdr_p')
                            ->label('Kadar P')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\TextInput::make('kdr_c')
                            ->label('Kadar C')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\TextInput::make('kdr_k')
                            ->label('Kadar K')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\TextInput::make('ktk')
                            ->label('KTK')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                    ])->columns(5),

                Forms\Components\Section::make('Data Iklim & Tanam')
                    ->schema([
                        Forms\Components\CheckboxList::make('bulan_hujan_id')
                            ->label('Bulan Hujan')
                            ->relationship('', 'nama_bulan')
                            ->options(TabBulan::pluck('nama_bulan', 'id'))
                            ->columns(3),
                        Forms\Components\CheckboxList::make('rek_waktu_tanam_id')
                            ->label('Rekomendasi Waktu Tanam')
                            ->relationship('', 'nama_bulan')
                            ->options(TabBulan::pluck('nama_bulan', 'id'))
                            ->columns(3),
                    ]),

                Forms\Components\Section::make('Komoditas')
                    ->schema([
                        Forms\Components\Select::make('kom_kedelai_id')
                            ->label('Komoditas Kedelai')
                            ->relationship('komoditasKedelai', 'id')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('kom_kacang_tanah_id')
                            ->label('Komoditas Kacang Tanah')
                            ->relationship('komoditasKacangTanah', 'id')
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('kom_kacang_hijau_id')
                            ->label('Komoditas Kacang Hijau')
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
                    ->label('Provinsi')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('kabupaten.nama_kabupaten')
                    ->label('Kabupaten')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_kecamatan')
                    ->label('Nama Kecamatan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ip_lahan')
                    ->label('IP Lahan')
                    ->numeric(2)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('kdr_p')
                    ->label('Kadar P')
                    ->numeric(2)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('kdr_c')
                    ->label('Kadar C')
                    ->numeric(2)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('kdr_k')
                    ->label('Kadar K')
                    ->numeric(2)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('ktk')
                    ->label('KTK')
                    ->numeric(2)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('has_kedelai')
                    ->label('Kedelai')
                    ->boolean()
                    ->state(fn ($record) => $record->kom_kedelai_id !== null),
                Tables\Columns\IconColumn::make('has_kacang_tanah')
                    ->label('Kacang Tanah')
                    ->boolean()
                    ->state(fn ($record) => $record->kom_kacang_tanah_id !== null),
                Tables\Columns\IconColumn::make('has_kacang_hijau')
                    ->label('Kacang Hijau')
                    ->boolean()
                    ->state(fn ($record) => $record->kom_kacang_hijau_id !== null),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kabupaten')
                    ->label('Kabupaten')
                    ->relationship('kabupaten', 'nama_kabupaten')
                    ->searchable()
                    ->preload(),
                Tables\Filters\Filter::make('has_komoditas')
                    ->label('Memiliki Komoditas')
                    ->query(fn ($query) => $query->where(function ($q) {
                        $q->whereNotNull('kom_kedelai_id')
                          ->orWhereNotNull('kom_kacang_tanah_id')
                          ->orWhereNotNull('kom_kacang_hijau_id');
                    })),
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
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Lokasi')
                    ->schema([
                        TextEntry::make('kabupaten.provinsi.nama_provinsi')->label('Provinsi'),
                        TextEntry::make('kabupaten.nama_kabupaten')->label('Kabupaten'),
                        TextEntry::make('nama_kecamatan')->label('Nama Kecamatan'),
                    ])->columns(3),
                
                Section::make('Data Tanah & Kimia')
                    ->schema([
                        TextEntry::make('ip_lahan')->label('IP Lahan'),
                        TextEntry::make('kdr_p')->label('Kadar P'),
                        TextEntry::make('kdr_c')->label('Kadar C'),
                        TextEntry::make('kdr_k')->label('Kadar K'),
                        TextEntry::make('ktk')->label('KTK'),
                    ])->columns(5),

                Section::make('Koordinat')
                    ->schema([
                        TextEntry::make('latitude')->label('Latitude'),
                        TextEntry::make('longitude')->label('Longitude'),
                        TextEntry::make('zoom_level')->label('Zoom Level'),
                    ])->columns(3),

                Section::make('Data Iklim')
                    ->schema([
                        TextEntry::make('bulan_hujan_id')
                            ->label('Bulan Hujan')
                            ->formatStateUsing(function ($state) {
                                if (is_array($state)) {
                                    $bulan = TabBulan::whereIn('id', $state)->pluck('nama_bulan')->toArray();
                                    return implode(', ', $bulan);
                                }
                                return '-';
                            }),
                        TextEntry::make('rek_waktu_tanam_id')
                            ->label('Rekomendasi Waktu Tanam')
                            ->formatStateUsing(function ($state) {
                                if (is_array($state)) {
                                    $bulan = TabBulan::whereIn('id', $state)->pluck('nama_bulan')->toArray();
                                    return implode(', ', $bulan);
                                }
                                return '-';
                            }),
                    ])->columns(2),

                Section::make('Komoditas')
                    ->schema([
                        TextEntry::make('komoditasKedelai.id')
                            ->label('Komoditas Kedelai')
                            ->placeholder('Tidak ada'),
                        TextEntry::make('komoditasKacangTanah.id')
                            ->label('Komoditas Kacang Tanah')
                            ->placeholder('Tidak ada'),
                        TextEntry::make('komoditasKacangHijau.id')
                            ->label('Komoditas Kacang Hijau')
                            ->placeholder('Tidak ada'),
                    ])->columns(3),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTabKecamatan::route('/'),
            'create' => Pages\CreateTabKecamatan::route('/create'),
            'edit' => Pages\EditTabKecamatan::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                \Illuminate\Database\Eloquent\SoftDeletingScope::class,
            ]);
    }
}