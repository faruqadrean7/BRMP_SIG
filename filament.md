<?php
// app/Filament/Resources/PenyakitResource.php

namespace App\Filament\Resources;

use App\Filament\Resources\PenyakitResource\Pages;
use App\Models\Penyakit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Tables\Filters\SelectFilter;

class PenyakitResource extends Resource
{
    protected static ?string $model = Penyakit::class;
    protected static ?string $navigationIcon = 'heroicon-o-bug-ant';
    protected static ?string $navigationLabel = 'Data Penyakit & Hama';
    protected static ?string $modelLabel = 'Diagnosis';
    protected static ?string $pluralModelLabel = 'Data Diagnosis';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Pengguna')->schema([
                Forms\Components\Select::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->nullable(),
                
                Forms\Components\TextInput::make('nama_pengguna')
                    ->label('Nama Pengguna')
                    ->maxLength(255),
                
                Forms\Components\TextInput::make('lokasi')
                    ->label('Lokasi')
                    ->maxLength(255),
                
                Forms\Components\DateTimePicker::make('tanggal_diagnosis')
                    ->label('Tanggal Diagnosis')
                    ->required()
                    ->default(now()),
            ]),
            
            Forms\Components\Section::make('Data Diagnosis')->schema([
                Forms\Components\TagsInput::make('gejala_dipilih')
                    ->label('Gejala yang Dipilih')
                    ->required(),
                
                Forms\Components\Textarea::make('hasil_diagnosis')
                    ->label('Hasil Diagnosis (JSON)')
                    ->rows(4)
                    ->helperText('Format JSON untuk hasil diagnosis'),
                
                Forms\Components\TextInput::make('penyakit_terdeteksi')
                    ->label('Penyakit Terdeteksi')
                    ->maxLength(255),
                
                Forms\Components\TextInput::make('tingkat_keyakinan')
                    ->label('Tingkat Keyakinan (%)')
                    ->numeric()
                    ->suffix('%')
                    ->minValue(0)
                    ->maxValue(100),
                
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'treated' => 'Treated',
                    ])
                    ->required()
                    ->default('pending'),
                
                Forms\Components\Textarea::make('catatan')
                    ->label('Catatan')
                    ->rows(3),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('nama_pengguna')
                    ->label('Nama Pengguna')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('lokasi')
                    ->label('Lokasi')
                    ->searchable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('penyakit_terdeteksi')
                    ->label('Penyakit Terdeteksi')
                    ->searchable()
                    ->limit(30),
                
                Tables\Columns\TextColumn::make('tingkat_keyakinan')
                    ->label('Keyakinan')
                    ->suffix('%')
                    ->sortable()
                    ->color(function ($state) {
                        if ($state >= 80) return 'success';
                        if ($state >= 60) return 'warning';
                        return 'danger';
                    }),
                
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'confirmed',
                        'primary' => 'treated',
                    ]),
                
                Tables\Columns\TextColumn::make('tanggal_diagnosis')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'treated' => 'Treated',
                    ]),
                
                Tables\Filters\Filter::make('tingkat_keyakinan')
                    ->form([
                        Forms\Components\TextInput::make('min_keyakinan')
                            ->label('Min Keyakinan (%)')
                            ->numeric(),
                        Forms\Components\TextInput::make('max_keyakinan')
                            ->label('Max Keyakinan (%)')
                            ->numeric(),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['min_keyakinan'], fn ($query) => $query->where('tingkat_keyakinan', '>=', $data['min_keyakinan']))
                            ->when($data['max_keyakinan'], fn ($query) => $query->where('tingkat_keyakinan', '<=', $data['max_keyakinan']));
                    }),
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
            ])
            ->defaultSort('tanggal_diagnosis', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDiagnosis::route('/'),
            'create' => Pages\CreateDiagnosis::route('/create'),
            'view' => Pages\ViewDiagnosis::route('/{record}'),
            'edit' => Pages\EditDiagnosis::route('/{record}/edit'),
        ];
    }
}

