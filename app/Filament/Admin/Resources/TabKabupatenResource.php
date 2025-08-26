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