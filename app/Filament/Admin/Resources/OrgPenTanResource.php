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