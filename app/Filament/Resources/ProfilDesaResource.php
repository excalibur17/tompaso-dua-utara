<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfilDesaResource\Pages;
use App\Models\ProfilDesa;
use Filament\Forms\Components\TextInput; 
use Filament\Forms\Components\Textarea; 
use Filament\Forms\Components\RichEditor; 
use Filament\Forms\Components\Section; 
use Filament\Forms\Components\FileUpload; // WAJIB DIIMPOR
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn; 
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProfilDesaResource extends Resource
{
    protected static ?string $model = ProfilDesa::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office'; 

    // Menghilangkan huruf 's' di menu sidebar dan memastikan label
    protected static ?string $modelLabel = 'Profil Desa';
    protected static ?string $pluralModelLabel = 'Profil Desa'; 

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // 1. INFORMASI DASAR & SEJARAH
                Section::make('Informasi Dasar & Sejarah')
                    ->description('Masukkan data sejarah dan tahun berdiri desa.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('tahun_berdiri')
                            ->label('Tahun Berdiri')
                            ->placeholder('Contoh: 1950')
                            ->numeric()
                            ->maxLength(4)
                            ->required()
                            ->columnSpan(1),
                            
                        RichEditor::make('sejarah_singkat')
                            ->label('Sejarah Singkat Desa')
                            ->required()
                            ->columnSpan(2),
                    ]),

                // 2. VISI & MISI
                Section::make('Visi dan Misi Desa')
                    ->description('Visi biasanya berupa satu kalimat, Misi bisa berupa daftar.')
                    ->schema([
                        Textarea::make('visi')
                            ->label('Visi Desa')
                            ->placeholder('Mewujudkan Desa Tompaso Dua Utara yang Mandiri...')
                            ->rows(3)
                            ->required(),
                            
                        RichEditor::make('misi')
                            ->label('Misi Desa')
                            ->required(),
                    ]),
                
                // 3. FOTO & NAMA PERANGKAT DESA (SINKRONISASI BARU)
                Section::make('Nama & Foto Perangkat Desa')
                    ->description('Isi nama perangkat dan unggah foto. Nama akan ditampilkan di bawah foto di website.')
                    ->columns(3) // Default 3 kolom
                    ->schema([
                        // LEVEL ATAS
                        TextInput::make('nama_hukum_tua')->label('Nama Hukum Tua'),
                        FileUpload::make('foto_hukum_tua')->label('Foto Hukum Tua')
                            ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                        
                        TextInput::make('nama_sekretaris_desa')->label('Nama Sekretaris Desa'),
                        FileUpload::make('foto_sekretaris_desa')->label('Foto Sekretaris Desa')
                            ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                        
                        TextInput::make('nama_bpd')->label('Nama BPD'),
                        FileUpload::make('foto_bpd')->label('Foto BPD')
                            ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                        
                        // KASIE (Dibuat sub-section 2 kolom untuk tata letak)
                        Section::make('KASIE (Kasi Pemerintahan & Kasi Pembangunan)')
                            ->columns(2)
                            ->columnSpanFull()
                            ->schema([
                                TextInput::make('nama_kasie_pemerintahan')->label('Nama Kasie Pemerintahan'),
                                FileUpload::make('foto_kasie_pemerintahan')->label('Foto Kasie Pemerintahan')
                                    ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                                    
                                TextInput::make('nama_kasie_pembangunan')->label('Nama Kasie Pembangunan'),
                                FileUpload::make('foto_kasie_pembangunan')->label('Foto Kasie Pembangunan')
                                    ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                            ]),
                        
                        // KAUR (Dibuat sub-section 2 kolom untuk tata letak)
                        Section::make('KAUR (Kaur Keuangan & Kaur Umum)')
                            ->columns(2)
                            ->columnSpanFull()
                            ->schema([
                                TextInput::make('nama_kaur_keuangan')->label('Nama Kaur Keuangan'),
                                FileUpload::make('foto_kaur_keuangan')->label('Foto Kaur Keuangan')
                                    ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                                    
                                TextInput::make('nama_kaur_umum')->label('Nama Kaur Umum'),
                                FileUpload::make('foto_kaur_umum')->label('Foto Kaur Umum')
                                    ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                            ]),

                        // KEPALA JAGA (Dibuat sub-section 3 kolom)
                        Section::make('Kepala Jaga')
                            ->columns(3)
                            ->columnSpanFull()
                            ->schema([
                                TextInput::make('nama_kepala_jaga_1')->label('Nama Kepala Jaga I'),
                                TextInput::make('nama_kepala_jaga_2')->label('Nama Kepala Jaga II'),
                                TextInput::make('nama_kepala_jaga_3')->label('Nama Kepala Jaga III'),

                                FileUpload::make('foto_kepala_jaga_1')->label('Foto Kepala Jaga I')
                                    ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                                FileUpload::make('foto_kepala_jaga_2')->label('Foto Kepala Jaga II')
                                    ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                                FileUpload::make('foto_kepala_jaga_3')->label('Foto Kepala Jaga III')
                                    ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                            ]),

                        // MEWETENG JAGA (Dibuat sub-section 3 kolom)
                        Section::make('Meweteng Jaga')
                            ->columns(3)
                            ->columnSpanFull()
                            ->schema([
                                TextInput::make('nama_meweteng_jaga_1')->label('Nama Meweteng Jaga I'),
                                TextInput::make('nama_meweteng_jaga_2')->label('Nama Meweteng Jaga II'),
                                TextInput::make('nama_meweteng_jaga_3')->label('Nama Meweteng Jaga III'),
                                
                                FileUpload::make('foto_meweteng_jaga_1')->label('Foto Meweteng Jaga I')
                                    ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                                FileUpload::make('foto_meweteng_jaga_2')->label('Foto Meweteng Jaga II')
                                    ->disk('public')->directory('perangkat-desa')->image()->imageCropAspectRatio('1:1'),
                                FileUpload::make('foto_meweteng_jaga_3')->label('Foto Meweteng Jaga III')
                                    ->disk('public')->directory('perangkat-desa')->image()->imageResizeMode('cover')->imageCropAspectRatio('1:1'),
                            ]),
                    ]),

                // 4. GEOGRAFIS
                Section::make('Data Geografis & Batas Wilayah')
                    ->columns(2)
                    ->schema([
                        // Ketinggian dan Luas
                        TextInput::make('luas_wilayah')
                            ->label('Luas Wilayah (Hektar)')
                            ->numeric()
                            ->placeholder('Contoh: 320'),
                        
                        TextInput::make('ketinggian_mdpl')
                            ->label('Ketinggian (mdpl)')
                            ->numeric()
                            ->placeholder('Contoh: 650'),
                            
                        // Batas Wilayah
                        TextInput::make('batas_wilayah_utara')->label('Batas Utara'),
                        TextInput::make('batas_wilayah_selatan')->label('Batas Selatan'),
                        TextInput::make('batas_wilayah_timur')->label('Batas Timur'),
                        TextInput::make('batas_wilayah_barat')->label('Batas Barat'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tahun_berdiri')->label('Berdiri'),
                TextColumn::make('luas_wilayah')->label('Luas (Ha)'),
                TextColumn::make('visi')->limit(70)->label('Visi Singkat'),
                TextColumn::make('updated_at')->label('Terakhir Diperbarui')->dateTime(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                //
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make(), 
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
            'index' => Pages\ListProfilDesas::route('/'),
            'create' => Pages\CreateProfilDesa::route('/create'),
            'edit' => Pages\EditProfilDesa::route('/{record}/edit'),
        ];
    } 
    
    public static function getModelLabel(): string
    {
        return static::$modelLabel ?? parent::getModelLabel();
    }
    public static function getPluralModelLabel(): string
    {
        return static::$pluralModelLabel ?? parent::getPluralModelLabel();
    }
}
