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