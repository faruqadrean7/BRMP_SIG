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