// app/Filament/Resources/InsektisidaResource.php
<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InsektisidaResource\Pages;
use App\Models\Insektisida;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InsektisidaResource extends Resource
{
    protected static ?string $model = Insektisida::class;
    protected static ?string $navigationIcon = 'heroicon-o-beaker';
    protected static ?string $navigationLabel = 'Data Pestisida';
    protected static ?string $modelLabel = 'Pestisida';
    protected static ?string $pluralModelLabel = 'Data Pestisida';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('id_insektisida')
                ->label('ID Insektisida')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(10),
            
            Forms\Components\TextInput::make('nama_insektisida')
                ->label('Nama Produk')
                ->required()
                ->maxLength(100),
            
            Forms\Components\Textarea::make('hama_sasaran')
                ->label('Hama Sasaran')
                ->required()
                ->rows(3)
                ->helperText('Daftar hama yang dapat dikendalikan'),
            
            Forms\Components\TextInput::make('bahan_aktif')
                ->label('Bahan Aktif')
                ->required()
                ->maxLength(100),
            
            Forms\Components\Textarea::make('cara_aplikasi')
                ->label('Cara Aplikasi')
                ->rows(3)
                ->helperText('Petunjuk penggunaan dan aplikasi'),
            
            Forms\Components\TextInput::make('dosis')
                ->label('Dosis')
                ->maxLength(100)
                ->helperText('Dosis yang direkomendasikan'),
            
            Forms\Components\Toggle::make('is_active')
                ->label('Aktif')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_insektisida')
                    ->label('ID')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('nama_insektisida')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('bahan_aktif')
                    ->label('Bahan Aktif')
                    ->searchable()
                    ->limit(30),
                
                Tables\Columns\TextColumn::make('dosis')
                    ->label('Dosis')
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('hama_sasaran')
                    ->label('Hama Sasaran')
                    ->limit(40)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 40 ? $state : null;
                    }),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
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
            'index' => Pages\ListInsektisida::route('/'),
            'create' => Pages\CreateInsektisida::route('/create'),
            'view' => Pages\ViewInsektisida::route('/{record}'),
            'edit' => Pages\EditInsektisida::route('/{record}/edit'),
        ];
    }
}

// app/Filament/Resources/BasisPengetahuanResource.php
<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BasisPengetahuanResource\Pages;
use App\Models\BasisPengetahuan;
use App\Models\Penyakit;
use App\Models\Gejala;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class BasisPengetahuanResource extends Resource
{
    protected static ?string $model = BasisPengetahuan::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Basis Pengetahuan';
    protected static ?string $modelLabel = 'Basis Pengetahuan';
    protected static ?string $pluralModelLabel = 'Basis Pengetahuan';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('id_penyakit')
                ->label('Penyakit/Hama')
                ->options(Penyakit::active()->pluck('nama_penyakit', 'id_penyakit'))
                ->searchable()
                ->required(),
            
            Forms\Components\Select::make('id_gejala')
                ->label('Gejala')
                ->options(Gejala::active()->pluck('gejala', 'id_gejala'))
                ->searchable()
                ->required(),
            
            Forms\Components\TextInput::make('bobot')
                ->label('Bobot (0.0 - 1.0)')
                ->numeric()
                ->minValue(0)
                ->maxValue(1)
                ->step(0.01)
                ->default(1.00)
                ->required()
                ->helperText('Bobot kepercayaan gejala terhadap penyakit (1.0 = sangat yakin)'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('penyakit.nama_penyakit')
                    ->label('Penyakit/Hama')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                
                Tables\Columns\BadgeColumn::make('penyakit.terjangkit')
                    ->label('Kategori')
                    ->colors([
                        'danger' => 'Hama',
                        'warning' => 'Penyakit',
                    ]),
                
                Tables\Columns\TextColumn::make('gejala.gejala')
                    ->label('Gejala')
                    ->searchable()
                    ->limit(50),
                
                Tables\Columns\BadgeColumn::make('gejala.daerah')
                    ->label('Area')
                    ->colors([
                        'primary' => 'Akar',
                        'success' => 'Batang',
                        'warning' => 'Daun',
                        'danger' => 'Biji',
                        'info' => 'Polong',
                    ]),
                
                Tables\Columns\TextColumn::make('bobot')
                    ->label('Bobot')
                    ->sortable()
                    ->badge()
                    ->color(function ($state) {
                        if ($state >= 0.8) return 'success';
                        if ($state >= 0.6) return 'warning';
                        return 'danger';
                    }),
            ])
            ->filters([
                SelectFilter::make('id_penyakit')
                    ->label('Penyakit/Hama')
                    ->relationship('penyakit', 'nama_penyakit')
                    ->searchable(),
                
                SelectFilter::make('daerah')
                    ->label('Area')
                    ->relationship('gejala', 'daerah'),
                
                Tables\Filters\Filter::make('bobot_tinggi')
                    ->label('Bobot Tinggi (≥0.8)')
                    ->query(fn ($query) => $query->where('bobot', '>=', 0.8)),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('bobot', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBasisPengetahuan::route('/'),
            'create' => Pages\CreateBasisPengetahuan::route('/create'),
            'edit' => Pages\EditBasisPengetahuan::route('/{record}/edit'),
        ];
    }
}

