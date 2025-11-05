<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PotensiDesaResource\Pages;
use App\Models\PotensiDesa;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea; // <-- Kita pakai Textarea untuk 'keterangan'
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PotensiDesaResource extends Resource
{
    protected static ?string $model = PotensiDesa::class;

    protected static ?string $navigationIcon = 'heroicon-o-sun';

    protected static ?string $modelLabel = 'Potensi Desa';
    protected static ?string $pluralModelLabel = 'Potensi Desa'; 

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // 1. Jenis Potensi (Sesuai Model)
                Select::make('jenis_potensi')
                    ->label('Kategori Potensi')
                    ->options([
                        'Pertanian' => 'Pertanian (Kopi, Padi, dll.)',
                        'Ekowisata' => 'Ekowisata & Alam',
                        'UMKM' => 'UMKM & Industri Kreatif',
                    ])
                    ->required()
                    ->columnSpanFull(), // Kita buat full-width agar rapi
                
                // 2. Nama Potensi (Diubah dari 'judul' menjadi 'nama_potensi')
                TextInput::make('nama_potensi')
                    ->label('Nama Potensi')
                    ->placeholder('Contoh: Luas Lahan, Aksesibilitas, Produk Unggulan')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                
                // 3. Keterangan (Diubah dari 'deskripsi' menjadi 'keterangan')
                Textarea::make('keterangan')
                    ->label('Keterangan Singkat')
                    ->placeholder('Contoh: ± 128 Hektar (Sawah & Perkebunan)')
                    ->required()
                    ->columnSpanFull(),

                // Kolom 'gambar', 'detail_card', dll. DIHAPUS 
                // karena tidak ada di tabel database 'potensi_desa'

            ])
            ->columns(1); // Kita ubah jadi 1 kolom agar lebih sederhana
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Kolom 'gambar' DIHAPUS
                
                // 1. Nama Potensi (Diubah dari 'judul')
                TextColumn::make('nama_potensi')
                    ->label('Nama Potensi')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                    
                // 2. Jenis Potensi
                TextColumn::make('jenis_potensi')
                    ->label('Kategori')
                    ->sortable(),

                // 3. Keterangan (Opsional, ditambahkan agar mudah dilihat)
                TextColumn::make('keterangan')
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true), // Sembunyikan default
                    
                // 4. Tanggal Dibuat
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_potensi')
                    ->options([
                        'Pertanian' => 'Pertanian',
                        'Ekowisata' => 'Ekowisata',
                        'UMKM' => 'UMKM',
                    ]),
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
            'index' => Pages\ListPotensiDesas::route('/'),
            'create' => Pages\CreatePotensiDesa::route('/create'),
            'edit' => Pages\EditPotensiDesa::route('/{record}/edit'),
        ];
    } 
    
    // Metode ini bisa dihapus jika sudah ada $modelLabel
    // public static function getModelLabel(): string
    // {
    //     return static::$modelLabel ?? parent::getModelLabel();
    // }
}