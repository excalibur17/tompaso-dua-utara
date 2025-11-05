<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DataPendudukResource\Pages;
use App\Models\DataPenduduk;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Get; // Diperlukan untuk Get
use Filament\Forms\Set; // Diperlukan untuk Set

class DataPendudukResource extends Resource
{
    protected static ?string $model = DataPenduduk::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $modelLabel = 'Data Penduduk';
    protected static ?string $pluralModelLabel = 'Data Penduduk';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Dasar')
                    ->columns(3)
                    ->schema([
                        TextInput::make('tahun_data')
                            ->label('Tahun Data')
                            ->required()
                            ->numeric()
                            ->default(date('Y'))
                            ->unique(ignoreRecord: true),

                        TextInput::make('total_penduduk')
                            ->label('Total Populasi (Jiwa)')
                            ->required()
                            ->numeric()
                            ->default(0),

                        TextInput::make('kepala_keluarga')
                            ->label('Total Kepala Keluarga (KK)')
                            ->required()
                            ->numeric()
                            ->default(0),
                    ]),

                Section::make('Komposisi Gender')
                    ->columns(2)
                    ->description('Masukkan jumlah Pria dan Wanita untuk tahun ini.')
                    ->schema([
                        TextInput::make('pria')
                            ->label('Total Pria')
                            ->required()
                            ->numeric()
                            ->default(0),

                        TextInput::make('wanita')
                            ->label('Total Wanita')
                            ->required()
                            ->numeric()
                            ->default(0),
                    ]),

                Section::make('Data Rinci Per Wilayah (Jaga) & Usia')
                    ->description('Data ini digunakan untuk mengisi tabel dan grafik di halaman publik.')
                    ->schema([
                        // Data Jumlah Penduduk Per Jaga
                        Repeater::make('data_rinci.wilayah')
                            ->label('Jumlah Penduduk Desa Tompaso Dua Utara (Per Jaga)')
                            ->addActionLabel('Tambah Jaga/Wilayah')
                            ->columnSpanFull()
                            ->schema([
                                TextInput::make('jaga')
                                    ->label('JAGA')
                                    ->required()
                                    // ⚡️ KOREKSI: Penghitungan nomor Jaga yang benar
                                    ->default(function (Get $get) {
                                        $wilayahData = $get('data_rinci.wilayah');
                                        return is_array($wilayahData) ? count($wilayahData) + 1 : 1;
                                    }),
                                    
                                TextInput::make('jumlah_kk')
                                    ->label('JUMLAH KK')
                                    ->numeric()
                                    ->required()
                                    ->default(0),
                                    
                                TextInput::make('laki_laki')
                                    ->label('LAKI-LAKI')
                                    ->numeric()
                                    ->required()
                                    ->default(0)
                                    ->live()
                                    // ⚡️ KOREKSI FINAL: Logika perhitungan di afterStateUpdated
                                    ->afterStateUpdated(function (Set $set, Get $get) {
                                        $pria = (int)$get('laki_laki');
                                        $wanita = (int)$get('perempuan');
                                        $set('jumlah', $pria + $wanita);
                                    })
                                    ->reactive(),
                                
                                TextInput::make('perempuan')
                                    ->label('PEREMPUAN')
                                    ->numeric()
                                    ->required()
                                    ->default(0)
                                    ->live()
                                    // ⚡️ KOREKSI FINAL: Logika perhitungan di afterStateUpdated
                                    ->afterStateUpdated(function (Set $set, Get $get) {
                                        $pria = (int)$get('laki_laki');
                                        $wanita = (int)$get('perempuan');
                                        $set('jumlah', $pria + $wanita);
                                    })
                                    ->reactive(),
                                
                                TextInput::make('jumlah')
                                    ->label('JUMLAH')
                                    ->numeric()
                                    ->readOnly() // Tidak bisa diisi manual (HANYA HASIL HITUNGAN)
                                    ->default(0)
                                    ->live(), 
                            ])
                            ->columns(5)
                            ->defaultItems(3)
                            ->reorderable(),

                        // Data Komposisi Usia
                        Repeater::make('data_rinci.komposisi_usia')
                            ->label('Komposisi Penduduk Menurut Struktur Usia')
                            ->addActionLabel('Tambah Rentang Usia')
                            ->columnSpanFull()
                            ->schema([
                                TextInput::make('rentang_usia')
                                    ->label('RENTANG USIA')
                                    ->required(),
                                TextInput::make('laki_laki')
                                    ->label('LAKI-LAKI')
                                    ->numeric()
                                    ->required()
                                    ->default(0)
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, Get $get) {
                                        $pria = (int)$get('laki_laki');
                                        $wanita = (int)$get('perempuan');
                                        $set('jumlah', $pria + $wanita);
                                    })
                                    ->reactive(),
                                TextInput::make('perempuan')
                                    ->label('PEREMPUAN')
                                    ->numeric()
                                    ->required()
                                    ->default(0)
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, Get $get) {
                                        $pria = (int)$get('laki_laki');
                                        $wanita = (int)$get('perempuan');
                                        $set('jumlah', $pria + $wanita);
                                    })
                                    ->reactive(),
                                TextInput::make('jumlah')
                                    ->label('JUMLAH')
                                    ->numeric()
                                    ->readOnly()
                                    ->default(0)
                                    ->live(),
                            ])
                            ->columns(4)
                            ->defaultItems(16)
                            ->reorderable(false)
                            ->maxItems(16),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tahun_data')
                    ->label('Tahun')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('total_penduduk')
                    ->label('Total Populasi')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('kepala_keluarga')
                    ->label('Total KK')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('data_rinci.wilayah')
                    ->label('Total Jaga/Wilayah')
                    ->getStateUsing(function ($record): string {
                        if (!is_array($record->data_rinci) || !isset($record->data_rinci['wilayah'])) {
                            return '0 Jaga';
                        }
                        return count($record->data_rinci['wilayah']) . ' Jaga';
                    }),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tahun_data', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('tahun_data')
                    ->label('Filter Tahun')
                    ->options(fn (): array => DataPenduduk::query()->distinct()->pluck('tahun_data', 'tahun_data')->all()),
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
            'index' => Pages\ListDataPenduduks::route('/'),
            'create' => Pages\CreateDataPenduduk::route('/create'),
            'edit' => Pages\EditDataPenduduk::route('/{record}/edit'),
        ];
    }
}