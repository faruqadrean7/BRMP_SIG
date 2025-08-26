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