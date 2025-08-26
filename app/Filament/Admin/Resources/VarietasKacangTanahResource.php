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