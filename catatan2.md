3. Filament Resource (app/Filament/Admin/Resources)

UserResource.php 


TabProvinsiResource.php
<?php

namespace App\Filament\Admin\Resources;


use App\Filament\Admin\Resources\TabProvinsiResource\Pages;
use App\Models\TabProvinsi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class TabProvinsiResource extends Resource
{
    protected static ?string $model = TabProvinsi::class;
    protected static ?string $navigationIcon = 'heroicon-o-map';
    protected static ?string $navigationLabel = 'Provinsi';
    protected static ?string $modelLabel = 'Provinsi';
    protected static ?string $pluralModelLabel = 'Provinsi';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Provinsi')
                    ->schema([
                        Forms\Components\TextInput::make('nama_provinsi')
                            ->label('Nama Provinsi')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kode_provinsi')
                            ->label('Kode Provinsi')
                            ->maxLength(10),
                        Forms\Components\TextInput::make('ibu_kota')
                            ->label('Ibu Kota')
                            ->maxLength(255),
                    ])->columns(3),
                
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
                            ->default(10)
                            ->minValue(1)
                            ->maxValue(20),
                    ])->columns(3),

                Forms\Components\Section::make('Deskripsi')
                    ->schema([
                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_provinsi')
                    ->label('Nama Provinsi')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('kode_provinsi')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ibu_kota')
                    ->label('Ibu Kota')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kabupaten_count')
                    ->label('Jumlah Kabupaten')
                    ->counts('kabupaten')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('latitude')
                    ->label('Lat')
                    ->numeric(8)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('longitude')
                    ->label('Lng')
                    ->numeric(8)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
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
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Provinsi')
                    ->schema([
                        TextEntry::make('nama_provinsi')->label('Nama Provinsi'),
                        TextEntry::make('kode_provinsi')->label('Kode Provinsi'),
                        TextEntry::make('ibu_kota')->label('Ibu Kota'),
                    ])->columns(3),
                
                Section::make('Koordinat')
                    ->schema([
                        TextEntry::make('latitude')->label('Latitude'),
                        TextEntry::make('longitude')->label('Longitude'),
                        TextEntry::make('zoom_level')->label('Zoom Level'),
                    ])->columns(3),

                Section::make('Deskripsi')
                    ->schema([
                        TextEntry::make('deskripsi')
                            ->label('Deskripsi')
                            ->columnSpanFull(),
                    ]),

                Section::make('Statistik')
                    ->schema([
                        TextEntry::make('kabupaten_count')
                            ->label('Jumlah Kabupaten')
                            ->state(fn ($record) => $record->kabupaten()->count()),
                        TextEntry::make('kecamatan_count')
                            ->label('Jumlah Kecamatan')
                            ->state(fn ($record) => $record->kecamatan()->count()),
                    ])->columns(2),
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
            'index' => Pages\ListTabProvinsi::route('/'),
            'create' => Pages\CreateTabProvinsi::route('/create'),
            'edit' => Pages\EditTabProvinsi::route('/{record}/edit'),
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

TabKabupatenResource.php
<?php

namespace App\Filament\Admin\Resources;


use App\Filament\Admin\Resources\TabKabupatenResource\Pages;
use App\Models\TabKabupaten;
use App\Models\TabProvinsi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class TabKabupatenResource extends Resource
{
    protected static ?string $model = TabKabupaten::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = 'Kabupaten';
    protected static ?string $modelLabel = 'Kabupaten';
    protected static ?string $pluralModelLabel = 'Kabupaten';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kabupaten')
                    ->schema([
                        Forms\Components\Select::make('tab_provinsi_id')
                            ->label('Provinsi')
                            ->relationship('provinsi', 'nama_provinsi')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('nama_kabupaten')
                            ->label('Nama Kabupaten')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kode_kabupaten')
                            ->label('Kode Kabupaten')
                            ->maxLength(10),
                    ])->columns(3),
                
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
                            ->default(12)
                            ->minValue(1)
                            ->maxValue(20),
                    ])->columns(3),

                Forms\Components\Section::make('Deskripsi')
                    ->schema([
                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('provinsi.nama_provinsi')
                    ->label('Provinsi')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_kabupaten')
                    ->label('Nama Kabupaten')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('kode_kabupaten')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('kecamatan_count')
                    ->label('Jumlah Kecamatan')
                    ->counts('kecamatan')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('latitude')
                    ->label('Lat')
                    ->numeric(8)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('longitude')
                    ->label('Lng')
                    ->numeric(8)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tab_provinsi_id')
                    ->label('Provinsi')
                    ->relationship('provinsi', 'nama_provinsi')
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
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Kabupaten')
                    ->schema([
                        TextEntry::make('provinsi.nama_provinsi')->label('Provinsi'),
                        TextEntry::make('nama_kabupaten')->label('Nama Kabupaten'),
                        TextEntry::make('kode_kabupaten')->label('Kode Kabupaten'),
                    ])->columns(3),
                
                Section::make('Koordinat')
                    ->schema([
                        TextEntry::make('latitude')->label('Latitude'),
                        TextEntry::make('longitude')->label('Longitude'),
                        TextEntry::make('zoom_level')->label('Zoom Level'),
                    ])->columns(3),

                Section::make('Deskripsi')
                    ->schema([
                        TextEntry::make('deskripsi')
                            ->label('Deskripsi')
                            ->columnSpanFull(),
                    ]),

                Section::make('Statistik')
                    ->schema([
                        TextEntry::make('kecamatan_count')
                            ->label('Jumlah Kecamatan')
                            ->state(fn ($record) => $record->kecamatan()->count()),
                    ])->columns(1),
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
            'index' => Pages\ListTabKabupaten::route('/'),
            'create' => Pages\CreateTabKabupaten::route('/create'),
            'edit' => Pages\EditTabKabupaten::route('/{record}/edit'),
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

TabKecamatanResource.php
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

TabBulanResource.php
tambahkan agar sesuai

KomKacangTanahResource.php
<?php

namespace App\Filament\Admin\Resources;


use App\Filament\Admin\Resources\KomKacangTanahResource\Pages;
use App\Models\KomKacangTanah;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class KomKacangTanahResource extends Resource
{
    protected static ?string $model = KomKacangTanah::class;
    protected static ?string $navigationIcon = 'heroicon-o-squares-plus';
    protected static ?string $navigationLabel = 'Komoditas Kacang Tanah';
    protected static ?string $modelLabel = 'Komoditas Kacang Tanah';
    protected static ?string $pluralModelLabel = 'Komoditas Kacang Tanah';
    protected static ?string $navigationGroup = 'Data Pertanian';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Komoditas')
                    ->schema([
                        Forms\Components\TextInput::make('provitas')
                            ->label('Produktivitas')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99)
                            ->suffix('ton/ha'),
                        Forms\Components\TextInput::make('nilai_potensi')
                            ->label('Nilai Potensi')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\Select::make('pot_peningkatan_judgement')
                            ->label('Potensi Peningkatan')
                            ->options([
                                1 => 'Rendah',
                                2 => 'Sedang',
                                3 => 'Tinggi',
                                4 => 'Sangat Tinggi',
                            ]),
                    ])->columns(3),

                Forms\Components\Section::make('Varietas Terkait')
                    ->schema([
                        Forms\Components\Select::make('varietas')
                            ->label('Varietas Kacang Tanah')
                            ->relationship('varietas', 'nama_varietas')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ]),

                Forms\Components\Section::make('OPT Terkait')
                    ->schema([
                        Forms\Components\Select::make('organisme')
                            ->label('Organisme Pengganggu Tanaman')
                            ->relationship('organisme', 'nama_opt')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('provitas')
                    ->label('Produktivitas')
                    ->numeric(2)
                    ->suffix(' ton/ha')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nilai_potensi')
                    ->label('Nilai Potensi')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('pot_peningkatan_judgement')
                    ->label('Potensi Peningkatan')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        1 => 'Rendah',
                        2 => 'Sedang',
                        3 => 'Tinggi',
                        4 => 'Sangat Tinggi',
                        default => '-'
                    })
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        1 => 'danger',
                        2 => 'warning',
                        3 => 'success',
                        4 => 'info',
                        default => 'gray'
                    }),
                Tables\Columns\TextColumn::make('varietas_count')
                    ->label('Jumlah Varietas')
                    ->counts('varietas')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('organisme_count')
                    ->label('Jumlah OPT')
                    ->counts('organisme')
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('kecamatan_count')
                    ->label('Digunakan di Kecamatan')
                    ->counts('kecamatan')
                    ->badge()
                    ->color('info'),
            ])
            ->filters([
                Tables\Filters\Filter::make('high_productivity')
                    ->label('Produktivitas Tinggi (>1.5 ton/ha)')
                    ->query(fn ($query) => $query->where('provitas', '>', 1.5)),
                Tables\Filters\SelectFilter::make('pot_peningkatan_judgement')
                    ->label('Potensi Peningkatan')
                    ->options([
                        1 => 'Rendah',
                        2 => 'Sedang',
                        3 => 'Tinggi',
                        4 => 'Sangat Tinggi',
                    ]),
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
                Section::make('Data Komoditas')
                    ->schema([
                        TextEntry::make('provitas')
                            ->label('Produktivitas')
                            ->suffix(' ton/ha'),
                        TextEntry::make('nilai_potensi')
                            ->label('Nilai Potensi'),
                        TextEntry::make('pot_peningkatan_judgement')
                            ->label('Potensi Peningkatan')
                            ->formatStateUsing(fn ($state) => match ($state) {
                                1 => 'Rendah',
                                2 => 'Sedang',
                                3 => 'Tinggi',
                                4 => 'Sangat Tinggi',
                                default => '-'
                            })
                            ->badge(),
                    ])->columns(3),

                Section::make('Varietas Terkait')
                    ->schema([
                        TextEntry::make('varietas.nama_varietas')
                            ->label('Varietas Kacang Tanah')
                            ->listWithLineBreaks()
                            ->limitList(10)
                            ->expandableLimitedList(),
                    ]),

                Section::make('OPT Terkait')
                    ->schema([
                        TextEntry::make('organisme.nama_opt')
                            ->label('Organisme Pengganggu Tanaman')
                            ->listWithLineBreaks()
                            ->limitList(10)
                            ->expandableLimitedList(),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKomKacangTanah::route('/'),
            'create' => Pages\CreateKomKacangTanah::route('/create'),
            'edit' => Pages\EditKomKacangTanah::route('/{record}/edit'),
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

KomKedelaiResource.php
<?php

// KomKedelai Resource
namespace App\Filament\Admin\Resources;



use App\Filament\Admin\Resources\KomKedelaiResource\Pages;
use App\Models\KomKedelai;
use App\Models\OrgPenTan;
use App\Models\VarietasKedelai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class KomKedelaiResource extends Resource
{
    protected static ?string $model = KomKedelai::class;
    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?string $navigationLabel = 'Komoditas Kedelai';
    protected static ?string $modelLabel = 'Komoditas Kedelai';
    protected static ?string $pluralModelLabel = 'Komoditas Kedelai';
    protected static ?string $navigationGroup = 'Data Pertanian';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Komoditas')
                    ->schema([
                        Forms\Components\TextInput::make('provitas')
                            ->label('Produktivitas')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99)
                            ->suffix('ton/ha'),
                        Forms\Components\TextInput::make('nilai_potensi')
                            ->label('Nilai Potensi')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\Select::make('pot_peningkatan_judgement')
                            ->label('Potensi Peningkatan')
                            ->options([
                                1 => 'Rendah',
                                2 => 'Sedang',
                                3 => 'Tinggi',
                                4 => 'Sangat Tinggi',
                            ]),
                    ])->columns(3),

                Forms\Components\Section::make('Varietas Terkait')
                    ->schema([
                        Forms\Components\Select::make('varietas')
                            ->label('Varietas Kedelai')
                            ->relationship('varietas', 'nama_varietas')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ]),

                Forms\Components\Section::make('OPT Terkait')
                    ->schema([
                        Forms\Components\Select::make('organisme')
                            ->label('Organisme Pengganggu Tanaman')
                            ->relationship('organisme', 'nama_opt')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('provitas')
                    ->label('Produktivitas')
                    ->numeric(2)
                    ->suffix(' ton/ha')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nilai_potensi')
                    ->label('Nilai Potensi')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('pot_peningkatan_judgement')
                    ->label('Potensi Peningkatan')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        1 => 'Rendah',
                        2 => 'Sedang',
                        3 => 'Tinggi',
                        4 => 'Sangat Tinggi',
                        default => '-'
                    })
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        1 => 'danger',
                        2 => 'warning',
                        3 => 'success',
                        4 => 'info',
                        default => 'gray'
                    }),
                Tables\Columns\TextColumn::make('varietas_count')
                    ->label('Jumlah Varietas')
                    ->counts('varietas')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('organisme_count')
                    ->label('Jumlah OPT')
                    ->counts('organisme')
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('kecamatan_count')
                    ->label('Digunakan di Kecamatan')
                    ->counts('kecamatan')
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('high_productivity')
                    ->label('Produktivitas Tinggi (>2 ton/ha)')
                    ->query(fn ($query) => $query->where('provitas', '>', 2)),
                Tables\Filters\SelectFilter::make('pot_peningkatan_judgement')
                    ->label('Potensi Peningkatan')
                    ->options([
                        1 => 'Rendah',
                        2 => 'Sedang',
                        3 => 'Tinggi',
                        4 => 'Sangat Tinggi',
                    ]),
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
                Section::make('Data Komoditas')
                    ->schema([
                        TextEntry::make('provitas')
                            ->label('Produktivitas')
                            ->suffix(' ton/ha'),
                        TextEntry::make('nilai_potensi')
                            ->label('Nilai Potensi'),
                        TextEntry::make('pot_peningkatan_judgement')
                            ->label('Potensi Peningkatan')
                            ->formatStateUsing(fn ($state) => match ($state) {
                                1 => 'Rendah',
                                2 => 'Sedang',
                                3 => 'Tinggi',
                                4 => 'Sangat Tinggi',
                                default => '-'
                            })
                            ->badge(),
                    ])->columns(3),

                Section::make('Varietas Terkait')
                    ->schema([
                        TextEntry::make('varietas.nama_varietas')
                            ->label('Varietas Kedelai')
                            ->listWithLineBreaks()
                            ->limitList(10)
                            ->expandableLimitedList(),
                    ]),

                Section::make('OPT Terkait')
                    ->schema([
                        TextEntry::make('organisme.nama_opt')
                            ->label('Organisme Pengganggu Tanaman')
                            ->listWithLineBreaks()
                            ->limitList(10)
                            ->expandableLimitedList(),
                    ]),

                Section::make('Statistik')
                    ->schema([
                        TextEntry::make('varietas_count')
                            ->label('Total Varietas')
                            ->state(fn ($record) => $record->varietas()->count()),
                        TextEntry::make('organisme_count')
                            ->label('Total OPT')
                            ->state(fn ($record) => $record->organisme()->count()),
                        TextEntry::make('kecamatan_count')
                            ->label('Digunakan di Kecamatan')
                            ->state(fn ($record) => $record->kecamatan()->count()),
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
            'index' => Pages\ListKomKedelai::route('/'),
            'create' => Pages\CreateKomKedelai::route('/create'),
            'edit' => Pages\EditKomKedelai::route('/{record}/edit'),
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


KomKacangHijauResource.php
<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KomKacangHijauResource\Pages;

use App\Models\KomKacangHijau;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class KomKacangHijauResource extends Resource
{
    protected static ?string $model = KomKacangHijau::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-group';
    protected static ?string $navigationLabel = 'Komoditas Kacang Hijau';
    protected static ?string $modelLabel = 'Komoditas Kacang Hijau';
    protected static ?string $pluralModelLabel = 'Komoditas Kacang Hijau';
    protected static ?string $navigationGroup = 'Data Pertanian';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Komoditas')
                    ->schema([
                        Forms\Components\TextInput::make('provitas')
                            ->label('Produktivitas')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99)
                            ->suffix('ton/ha'),
                        Forms\Components\TextInput::make('nilai_potensi')
                            ->label('Nilai Potensi')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\Select::make('pot_peningkatan_judgement')
                            ->label('Potensi Peningkatan')
                            ->options([
                                1 => 'Rendah',
                                2 => 'Sedang',
                                3 => 'Tinggi',
                                4 => 'Sangat Tinggi',
                            ]),
                    ])->columns(3),

                Forms\Components\Section::make('Varietas Terkait')
                    ->schema([
                        Forms\Components\Select::make('varietas')
                            ->label('Varietas Kacang Hijau')
                            ->relationship('varietas', 'nama_varietas')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ]),

                Forms\Components\Section::make('OPT Terkait')
                    ->schema([
                        Forms\Components\Select::make('organisme')
                            ->label('Organisme Pengganggu Tanaman')
                            ->relationship('organisme', 'nama_opt')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('provitas')
                    ->label('Produktivitas')
                    ->numeric(2)
                    ->suffix(' ton/ha')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nilai_potensi')
                    ->label('Nilai Potensi')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('pot_peningkatan_judgement')
                    ->label('Potensi Peningkatan')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        1 => 'Rendah',
                        2 => 'Sedang',
                        3 => 'Tinggi',
                        4 => 'Sangat Tinggi',
                        default => '-'
                    })
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        1 => 'danger',
                        2 => 'warning',
                        3 => 'success',
                        4 => 'info',
                        default => 'gray'
                    }),
                Tables\Columns\TextColumn::make('varietas_count')
                    ->label('Jumlah Varietas')
                    ->counts('varietas')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('organisme_count')
                    ->label('Jumlah OPT')
                    ->counts('organisme')
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('kecamatan_count')
                    ->label('Digunakan di Kecamatan')
                    ->counts('kecamatan')
                    ->badge()
                    ->color('info'),
            ])
            ->filters([
                Tables\Filters\Filter::make('high_productivity')
                    ->label('Produktivitas Tinggi (>1 ton/ha)')
                    ->query(fn ($query) => $query->where('provitas', '>', 1)),
                Tables\Filters\SelectFilter::make('pot_peningkatan_judgement')
                    ->label('Potensi Peningkatan')
                    ->options([
                        1 => 'Rendah',
                        2 => 'Sedang',
                        3 => 'Tinggi',
                        4 => 'Sangat Tinggi',
                    ]),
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
                Section::make('Data Komoditas')
                    ->schema([
                        TextEntry::make('provitas')
                            ->label('Produktivitas')
                            ->suffix(' ton/ha'),
                        TextEntry::make('nilai_potensi')
                            ->label('Nilai Potensi'),
                        TextEntry::make('pot_peningkatan_judgement')
                            ->label('Potensi Peningkatan')
                            ->formatStateUsing(fn ($state) => match ($state) {
                                1 => 'Rendah',
                                2 => 'Sedang',
                                3 => 'Tinggi',
                                4 => 'Sangat Tinggi',
                                default => '-'
                            })
                            ->badge(),
                    ])->columns(3),

                Section::make('Varietas Terkait')
                    ->schema([
                        TextEntry::make('varietas.nama_varietas')
                            ->label('Varietas Kacang Hijau')
                            ->listWithLineBreaks()
                            ->limitList(10)
                            ->expandableLimitedList(),
                    ]),

                Section::make('OPT Terkait')
                    ->schema([
                        TextEntry::make('organisme.nama_opt')
                            ->label('Organisme Pengganggu Tanaman')
                            ->listWithLineBreaks()
                            ->limitList(10)
                            ->expandableLimitedList(),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKomKacangHijau::route('/'),
            'create' => Pages\CreateKomKacangHijau::route('/create'),
            'edit' => Pages\EditKomKacangHijau::route('/{record}/edit'),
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

OrgPenTanResource.php(sesuaikan dengan yang kita coba)
<?php

namespace App\Filament\Admin\Resources;


use App\Filament\Admin\Resources\OrgPenTanResource\Pages;
use App\Models\OrgPenTan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\ImageEntry;

class OrgPenTanResource extends Resource
{
    protected static ?string $model = OrgPenTan::class;
    protected static ?string $navigationIcon = 'heroicon-o-bug-ant';
    protected static ?string $navigationLabel = 'OPT (Hama & Penyakit)';
    protected static ?string $modelLabel = 'OPT';
    protected static ?string $pluralModelLabel = 'OPT';
    protected static ?string $navigationGroup = 'Data Pertanian';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar')
                    ->schema([
                        Forms\Components\TextInput::make('nama_opt')
                            ->label('Nama OPT')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('jenis')
                            ->label('Jenis')
                            ->options([
                                'Hama' => 'Hama',
                                'Penyakit' => 'Penyakit',
                                'Gulma' => 'Gulma',
                                'Vertebrata' => 'Vertebrata',
                            ])
                            ->required(),
                        Forms\Components\CheckboxList::make('menyerang_tanaman')
                            ->label('Menyerang Tanaman')
                            ->options([
                                'kedelai' => 'Kedelai',
                                'kacang_tanah' => 'Kacang Tanah',
                                'kacang_hijau' => 'Kacang Hijau',
                            ])
                            ->columns(3),
                    ])->columns(2),

                Forms\Components\Section::make('Gambar')
                    ->schema([
                        Forms\Components\FileUpload::make('gambar')
                            ->label('Gambar OPT')
                            ->image()
                            ->directory('opt-images')
                            ->maxSize(2048)
                            ->imageEditor(),
                    ]),

                Forms\Components\Section::make('Gejala & Kultur')
                    ->schema([
                        Forms\Components\Textarea::make('gejala')
                            ->label('Gejala')
                            ->rows(4),
                        Forms\Components\Textarea::make('kultur')
                            ->label('Pengendalian Kultur')
                            ->rows(4),
                    ])->columns(2),

                Forms\Components\Section::make('Pengendalian')
                    ->schema([
                        Forms\Components\Textarea::make('kimiawi')
                            ->label('Pengendalian Kimiawi')
                            ->rows(4),
                        Forms\Components\Textarea::make('hayati')
                            ->label('Pengendalian Hayati')
                            ->rows(4),
                        Forms\Components\Textarea::make('fisik_mekanis')
                            ->label('Pengendalian Fisik Mekanis')
                            ->rows(4),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->circular()
                    ->size(50),
                Tables\Columns\TextColumn::make('nama_opt')
                    ->label('Nama OPT')
                    ->searchable()
                    ->sortable(),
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
                Tables\Columns\TextColumn::make('menyerang_tanaman')
                    ->label('Target Tanaman')
                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state)
                    ->wrap(),
                Tables\Columns\TextColumn::make('varietasKedelai_count')
                    ->label('Varietas Kedelai')
                    ->counts('varietasKedelai')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('varietasKacangTanah_count')
                    ->label('Varietas K.Tanah')
                    ->counts('varietasKacangTanah')
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('varietasKacangHijau_count')
                    ->label('Varietas K.Hijau')
                    ->counts('varietasKacangHijau')
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('deteksiHama_count')
                    ->label('Deteksi')
                    ->counts('deteksiHama')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis')
                    ->label('Jenis OPT')
                    ->options([
                        'Hama' => 'Hama',
                        'Penyakit' => 'Penyakit',
                        'Gulma' => 'Gulma',
                        'Vertebrata' => 'Vertebrata',
                    ]),
                Tables\Filters\Filter::make('menyerang_kedelai')
                    ->label('Menyerang Kedelai')
                    ->query(fn ($query) => $query->whereJsonContains('menyerang_tanaman', 'kedelai')),
                Tables\Filters\Filter::make('menyerang_kacang_tanah')
                    ->label('Menyerang Kacang Tanah')
                    ->query(fn ($query) => $query->whereJsonContains('menyerang_tanaman', 'kacang_tanah')),
                Tables\Filters\Filter::make('menyerang_kacang_hijau')
                    ->label('Menyerang Kacang Hijau')
                    ->query(fn ($query) => $query->whereJsonContains('menyerang_tanaman', 'kacang_hijau')),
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
                Section::make('Informasi Dasar')
                    ->schema([
                        ImageEntry::make('gambar')
                            ->label('Gambar')
                            ->size(200),
                        TextEntry::make('nama_opt')->label('Nama OPT'),
                        TextEntry::make('jenis')
                            ->label('Jenis')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Hama' => 'danger',
                                'Penyakit' => 'warning',
                                'Gulma' => 'success',
                                'Vertebrata' => 'info',
                                default => 'gray',
                            }),
                        TextEntry::make('menyerang_tanaman')
                            ->label('Menyerang Tanaman')
                            ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state),
                    ])->columns(2),

                Section::make('Gejala & Kultur')
                    ->schema([
                        TextEntry::make('gejala')
                            ->label('Gejala')
                            ->columnSpanFull(),
                        TextEntry::make('kultur')
                            ->label('Pengendalian Kultur')
                            ->columnSpanFull(),
                    ]),

                Section::make('Pengendalian')
                    ->schema([
                        TextEntry::make('kimiawi')
                            ->label('Pengendalian Kimiawi')
                            ->columnSpanFull(),
                        TextEntry::make('hayati')
                            ->label('Pengendalian Hayati')
                            ->columnSpanFull(),
                        TextEntry::make('fisik_mekanis')
                            ->label('Pengendalian Fisik Mekanis')
                            ->columnSpanFull(),
                    ]),

                Section::make('Statistik')
                    ->schema([
                        TextEntry::make('varietasKedelai_count')
                            ->label('Varietas Kedelai Terkait')
                            ->state(fn ($record) => $record->varietasKedelai()->count()),
                        TextEntry::make('varietasKacangTanah_count')
                            ->label('Varietas Kacang Tanah Terkait')
                            ->state(fn ($record) => $record->varietasKacangTanah()->count()),
                        TextEntry::make('varietasKacangHijau_count')
                            ->label('Varietas Kacang Hijau Terkait')
                            ->state(fn ($record) => $record->varietasKacangHijau()->count()),
                        TextEntry::make('deteksiHama_count')
                            ->label('Total Deteksi')
                            ->state(fn ($record) => $record->deteksiHama()->count()),
                    ])->columns(4),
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
            'index' => Pages\ListOrgPenTan::route('/'),
            'create' => Pages\CreateOrgPenTan::route('/create'),
            'edit' => Pages\EditOrgPenTan::route('/{record}/edit'),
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


VarietasKedelaiResource.php
<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\VarietasKedelaiResource\Pages;
use App\Models\VarietasKedelai;
use App\Models\OrgPenTan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\ImageEntry;

class VarietasKedelaiResource extends Resource
{
    protected static ?string $model = VarietasKedelai::class;
    protected static ?string $navigationIcon = 'heroicon-o-beaker';
    protected static ?string $navigationLabel = 'Varietas Kedelai';
    protected static ?string $modelLabel = 'Varietas Kedelai';
    protected static ?string $pluralModelLabel = 'Varietas Kedelai';
    protected static ?string $navigationGroup = 'Data Pertanian';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar')
                    ->schema([
                        Forms\Components\TextInput::make('nama_varietas')
                            ->label('Nama Varietas')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('tahun')
                            ->label('Tahun')
                            ->numeric()
                            ->minValue(1900)
                            ->maxValue(date('Y')),
                        Forms\Components\TextInput::make('sk')
                            ->label('SK')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('galur')
                            ->label('Galur')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('asal')
                            ->label('Asal')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Gambar')
                    ->schema([
                        Forms\Components\FileUpload::make('gambar')
                            ->label('Gambar Varietas')
                            ->image()
                            ->directory('varietas-kedelai')
                            ->maxSize(2048)
                            ->imageEditor(),
                    ]),

                Forms\Components\Section::make('Hasil & Produktivitas')
                    ->schema([
                        Forms\Components\TextInput::make('potensi_hasil')
                            ->label('Potensi Hasil (ton/ha)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\TextInput::make('rata_hasil')
                            ->label('Rata-rata Hasil (ton/ha)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                    ])->columns(2),

                Forms\Components\Section::make('Karakteristik Tanaman')
                    ->schema([
                        Forms\Components\TextInput::make('umur_berbunga')
                            ->label('Umur Berbunga')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('umur_masak')
                            ->label('Umur Masak')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('tinggi_tanaman')
                            ->label('Tinggi Tanaman')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('warna_biji')
                            ->label('Warna Biji')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('bobot')
                            ->label('Bobot 1000 Biji')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Kandungan Nutrisi')
                    ->schema([
                        Forms\Components\TextInput::make('kadar_lemak')
                            ->label('Kadar Lemak (%)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\TextInput::make('kadar_protein')
                            ->label('Kadar Protein (%)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                    ])->columns(2),

                Forms\Components\Section::make('Penemu & Ketahanan')
                    ->schema([
                        Forms\Components\TextInput::make('inventor')
                            ->label('Penemu/Inventor')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('pengenal')
                            ->label('Pengenal')
                            ->maxLength(255),
                        Forms\Components\Select::make('org_pen_tan_id')
                            ->label('Ketahanan terhadap OPT')
                            ->relationship('organisme', 'nama_opt')
                            ->searchable()
                            ->preload(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->circular()
                    ->size(50),
                Tables\Columns\TextColumn::make('nama_varietas')
                    ->label('Nama Varietas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable(),
                Tables\Columns\TextColumn::make('potensi_hasil')
                    ->label('Potensi Hasil')
                    ->numeric(2)
                    ->suffix(' ton/ha')
                    ->sortable(),
                Tables\Columns\TextColumn::make('rata_hasil')
                    ->label('Rata Hasil')
                    ->numeric(2)
                    ->suffix(' ton/ha')
                    ->sortable(),
                Tables\Columns\TextColumn::make('kadar_protein')
                    ->label('Protein')
                    ->numeric(2)
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('kadar_lemak')
                    ->label('Lemak')
                    ->numeric(2)
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('organisme.nama_opt')
                    ->label('Ketahanan OPT')
                    ->placeholder('Tidak ada'),
                Tables\Columns\TextColumn::make('umur_masak')
                    ->label('Umur Masak')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('org_pen_tan_id')
                    ->label('Ketahanan OPT')
                    ->relationship('organisme', 'nama_opt')
                    ->searchable()
                    ->preload(),
                Tables\Filters\Filter::make('high_protein')
                    ->label('Protein Tinggi (>35%)')
                    ->query(fn ($query) => $query->where('kadar_protein', '>', 35)),
                Tables\Filters\Filter::make('high_yield')
                    ->label('Potensi Hasil Tinggi (>2 ton/ha)')
                    ->query(fn ($query) => $query->where('potensi_hasil', '>', 2)),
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
                Section::make('Informasi Dasar')
                    ->schema([
                        ImageEntry::make('gambar')
                            ->label('Gambar')
                            ->size(200),
                        TextEntry::make('nama_varietas')->label('Nama Varietas'),
                        TextEntry::make('tahun')->label('Tahun'),
                        TextEntry::make('sk')->label('SK'),
                        TextEntry::make('galur')->label('Galur'),
                        TextEntry::make('asal')->label('Asal'),
                    ])->columns(2),

                Section::make('Hasil & Produktivitas')
                    ->schema([
                        TextEntry::make('potensi_hasil')
                            ->label('Potensi Hasil')
                            ->suffix(' ton/ha'),
                        TextEntry::make('rata_hasil')
                            ->label('Rata-rata Hasil')
                            ->suffix(' ton/ha'),
                    ])->columns(2),

                Section::make('Karakteristik Tanaman')
                    ->schema([
                        TextEntry::make('umur_berbunga')->label('Umur Berbunga'),
                        TextEntry::make('umur_masak')->label('Umur Masak'),
                        TextEntry::make('tinggi_tanaman')->label('Tinggi Tanaman'),
                        TextEntry::make('warna_biji')->label('Warna Biji'),
                        TextEntry::make('bobot')->label('Bobot 1000 Biji'),
                    ])->columns(3),

                Section::make('Kandungan Nutrisi')
                    ->schema([
                        TextEntry::make('kadar_lemak')
                            ->label('Kadar Lemak')
                            ->suffix('%'),
                        TextEntry::make('kadar_protein')
                            ->label('Kadar Protein')
                            ->suffix('%'),
                    ])->columns(2),

                Section::make('Penemu & Ketahanan')
                    ->schema([
                        TextEntry::make('inventor')->label('Penemu/Inventor'),
                        TextEntry::make('pengenal')->label('Pengenal'),
                        TextEntry::make('organisme.nama_opt')
                            ->label('Ketahanan terhadap OPT')
                            ->placeholder('Tidak ada ketahanan khusus'),
                    ])->columns(2),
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
            'index' => Pages\ListVarietasKedelai::route('/'),
            'create' => Pages\CreateVarietasKedelai::route('/create'),
            'edit' => Pages\EditVarietasKedelai::route('/{record}/edit'),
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

VarietasKacangTanahResource.php
<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\VarietasKacangTanahResource\Pages;
use App\Models\VarietasKacangTanah;
use App\Models\OrgPenTan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\ImageEntry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VarietasKacangTanahResource extends Resource
{
    protected static ?string $model = VarietasKacangTanah::class;
    protected static ?string $navigationIcon = 'heroicon-o-sun';
    protected static ?string $navigationLabel = 'Varietas Kacang Tanah';
    protected static ?string $modelLabel = 'Varietas Kacang Tanah';
    protected static ?string $pluralModelLabel = 'Varietas Kacang Tanah';
    protected static ?string $navigationGroup = 'Data Pertanian';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar')
                    ->schema([
                        Forms\Components\TextInput::make('nama_varietas')
                            ->label('Nama Varietas')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('tahun')
                            ->label('Tahun')
                            ->numeric()
                            ->minValue(1900)
                            ->maxValue(date('Y')),
                        Forms\Components\TextInput::make('sk')
                            ->label('SK')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('galur')
                            ->label('Galur')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('asal')
                            ->label('Asal')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Gambar')
                    ->schema([
                        Forms\Components\FileUpload::make('gambar')
                            ->label('Gambar Varietas')
                            ->image()
                            ->directory('varietas-kacang-tanah')
                            ->maxSize(2048)
                            ->imageEditor(),
                    ]),

                Forms\Components\Section::make('Hasil & Produktivitas')
                    ->schema([
                        Forms\Components\TextInput::make('potensi_hasil')
                            ->label('Potensi Hasil (ton/ha)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\TextInput::make('rata_hasil')
                            ->label('Rata-rata Hasil (ton/ha)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                    ])->columns(2),

                Forms\Components\Section::make('Karakteristik Tanaman')
                    ->schema([
                        Forms\Components\TextInput::make('umur_berbunga')
                            ->label('Umur Berbunga')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('umur_masak')
                            ->label('Umur Masak')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('tinggi_tanaman')
                            ->label('Tinggi Tanaman')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('warna_biji')
                            ->label('Warna Biji')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('bobot')
                            ->label('Bobot 1000 Biji')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Kandungan Nutrisi')
                    ->schema([
                        Forms\Components\TextInput::make('kadar_lemak')
                            ->label('Kadar Lemak (%)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\TextInput::make('kadar_protein')
                            ->label('Kadar Protein (%)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                    ])->columns(2),

                Forms\Components\Section::make('Penemu & Ketahanan')
                    ->schema([
                        Forms\Components\TextInput::make('inventor')
                            ->label('Penemu/Inventor')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('pengenal')
                            ->label('Pengenal')
                            ->maxLength(255),
                        Forms\Components\Select::make('org_pen_tan_id')
                            ->label('Ketahanan terhadap OPT')
                            ->relationship('organisme', 'nama_opt')
                            ->searchable()
                            ->preload(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->circular()
                    ->size(50),
                Tables\Columns\TextColumn::make('nama_varietas')
                    ->label('Nama Varietas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable(),
                Tables\Columns\TextColumn::make('potensi_hasil')
                    ->label('Potensi Hasil')
                    ->numeric(2)
                    ->suffix(' ton/ha')
                    ->sortable(),
                Tables\Columns\TextColumn::make('rata_hasil')
                    ->label('Rata Hasil')
                    ->numeric(2)
                    ->suffix(' ton/ha')
                    ->sortable(),
                Tables\Columns\TextColumn::make('kadar_protein')
                    ->label('Protein')
                    ->numeric(2)
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('kadar_lemak')
                    ->label('Lemak')
                    ->numeric(2)
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('organisme.nama_opt')
                    ->label('Ketahanan OPT')
                    ->placeholder('Tidak ada'),
                Tables\Columns\TextColumn::make('umur_masak')
                    ->label('Umur Masak')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('org_pen_tan_id')
                    ->label('Ketahanan OPT')
                    ->relationship('organisme', 'nama_opt')
                    ->searchable()
                    ->preload(),
                Tables\Filters\Filter::make('high_protein')
                    ->label('Protein Tinggi (>25%)')
                    ->query(fn ($query) => $query->where('kadar_protein', '>', 25)),
                Tables\Filters\Filter::make('high_yield')
                    ->label('Potensi Hasil Tinggi (>2.5 ton/ha)')
                    ->query(fn ($query) => $query->where('potensi_hasil', '>', 2.5)),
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
                Section::make('Informasi Dasar')
                    ->schema([
                        ImageEntry::make('gambar')
                            ->label('Gambar')
                            ->size(200),
                        TextEntry::make('nama_varietas')->label('Nama Varietas'),
                        TextEntry::make('tahun')->label('Tahun'),
                        TextEntry::make('sk')->label('SK'),
                        TextEntry::make('galur')->label('Galur'),
                        TextEntry::make('asal')->label('Asal'),
                    ])->columns(2),

                Section::make('Hasil & Produktivitas')
                    ->schema([
                        TextEntry::make('potensi_hasil')
                            ->label('Potensi Hasil')
                            ->suffix(' ton/ha'),
                        TextEntry::make('rata_hasil')
                            ->label('Rata-rata Hasil')
                            ->suffix(' ton/ha'),
                    ])->columns(2),

                Section::make('Karakteristik Tanaman')
                    ->schema([
                        TextEntry::make('umur_berbunga')->label('Umur Berbunga'),
                        TextEntry::make('umur_masak')->label('Umur Masak'),
                        TextEntry::make('tinggi_tanaman')->label('Tinggi Tanaman'),
                        TextEntry::make('warna_biji')->label('Warna Biji'),
                        TextEntry::make('bobot')->label('Bobot 1000 Biji'),
                    ])->columns(3),

                Section::make('Kandungan Nutrisi')
                    ->schema([
                        TextEntry::make('kadar_lemak')
                            ->label('Kadar Lemak')
                            ->suffix('%'),
                        TextEntry::make('kadar_protein')
                            ->label('Kadar Protein')
                            ->suffix('%'),
                    ])->columns(2),

                Section::make('Penemu & Ketahanan')
                    ->schema([
                        TextEntry::make('inventor')->label('Penemu/Inventor'),
                        TextEntry::make('pengenal')->label('Pengenal'),
                        TextEntry::make('organisme.nama_opt')
                            ->label('Ketahanan terhadap OPT')
                            ->placeholder('Tidak ada ketahanan khusus'),
                    ])->columns(2),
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
            'index' => Pages\ListVarietasKacangTanahs::route('/'),
            'create' => Pages\CreateVarietasKacangTanah::route('/create'),
            'edit' => Pages\EditVarietasKacangTanah::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}

VarietasKacangHijauResource.php

<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\VarietasKacangHijauResource\Pages;
use App\Models\VarietasKacangHijau;
use App\Models\OrgPenTan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\ImageEntry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VarietasKacangHijauResource extends Resource
{
    protected static ?string $model = VarietasKacangHijau::class;
protected static ?string $navigationIcon = 'heroicon-o-sun';
    protected static ?string $navigationLabel = 'Varietas Kacang Hijau';
    protected static ?string $modelLabel = 'Varietas Kacang Hijau';
    protected static ?string $pluralModelLabel = 'Varietas Kacang Hijau';
    protected static ?string $navigationGroup = 'Data Pertanian';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar')
                    ->schema([
                        Forms\Components\TextInput::make('nama_varietas')
                            ->label('Nama Varietas')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('tahun')
                            ->label('Tahun')
                            ->numeric()
                            ->minValue(1900)
                            ->maxValue(date('Y')),
                        Forms\Components\TextInput::make('sk')
                            ->label('SK')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('galur')
                            ->label('Galur')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('asal')
                            ->label('Asal')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Gambar')
                    ->schema([
                        Forms\Components\FileUpload::make('gambar')
                            ->label('Gambar Varietas')
                            ->image()
                            ->directory('varietas-kacang-hijau')
                            ->maxSize(2048)
                            ->imageEditor(),
                    ]),

                Forms\Components\Section::make('Hasil & Produktivitas')
                    ->schema([
                        Forms\Components\TextInput::make('potensi_hasil')
                            ->label('Potensi Hasil (ton/ha)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\TextInput::make('rata_hasil')
                            ->label('Rata-rata Hasil (ton/ha)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                    ])->columns(2),

                Forms\Components\Section::make('Karakteristik Tanaman')
                    ->schema([
                        Forms\Components\TextInput::make('umur_berbunga')
                            ->label('Umur Berbunga')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('umur_masak')
                            ->label('Umur Masak')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('tinggi_tanaman')
                            ->label('Tinggi Tanaman')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('warna_biji')
                            ->label('Warna Biji')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('bobot')
                            ->label('Bobot 1000 Biji')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Kandungan Nutrisi')
                    ->schema([
                        Forms\Components\TextInput::make('kadar_lemak')
                            ->label('Kadar Lemak (%)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                        Forms\Components\TextInput::make('kadar_protein')
                            ->label('Kadar Protein (%)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(99.99),
                    ])->columns(2),

                Forms\Components\Section::make('Penemu & Ketahanan')
                    ->schema([
                        Forms\Components\TextInput::make('inventor')
                            ->label('Penemu/Inventor')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('pengenal')
                            ->label('Pengenal')
                            ->maxLength(255),
                        Forms\Components\Select::make('org_pen_tan_id')
                            ->label('Ketahanan terhadap OPT')
                            ->relationship('organisme', 'nama_opt')
                            ->searchable()
                            ->preload(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->circular()
                    ->size(50),
                Tables\Columns\TextColumn::make('nama_varietas')
                    ->label('Nama Varietas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable(),
                Tables\Columns\TextColumn::make('potensi_hasil')
                    ->label('Potensi Hasil')
                    ->numeric(2)
                    ->suffix(' ton/ha')
                    ->sortable(),
                Tables\Columns\TextColumn::make('rata_hasil')
                    ->label('Rata Hasil')
                    ->numeric(2)
                    ->suffix(' ton/ha')
                    ->sortable(),
                Tables\Columns\TextColumn::make('kadar_protein')
                    ->label('Protein')
                    ->numeric(2)
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('kadar_lemak')
                    ->label('Lemak')
                    ->numeric(2)
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('organisme.nama_opt')
                    ->label('Ketahanan OPT')
                    ->placeholder('Tidak ada'),
                Tables\Columns\TextColumn::make('umur_masak')
                    ->label('Umur Masak')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('org_pen_tan_id')
                    ->label('Ketahanan OPT')
                    ->relationship('organisme', 'nama_opt')
                    ->searchable()
                    ->preload(),
                Tables\Filters\Filter::make('high_protein')
                    ->label('Protein Tinggi (>20%)')
                    ->query(fn ($query) => $query->where('kadar_protein', '>', 20)),
                Tables\Filters\Filter::make('high_yield')
                    ->label('Potensi Hasil Tinggi (>1.5 ton/ha)')
                    ->query(fn ($query) => $query->where('potensi_hasil', '>', 1.5)),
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
                Section::make('Informasi Dasar')
                    ->schema([
                        ImageEntry::make('gambar')
                            ->label('Gambar')
                            ->size(200),
                        TextEntry::make('nama_varietas')->label('Nama Varietas'),
                        TextEntry::make('tahun')->label('Tahun'),
                        TextEntry::make('sk')->label('SK'),
                        TextEntry::make('galur')->label('Galur'),
                        TextEntry::make('asal')->label('Asal'),
                    ])->columns(2),

                Section::make('Hasil & Produktivitas')
                    ->schema([
                        TextEntry::make('potensi_hasil')
                            ->label('Potensi Hasil')
                            ->suffix(' ton/ha'),
                        TextEntry::make('rata_hasil')
                            ->label('Rata-rata Hasil')
                            ->suffix(' ton/ha'),
                    ])->columns(2),

                Section::make('Karakteristik Tanaman')
                    ->schema([
                        TextEntry::make('umur_berbunga')->label('Umur Berbunga'),
                        TextEntry::make('umur_masak')->label('Umur Masak'),
                        TextEntry::make('tinggi_tanaman')->label('Tinggi Tanaman'),
                        TextEntry::make('warna_biji')->label('Warna Biji'),
                        TextEntry::make('bobot')->label('Bobot 1000 Biji'),
                    ])->columns(3),

                Section::make('Kandungan Nutrisi')
                    ->schema([
                        TextEntry::make('kadar_lemak')
                            ->label('Kadar Lemak')
                            ->suffix('%'),
                        TextEntry::make('kadar_protein')
                            ->label('Kadar Protein')
                            ->suffix('%'),
                    ])->columns(2),

                Section::make('Penemu & Ketahanan')
                    ->schema([
                        TextEntry::make('inventor')->label('Penemu/Inventor'),
                        TextEntry::make('pengenal')->label('Pengenal'),
                        TextEntry::make('organisme.nama_opt')
                            ->label('Ketahanan terhadap OPT')
                            ->placeholder('Tidak ada ketahanan khusus'),
                    ])->columns(2),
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
            'index' => Pages\ListVarietasKacangHijaus::route('/'),
            'create' => Pages\CreateVarietasKacangHijau::route('/create'),
            'edit' => Pages\EditVarietasKacangHijau::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
DeteksiHamaResource.php (ganti dengan sistem baru yang sedang kita bikin )
<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\DeteksiHamaResource\Pages;

use App\Models\DeteksiHama;
use App\Models\OrgPenTan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\ImageEntry;

class DeteksiHamaResource extends Resource
{
    protected static ?string $model = DeteksiHama::class;
    protected static ?string $navigationIcon = 'heroicon-o-camera';
    protected static ?string $navigationLabel = 'Deteksi Hama';
    protected static ?string $modelLabel = 'Deteksi Hama';
    protected static ?string $pluralModelLabel = 'Deteksi Hama';
    protected static ?string $navigationGroup = 'AI & Deteksi';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Deteksi')
                    ->schema([
                        Forms\Components\FileUpload::make('gambar_path')
                            ->label('Gambar untuk Deteksi')
                            ->image()
                            ->directory('deteksi-hama')
                            ->maxSize(5120)
                            ->required()
                            ->imageEditor(),
                        Forms\Components\TextInput::make('user_location')
                            ->label('Lokasi User')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Hasil Deteksi')
                    ->schema([
                        Forms\Components\TextInput::make('hasil_deteksi')
                            ->label('Hasil Deteksi')
                            ->maxLength(255)
                            ->readonly(),
                        Forms\Components\TextInput::make('confidence_score')
                            ->label('Confidence Score')
                            ->numeric()
                            ->step(0.0001)
                            ->minValue(0)
                            ->maxValue(1)
                            ->readonly(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'completed' => 'Completed',
                                'failed' => 'Failed',
                                'needs_review' => 'Needs Review',
                            ])
                            ->default('pending')
                            ->required(),
                        Forms\Components\Select::make('org_pen_tan_id')
                            ->label('OPT Terdeteksi')
                            ->relationship('organisme', 'nama_opt')
                            ->searchable()
                            ->preload(),
                    ])->columns(2),

                Forms\Components\Section::make('Response AI')
                    ->schema([
                        Forms\Components\KeyValue::make('ai_response')
                            ->label('AI Response Data')
                            ->keyLabel('Key')
                            ->valueLabel('Value')
                            ->reorderable(false)
                            ->addable(false)
                            ->deletable(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('gambar_path')
                    ->label('Gambar')
                    ->square()
                    ->size(60),
                Tables\Columns\TextColumn::make('hasil_deteksi')
                    ->label('Hasil Deteksi')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('confidence_score')
                    ->label('Confidence')
                    ->numeric(4)
                    ->sortable()
                    ->formatStateUsing(fn ($state) => $state ? ($state * 100) . '%' : '-'),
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
                Tables\Columns\TextColumn::make('organisme.nama_opt')
                    ->label('OPT')
                    ->placeholder('Belum diidentifikasi'),
                Tables\Columns\TextColumn::make('organisme.jenis')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Hama' => 'danger',
                        'Penyakit' => 'warning',
                        'Gulma' => 'success',
                        'Vertebrata' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('user_location')
                    ->label('Lokasi')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Deteksi')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'failed' => 'Failed',
                        'needs_review' => 'Needs Review',
                    ]),
                Tables\Filters\SelectFilter::make('org_pen_tan_id')
                    ->label('OPT')
                    ->relationship('organisme', 'nama_opt')
                    ->searchable()
                    ->preload(),
                Tables\Filters\Filter::make('high_confidence')
                    ->label('High Confidence (>80%)')
                    ->query(fn ($query) => $query->where('confidence_score', '>', 0.8)),
                Tables\Filters\Filter::make('today')
                    ->label('Hari Ini')
                    ->query(fn ($query) => $query->whereDate('created_at', today())),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('processDetection')
                    ->label('Proses Ulang')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->visible(fn ($record) => $record->status === 'failed' || $record->status === 'pending')
                    ->action(function ($record) {
                        // Logic untuk memproses ulang deteksi
                        $record->update(['status' => 'pending']);
                        // Add your AI processing logic here
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('markAsReviewed')
                        ->label('Tandai Sudah Direview')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->action(fn ($records) => $records->each->update(['status' => 'completed'])),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Gambar & Lokasi')
                    ->schema([
                        ImageEntry::make('gambar_path')
                            ->label('Gambar Deteksi')
                            ->size(300),
                        TextEntry::make('user_location')
                            ->label('Lokasi User'),
                        TextEntry::make('created_at')
                            ->label('Tanggal Deteksi')
                            ->dateTime(),
                    ])->columns(2),

                Section::make('Hasil Deteksi')
                    ->schema([
                        TextEntry::make('hasil_deteksi')
                            ->label('Hasil Deteksi'),
                        TextEntry::make('confidence_score')
                            ->label('Confidence Score')
                            ->formatStateUsing(fn ($state) => $state ? round($state * 100, 2) . '%' : '-'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'completed' => 'success',
                                'failed' => 'danger',
                                'needs_review' => 'info',
                                default => 'gray',
                            }),
                    ])->columns(3),

                Section::make('OPT Teridentifikasi')
                    ->schema([
                        TextEntry::make('organisme.nama_opt')
                            ->label('Nama OPT')
                            ->placeholder('Belum diidentifikasi'),
                        TextEntry::make('organisme.jenis')
                            ->label('Jenis')
                            ->badge()
                            ->color(fn (?string $state): string => match ($state) {
                                'Hama' => 'danger',
                                'Penyakit' => 'warning',
                                'Gulma' => 'success',
                                'Vertebrata' => 'info',
                                default => 'gray',
                            }),
                        TextEntry::make('organisme.menyerang_tanaman')
                            ->label('Menyerang Tanaman')
                            ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state)
                            ->placeholder('Tidak ada data'),
                    ])->columns(3)
                    ->visible(fn ($record) => $record->org_pen_tan_id !== null),

                Section::make('AI Response')
                    ->schema([
                        TextEntry::make('ai_response')
                            ->label('Response Data')
                            ->formatStateUsing(function ($state) {
                                if (is_array($state)) {
                                    return collect($state)->map(fn ($value, $key) => "$key: $value")->join("\n");
                                }
                                return $state ?: 'Tidak ada data response';
                            })
                            ->columnSpanFull(),
                    ])
                    ->visible(fn ($record) => !empty($record->ai_response)),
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
            'index' => Pages\ListDeteksiHamas::route('/'),
            'create' => Pages\CreateDeteksiHama::route('/create'),
            'edit' => Pages\EditDeteksiHama::route('/{record}/edit'),
        ];
    }
}