// app/Filament/Resources/KontakResource.php
<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KontakResource\Pages;
use App\Models\Kontak;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class KontakResource extends Resource
{
    protected static ?string $model = Kontak::class;
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Pesan Kontak';
    protected static ?string $modelLabel = 'Pesan';
    protected static ?string $pluralModelLabel = 'Pesan Kontak';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_kontak')
                ->label('Nama')
                ->required()
                ->maxLength(100),
            
            Forms\Components\TextInput::make('email_kontak')
                ->label('Email')
                ->email()
                ->required()
                ->maxLength(320),
            
            Forms\Components\TextInput::make('telepon_kontak')
                ->label('Telepon')
                ->tel()
                ->maxLength(20),
            
            Forms\Components\Textarea::make('pesan')
                ->label('Pesan')
                ->required()
                ->rows(4),
            
            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'baru' => 'Baru',
                    'dibaca' => 'Dibaca',
                    'direspon' => 'Direspon',
                ])
                ->required()
                ->default('baru'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_kontak')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('email_kontak')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('telepon_kontak')
                    ->label('Telepon')
                    ->searchable()
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('pesan')
                    ->label('Pesan')
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),
                
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'danger' => 'baru',
                        'warning' => 'dibaca',
                        'success' => 'direspon',
                    ]),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'baru' => 'Baru',
                        'dibaca' => 'Dibaca',
                        'direspon' => 'Direspon',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('mark_as_read')
                    ->label('Tandai Dibaca')
                    ->icon('heroicon-o-eye')
                    ->color('warning')
                    ->action(function (Kontak $record) {
                        $record->update(['status' => 'dibaca']);
                    })
                    ->visible(fn (Kontak $record) => $record->status === 'baru'),
                
                Tables\Actions\Action::make('mark_as_responded')
                    ->label('Tandai Direspon')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(function (Kontak $record) {
                        $record->update(['status' => 'direspon']);
                    })
                    ->visible(fn (Kontak $record) => $record->status !== 'direspon'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKontak::route('/'),
            'view' => Pages\ViewKontak::route('/{record}'),
            'edit' => Pages\EditKontak::route('/{record}/edit'),
        ];
    }
} 'Penyakit/Hama';
    protected static ?string $pluralModelLabel = 'Penyakit & Hama';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Tabs::make('Data Penyakit/Hama')->tabs([
                Tabs\Tab::make('Informasi Umum')->schema([
                    Forms\Components\TextInput::make('id_penyakit')
                        ->label('ID Penyakit')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(20),
                    
                    Forms\Components\TextInput::make('nama_penyakit')
                        ->label('Nama Penyakit/Hama')
                        ->required()
                        ->maxLength(1000),
                    
                    Forms\Components\Select::make('jenis_tanaman')
                        ->label('Jenis Tanaman')
                        ->options(['Kedelai' => 'Kedelai'])
                        ->required(),
                    
                    Forms\Components\Select::make('terjangkit')
                        ->label('Kategori')
                        ->options([
                            'Hama' => 'Hama',
                            'Penyakit' => 'Penyakit'
                        ])
                        ->required(),
                    
                    Forms\Components\Textarea::make('deskripsi')
                        ->label('Deskripsi')
                        ->rows(3),
                    
                    Forms\Components\FileUpload::make('gambar')
                        ->label('Gambar')
                        ->image()
                        ->directory('penyakit'),
                    
                    Forms\Components\Toggle::make('is_active')
                        ->label('Aktif')
                        ->default(true),
                ]),
                
                Tabs\Tab::make('Metode Pengendalian')->schema([
                    Forms\Components\Textarea::make('kultur_teknis')
                        ->label('Kultur Teknis')
                        ->rows(4)
                        ->helperText('Metode pencegahan melalui teknik budidaya'),
                    
                    Forms\Components\Textarea::make('fisik_mekanis')
                        ->label('Fisik Mekanis')
                        ->rows(4)
                        ->helperText('Metode pengendalian secara fisik/manual'),
                    
                    Forms\Components\Textarea::make('kimiawi')
                        ->label('Kimiawi')
                        ->rows(4)
                        ->helperText('Pengendalian dengan pestisida kimia'),
                    
                    Forms\Components\Textarea::make('hayati')
                        ->label('Hayati')
                        ->rows(4)
                        ->helperText('Pengendalian dengan agen biologis'),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_penyakit')
                    ->label('ID')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('nama_penyakit')
                    ->label('Nama')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),
                
                Tables\Columns\BadgeColumn::make('terjangkit')
                    ->label('Kategori')
                    ->colors([
                        'danger' => 'Hama',
                        'warning' => 'Penyakit',
                    ]),
                
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->circular(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('terjangkit')
                    ->label('Kategori')
                    ->options([
                        'Hama' => 'Hama',
                        'Penyakit' => 'Penyakit'
                    ]),
                
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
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
            'index' => Pages\ListPenyakit::route('/'),
            'create' => Pages\CreatePenyakit::route('/create'),
            'view' => Pages\ViewPenyakit::route('/{record}'),
            'edit' => Pages\EditPenyakit::route('/{record}/edit'),
        ];
    }
}

// app/Filament/Resources/GejalaResource.php
<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GejalaResource\Pages;
use App\Models\Gejala;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class GejalaResource extends Resource
{
    protected static ?string $model = Gejala::class;
    protected static ?string $navigationIcon = 'heroicon-o-eye';
    protected static ?string $navigationLabel = 'Data Gejala';
    protected static ?string $modelLabel = 'Gejala';
    protected static ?string $pluralModelLabel = 'Gejala';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('id_gejala')
                ->label('ID Gejala')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(10),
            
            Forms\Components\Textarea::make('gejala')
                ->label('Deskripsi Gejala')
                ->required()
                ->rows(3),
            
            Forms\Components\Select::make('daerah')
                ->label('Area Tanaman')
                ->options([
                    'Akar' => 'Akar',
                    'Batang' => 'Batang',
                    'Daun' => 'Daun',
                    'Biji' => 'Biji',
                    'Polong' => 'Polong',
                ])
                ->required(),
            
            Forms\Components\Select::make('jenis_tanaman')
                ->label('Jenis Tanaman')
                ->options(['Kedelai' => 'Kedelai'])
                ->required(),
            
            Forms\Components\Toggle::make('is_active')
                ->label('Aktif')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_gejala')
                    ->label('ID')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('gejala')
                    ->label('Gejala')
                    ->searchable()
                    ->limit(60)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 60 ? $state : null;
                    }),
                
                Tables\Columns\BadgeColumn::make('daerah')
                    ->label('Area')
                    ->colors([
                        'primary' => 'Akar',
                        'success' => 'Batang',
                        'warning' => 'Daun',
                        'danger' => 'Biji',
                        'info' => 'Polong',
                    ]),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),
                
                Tables\Columns\TextColumn::make('penyakit_count')
                    ->label('Terkait Penyakit')
                    ->counts('penyakit'),
            ])
            ->filters([
                SelectFilter::make('daerah')
                    ->label('Area Tanaman')
                    ->options([
                        'Akar' => 'Akar',
                        'Batang' => 'Batang',
                        'Daun' => 'Daun',
                        'Biji' => 'Biji',
                        'Polong' => 'Polong',
                    ]),
                
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->actions([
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
            'index' => Pages\ListGejala::route('/'),
            'create' => Pages\CreateGejala::route('/create'),
            'edit' => Pages\EditGejala::route('/{record}/edit'),
        ];
    }
}

<?php
// app/Filament/Resources/PenyakitResource/Pages/ListPenyakit.php

namespace App\Filament\Resources\PenyakitResource\Pages;

use App\Filament\Resources\PenyakitResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPenyakit extends ListRecords
{
    protected static string $resource = PenyakitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

// app/Filament/Resources/PenyakitResource/Pages/CreatePenyakit.php
<?php

namespace App\Filament\Resources\PenyakitResource\Pages;

use App\Filament\Resources\PenyakitResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePenyakit extends CreateRecord
{
    protected static string $resource = PenyakitResource::class;
}

// app/Filament/Resources/PenyakitResource/Pages/ViewPenyakit.php
<?php

namespace App\Filament\Resources\PenyakitResource\Pages;

use App\Filament\Resources\PenyakitResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPenyakit extends ViewRecord
{
    protected static string $resource = PenyakitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}

// app/Filament/Resources/PenyakitResource/Pages/EditPenyakit.php
<?php

namespace App\Filament\Resources\PenyakitResource\Pages;

use App\Filament\Resources\PenyakitResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPenyakit extends EditRecord
{
    protected static string $resource = PenyakitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}

// app/Filament/Resources/GejalaResource/Pages/ListGejala.php
<?php

namespace App\Filament\Resources\GejalaResource\Pages;

use App\Filament\Resources\GejalaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGejala extends ListRecords
{
    protected static string $resource = GejalaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

// app/Filament/Resources/GejalaResource/Pages/CreateGejala.php
<?php

namespace App\Filament\Resources\GejalaResource\Pages;

use App\Filament\Resources\GejalaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGejala extends CreateRecord
{
    protected static string $resource = GejalaResource::class;
}

// app/Filament/Resources/GejalaResource/Pages/EditGejala.php
<?php

namespace App\Filament\Resources\GejalaResource\Pages;

use App\Filament\Resources\GejalaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGejala extends EditRecord
{
    protected static string $resource = GejalaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

// app/Filament/Resources/DiagnosisResource/Pages/ListDiagnosis.php
<?php

namespace App\Filament\Resources\DiagnosisResource\Pages;

use App\Filament\Resources\DiagnosisResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDiagnosis extends ListRecords
{
    protected static string $resource = DiagnosisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

// app/Filament/Resources/DiagnosisResource/Pages/CreateDiagnosis.php
<?php

namespace App\Filament\Resources\DiagnosisResource\Pages;

use App\Filament\Resources\DiagnosisResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDiagnosis extends CreateRecord
{
    protected static string $resource = DiagnosisResource::class;
}

// app/Filament/Resources/DiagnosisResource/Pages/ViewDiagnosis.php
<?php

namespace App\Filament\Resources\DiagnosisResource\Pages;

use App\Filament\Resources\DiagnosisResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewDiagnosis extends ViewRecord
{
    protected static string $resource = DiagnosisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}

// app/Filament/Resources/DiagnosisResource/Pages/EditDiagnosis.php
<?php

namespace App\Filament\Resources\DiagnosisResource\Pages;

use App\Filament\Resources\DiagnosisResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDiagnosis extends EditRecord
{
    protected static string $resource = DiagnosisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}

// app/Filament/Resources/InsektisidaResource/Pages/ListInsektisida.php
<?php

namespace App\Filament\Resources\InsektisidaResource\Pages;

use App\Filament\Resources\InsektisidaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInsektisida extends ListRecords
{
    protected static string $resource = InsektisidaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

// app/Filament/Resources/InsektisidaResource/Pages/CreateInsektisida.php
<?php

namespace App\Filament\Resources\InsektisidaResource\Pages;

use App\Filament\Resources\InsektisidaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInsektisida extends CreateRecord
{
    protected static string $resource = InsektisidaResource::class;
}

// app/Filament/Resources/InsektisidaResource/Pages/ViewInsektisida.php
<?php

namespace App\Filament\Resources\InsektisidaResource\Pages;

use App\Filament\Resources\InsektisidaResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewInsektisida extends ViewRecord
{
    protected static string $resource = InsektisidaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}

// app/Filament/Resources/InsektisidaResource/Pages/EditInsektisida.php
<?php

namespace App\Filament\Resources\InsektisidaResource\Pages;

use App\Filament\Resources\InsektisidaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInsektisida extends EditRecord
{
    protected static string $resource = InsektisidaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}

// app/Filament/Resources/BasisPengetahuanResource/Pages/ListBasisPengetahuan.php
<?php

namespace App\Filament\Resources\BasisPengetahuanResource\Pages;

use App\Filament\Resources\BasisPengetahuanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBasisPengetahuan extends ListRecords
{
    protected static string $resource = BasisPengetahuanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

// app/Filament/Resources/BasisPengetahuanResource/Pages/CreateBasisPengetahuan.php
<?php

namespace App\Filament\Resources\BasisPengetahuanResource\Pages;

use App\Filament\Resources\BasisPengetahuanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBasisPengetahuan extends CreateRecord
{
    protected static string $resource = BasisPengetahuanResource::class;
}

// app/Filament/Resources/BasisPengetahuanResource/Pages/EditBasisPengetahuan.php
<?php

namespace App\Filament\Resources\BasisPengetahuanResource\Pages;

use App\Filament\Resources\BasisPengetahuanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBasisPengetahuan extends EditRecord
{
    protected static string $resource = BasisPengetahuanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

// app/Filament/Resources/KontakResource/Pages/ListKontak.php
<?php

namespace App\Filament\Resources\KontakResource\Pages;

use App\Filament\Resources\KontakResource;
use Filament\Resources\Pages\ListRecords;

class ListKontak extends ListRecords
{
    protected static string $resource = KontakResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

// app/Filament/Resources/KontakResource/Pages/ViewKontak.php
<?php

namespace App\Filament\Resources\KontakResource\Pages;

use App\Filament\Resources\KontakResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewKontak extends ViewRecord
{
    protected static string $resource = KontakResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}

// app/Filament/Resources/KontakResource/Pages/EditKontak.php
<?php

namespace App\Filament\Resources\KontakResource\Pages;

use App\Filament\Resources\KontakResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKontak extends EditRecord
{
    protected static string $resource = KontakResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}


<?php
// app/Services/ExpertSystemService.php

namespace App\Services;

use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\BasisPengetahuan;
use App\Models\Diagnosis;
use Illuminate\Support\Collection;

class ExpertSystemService
{
    /**
     * Diagnosa berdasarkan gejala yang dipilih
     */
    public function diagnose(array $gejalaIds, ?int $userId = null, ?string $namaPengguna = null, ?string $lokasi = null): array
    {
        // Validasi gejala yang dipilih
        $gejalaValid = Gejala::whereIn('id_gejala', $gejalaIds)->active()->get();
        
        if ($gejalaValid->isEmpty()) {
            return [
                'success' => false,
                'message' => 'Tidak ada gejala valid yang dipilih'
            ];
        }

        // Ambil semua penyakit yang memiliki relasi dengan gejala yang dipilih
        $penyakitCandidates = Penyakit::whereHas('gejala', function ($query) use ($gejalaIds) {
            $query->whereIn('gejala.id_gejala', $gejalaIds);
        })->active()->get();

        $hasilDiagnosis = [];

        foreach ($penyakitCandidates as $penyakit) {
            $score = $this->calculateCertaintyFactor($penyakit, $gejalaIds);
            
            if ($score > 0) {
                $hasilDiagnosis[] = [
                    'id_penyakit' => $penyakit->id_penyakit,
                    'nama_penyakit' => $penyakit->nama_penyakit,
                    'kategori' => $penyakit->terjangkit,
                    'tingkat_keyakinan' => round($score * 100, 2),
                    'gejala_cocok' => $this->getMatchingSymptoms($penyakit, $gejalaIds),
                    'solusi' => $penyakit->getSolusiPengendalian()
                ];
            }
        }

        // Sort berdasarkan tingkat keyakinan
        usort($hasilDiagnosis, function ($a, $b) {
            return $b['tingkat_keyakinan'] <=> $a['tingkat_keyakinan'];
        });

        // Simpan diagnosis ke database
        $diagnosis = $this->saveDiagnosis(
            $userId,
            $namaPengguna,
            $lokasi,
            $gejalaIds,
            $hasilDiagnosis
        );

        return [
            'success' => true,
            'diagnosis_id' => $diagnosis->id,
            'gejala_dipilih' => $gejalaValid->pluck('gejala', 'id_gejala')->toArray(),
            'hasil_diagnosis' => $hasilDiagnosis,
            'penyakit_terdeteksi' => $hasilDiagnosis[0] ?? null,
            'total_candidates' => count($hasilDiagnosis)
        ];
    }

    /**
     * Hitung Certainty Factor berdasarkan metode Dempster-Shafer
     */
    private function calculateCertaintyFactor(Penyakit $penyakit, array $gejalaIds): float
    {
        $basisPengetahuan = BasisPengetahuan::where('id_penyakit', $penyakit->id_penyakit)
            ->whereIn('id_gejala', $gejalaIds)
            ->get();

        if ($basisPengetahuan->isEmpty()) {
            return 0;
        }

        $totalBobot = $basisPengetahuan->sum('bobot');
        $totalGejalaUntukPenyakit = BasisPengetahuan::where('id_penyakit', $penyakit->id_penyakit)->count();

        // CF = (Jumlah bobot gejala yang cocok) / (Total bobot maksimal untuk penyakit)
        $maxPossibleWeight = $totalGejalaUntukPenyakit;
        $certaintyFactor = $totalBobot / $maxPossibleWeight;

        // Tambahkan bonus jika banyak gejala yang cocok
        $matchingCount = $basisPengetahuan->count();
        $bonusMultiplier = min(1.2, 1 + ($matchingCount * 0.1));

        return min(1.0, $certaintyFactor * $bonusMultiplier);
    }

    /**
     * Dapatkan gejala yang cocok untuk penyakit tertentu
     */
    private function getMatchingSymptoms(Penyakit $penyakit, array $gejalaIds): array
    {
        return $penyakit->gejala()
            ->whereIn('gejala.id_gejala', $gejalaIds)
            ->get()
            ->map(function ($gejala) {
                return [
                    'id_gejala' => $gejala->id_gejala,
                    'gejala' => $gejala->gejala,
                    'daerah' => $gejala->daerah,
                    'bobot' => $gejala->pivot->bobot
                ];
            })
            ->toArray();
    }

    /**
     * Simpan hasil diagnosis
     */
    private function saveDiagnosis(?int $userId, ?string $namaPengguna, ?string $lokasi, array $gejalaIds, array $hasilDiagnosis): Diagnosis
    {
        $penyakitTerdeteksi = $hasilDiagnosis[0] ?? null;

        return Diagnosis::create([
            'user_id' => $userId,
            'nama_pengguna' => $namaPengguna,
            'lokasi' => $lokasi,
            'gejala_dipilih' => $gejalaIds,
            'hasil_diagnosis' => $hasilDiagnosis,
            'penyakit_terdeteksi' => $penyakitTerdeteksi['id_penyakit'] ?? null,
            'tingkat_keyakinan' => $penyakitTerdeteksi['tingkat_keyakinan'] ?? 0,
            'tanggal_diagnosis' => now(),
            'status' => 'pending'
        ]);
    }

    /**
     * Dapatkan statistik diagnosis
     */
    public function getStatistics(): array
    {
        $totalDiagnosis = Diagnosis::count();
        $diagnosisThisMonth = Diagnosis::thisMonth()->count();
        
        $topPenyakit = Diagnosis::selectRaw('penyakit_terdeteksi, COUNT(*) as total')
            ->whereNotNull('penyakit_terdeteksi')
            ->groupBy('penyakit_terdeteksi')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->with('penyakit')
            ->get();

        $averageConfidence = Diagnosis::whereNotNull('tingkat_keyakinan')
            ->avg('tingkat_keyakinan');

        return [
            'total_diagnosis' => $totalDiagnosis,
            'diagnosis_this_month' => $diagnosisThisMonth,
            'top_penyakit' => $topPenyakit,
            'average_confidence' => round($averageConfidence, 2),
            'high_confidence_count' => Diagnosis::where('tingkat_keyakinan', '>=', 80)->count(),
        ];
    }

    /**
     * Dapatkan rekomendasi gejala berdasarkan area tanaman
     */
    public function getGejalaByArea(): Collection
    {
        return Gejala::active()
            ->orderBy('daerah')
            ->orderBy('gejala')
            ->get()
            ->groupBy('daerah');
    }
}

// app/Filament/Widgets/DiagnosisStatsWidget.php
<?php

namespace App\Filament\Widgets;

use App\Models\Diagnosis;
use App\Models\Penyakit;
use App\Models\Gejala;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DiagnosisStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalDiagnosis = Diagnosis::count();
        $diagnosisThisMonth = Diagnosis::thisMonth()->count();
        $highConfidenceDiagnosis = Diagnosis::where('tingkat_keyakinan', '>=', 80)->count();
        $averageConfidence = Diagnosis::whereNotNull('tingkat_keyakinan')->avg('tingkat_keyakinan');

        return [
            Stat::make('Total Diagnosis', $totalDiagnosis)
                ->description('Semua diagnosis yang tercatat')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('primary'),

            Stat::make('Diagnosis Bulan Ini', $diagnosisThisMonth)
                ->description('Diagnosis dalam 30 hari terakhir')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('success'),

            Stat::make('High Confidence', $highConfidenceDiagnosis)
                ->description('Diagnosis dengan keyakinan ≥80%')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('warning'),

            Stat::make('Rata-rata Keyakinan', round($averageConfidence, 1) . '%')
                ->description('Tingkat keyakinan rata-rata')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('info'),
        ];
    }
}

// app/Filament/Widgets/TopPenyakitChart.php
<?php

namespace App\Filament\Widgets;

use App\Models\Diagnosis;
use Filament\Widgets\ChartWidget;

class TopPenyakitChart extends ChartWidget
{
    protected static ?string $heading = 'Top 10 Penyakit/Hama Terdeteksi';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $topPenyakit = Diagnosis::selectRaw('penyakit_terdeteksi, COUNT(*) as total')
            ->whereNotNull('penyakit_terdeteksi')
            ->groupBy('penyakit_terdeteksi')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->with('penyakit')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Diagnosis',
                    'data' => $topPenyakit->pluck('total')->toArray(),
                    'backgroundColor' => [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0',
                        '#9966FF',
                        '#FF9F40',
                        '#FF6384',
                        '#C9CBCF',
                        '#4BC0C0',
                        '#FF6384'
                    ],
                ],
            ],
            'labels' => $topPenyakit->map(function ($item) {
                return $item->penyakit ? 
                    substr($item->penyakit->nama_penyakit, 0, 30) . '...' : 
                    'Unknown';
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}

// app/Filament/Widgets/DiagnosisPerMonthChart.php
<?php

namespace App\Filament\Widgets;

use App\Models\Diagnosis;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class DiagnosisPerMonthChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Diagnosis per Bulan';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $months = collect();
        $data = collect();

        // Ambil data 12 bulan terakhir
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthName = $month->format('M Y');
            
            $count = Diagnosis::whereYear('tanggal_diagnosis', $month->year)
                ->whereMonth('tanggal_diagnosis', $month->month)
                ->count();

            $months->push($monthName);
            $data->push($count);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Diagnosis',
                    'data' => $data->toArray(),
                    'borderColor' => '#36A2EB',
                    'backgroundColor' => '#36A2EB33',
                    'fill' => true,
                ],
            ],
            'labels' => $months->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}

// app/Filament/Widgets/SystemOverviewWidget.php
<?php

namespace App\Filament\Widgets;

use App\Models\Penyakit;
use App\Models\Gejala;
use App\Models\BasisPengetahuan;
use App\Models\Kontak;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SystemOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalPenyakit = Penyakit::active()->count();
        $totalHama = Penyakit::active()->hama()->count();
        $totalPenyakitOnly = Penyakit::active()->penyakit()->count();
        $totalGejala = Gejala::active()->count();
        $totalBasisPengetahuan = BasisPengetahuan::count();
        $pesanBelumDibaca = Kontak::baru()->count();

        return [
            Stat::make('Total Hama & Penyakit', $totalPenyakit)
                ->description($totalHama . ' Hama, ' . $totalPenyakitOnly . ' Penyakit')
                ->descriptionIcon('heroicon-m-bug-ant')
                ->color('success'),

            Stat::make('Total Gejala', $totalGejala)
                ->description('Gejala dalam database')
                ->descriptionIcon('heroicon-m-eye')
                ->color('info'),

            Stat::make('Basis Pengetahuan', $totalBasisPengetahuan)
                ->description('Relasi gejala-penyakit')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('warning'),

            Stat::make('Pesan Baru', $pesanBelumDibaca)
                ->description('Pesan kontak belum dibaca')
                ->descriptionIcon('heroicon-m-envelope')
                ->color($pesanBelumDibaca > 0 ? 'danger' : 'success'),
        ];
    }
}

// app/Http/Controllers/Api/DiagnosisController.php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ExpertSystemService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DiagnosisController extends Controller
{
    protected ExpertSystemService $expertSystem;

    public function __construct(ExpertSystemService $expertSystem)
    {
        $this->expertSystem = $expertSystem;
    }

    /**
     * Lakukan diagnosis berdasarkan gejala
     */
    public function diagnose(Request $request): JsonResponse
    {
        $request->validate([
            'gejala' => 'required|array|min:1',
            'gejala.*' => 'required|string|exists:gejala,id_gejala',
            'nama_pengguna' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:255',
        ]);

        $result = $this->expertSystem->diagnose(
            $request->gejala,
            auth()->id(),
            $request->nama_pengguna,
            $request->lokasi
        );

        return response()->json($result);
    }

    /**
     * Dapatkan semua gejala berdasarkan area
     */
    public function getGejalaByArea(): JsonResponse
    {
        $gejalaByArea = $this->expertSystem->getGejalaByArea();
        
        return response()->json([
            'success' => true,
            'data' => $gejalaByArea
        ]);
    }

    /**
     * Dapatkan statistik sistem
     */
    public function getStatistics(): JsonResponse
    {
        $stats = $this->expertSystem->getStatistics();
        
        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}