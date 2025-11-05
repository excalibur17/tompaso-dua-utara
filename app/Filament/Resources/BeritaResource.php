<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BeritaResource\Pages;
use App\Models\Berita;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput; 
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Set; // <--- PERBAIKAN 1: Menambahkan use statement untuk Forms\Set
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder; // <--- PERBAIKAN 2: Menambahkan use statement untuk Builder

class BeritaResource extends Resource
{
    protected static ?string $model = Berita::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    // Menghilangkan huruf 's' di menu sidebar (Pluralization Fix)
    protected static ?string $modelLabel = 'Berita';
    protected static ?string $pluralModelLabel = 'Berita'; 

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // 1. Judul Berita
                TextInput::make('judul')
                    ->required()
                    ->maxLength(255)
                    ->live(debounce: '1s') // Memperbarui slug secara real-time
                    // Menggunakan 'Set' yang baru diimpor
                    ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', \Illuminate\Support\Str::slug($state)) : null),
                
                // 2. Slug (URL)
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->disabled() 
                    ->dehydrated(),
                
                // 3. Ringkasan (Untuk halaman index/list)
                Textarea::make('ringkasan')
                    ->rows(3)
                    ->maxLength(500)
                    ->required()
                    ->columnSpanFull(),
                
                // 4. Gambar Utama
                FileUpload::make('gambar_utama')
                    ->label('Gambar Utama Berita')
                    ->image()
                    ->disk('public')
                    ->directory('berita-photos')
                    ->required()
                    ->columnSpanFull(),
                
                // 5. Konten Utama
                RichEditor::make('konten')
                    ->label('Isi Konten Berita')
                    ->required()
                    ->columnSpanFull(),
                
                // 6. Penulis dan Tanggal (Data Otomatis/Default)
                TextInput::make('penulis')
                    ->default('Admin Tompaso')
                    ->disabled()
                    ->columnSpan(1),
                    
                TextInput::make('dilihat_count')
                    ->label('Jumlah Dilihat')
                    ->default(0)
                    ->disabled()
                    ->columnSpan(1),

            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 1. Gambar
                ImageColumn::make('gambar_utama')
                    ->label('Gambar')
                    ->square()
                    ->width(50), 
                    
                // 2. Judul
                TextColumn::make('judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                    
                // 3. Penulis
                TextColumn::make('penulis')
                    ->searchable(),
                    
                // 4. Tanggal Publikasi
                TextColumn::make('tanggal_publikasi')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                    
                // 5. Dilihat
                TextColumn::make('dilihat_count')
                    ->label('Dilihat')
                    ->sortable(),
            ])
            ->filters([
                // Contoh Filter: Menggunakan Builder yang baru diimpor
                Tables\Filters\Filter::make('published')
                    ->query(fn (Builder $query) => $query->whereNotNull('tanggal_publikasi')),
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
            'index' => Pages\ListBeritas::route('/'),
            'create' => Pages\CreateBerita::route('/create'),
            'edit' => Pages\EditBerita::route('/{record}/edit'),
        ];
    } 
    
    // Metode ini tidak perlu diubah, tapi saya sertakan untuk kelengkapan
    public static function getModelLabel(): string
    {
        return static::$modelLabel ?? parent::getModelLabel();
    }
}