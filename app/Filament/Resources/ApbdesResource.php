<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApbdesResource\Pages;
use App\Models\Apbdes;
use Filament\Forms\Components\TextInput; 
use Filament\Forms\Components\Section; 
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ApbdesResource extends Resource
{
    protected static ?string $model = Apbdes::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar'; 

    // Menghilangkan huruf 's' di menu sidebar
    protected static ?string $modelLabel = 'APBDes';
    protected static ?string $pluralModelLabel = 'APBDes'; 

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Anggaran')
                    ->description('Masukkan data ringkasan pendapatan dan belanja untuk tahun anggaran ini.')
                    ->columns(3)
                    ->schema([
                        // Tahun Anggaran
                        TextInput::make('tahun_anggaran')
                            ->label('Tahun Anggaran')
                            ->required()
                            ->numeric()
                            ->default(date('Y'))
                            ->unique(ignoreRecord: true),
                        
                        // Total Anggaran
                        TextInput::make('total_pendapatan')
                            ->label('Total Pendapatan (Rp)')
                            ->numeric()
                            ->required(),
                            
                        TextInput::make('total_belanja')
                            ->label('Total Belanja (Rp)')
                            ->numeric()
                            ->required(),
                    ]),
                
                Section::make('Rincian Pendapatan Transfer (Kode 4.2)')
                    ->description('Masukkan nilai total Pendapatan Transfer dan rinciannya.')
                    ->columns(2)
                    ->schema([
                        // FIELD BARU: Total Pendapatan Transfer
                        TextInput::make('total_pendapatan_transfer')
                            ->label('Total Pendapatan Transfer (4.2)')
                            ->numeric()
                            ->columnSpanFull() // Mengambil lebar penuh (1 kolom)
                            ->required(),

                        // Rincian Transfer (Kompilasi)
                        TextInput::make('sumber_dana_desa')
                            ->label('Dana Desa (DD)')
                            ->numeric(),
                            
                        TextInput::make('sumber_add')
                            ->label('Alokasi Dana Desa (ADD)')
                            ->numeric(),
                            
                        TextInput::make('sumber_bantuan_lain')
                            ->label('Bantuan Keuangan Lain')
                            ->numeric(),
                        
                        // Placeholder kini tidak dibutuhkan karena jumlah field genap
                        // TextInput::make('placeholder_transfer_1') 
                        //     ->label(' ')
                        //     ->dehydrated(false)
                        //     ->disabled()
                        //     ->hidden(), 
                    ]),
                
                Section::make('Pendapatan Lain-lain (Kode 4.3)')
                    ->description('Rincian Pendapatan Asli Desa (PAD) dan pendapatan lain-lain yang sah.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('sumber_pad')
                            ->label('Pendapatan Asli Desa (PAD)')
                            ->numeric(),
                        
                        // Kolom kosong untuk menjaga tata letak 2 kolom
                        TextInput::make('placeholder_lain_1') 
                            ->label(' ')
                            ->dehydrated(false)
                            ->disabled()
                            ->hidden(),
                    ]),
                
                Section::make('Rincian Belanja (Kode 5)')
                    ->description('Rincian Belanja Pegawai, Barang/Jasa, Modal, dan Tidak Terduga.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('belanja_pegawai') 
                            ->label('Belanja Pegawai (5.1)')
                            ->numeric(),
                            
                        TextInput::make('belanja_barang_jasa') 
                            ->label('Belanja Barang dan Jasa (5.2)')
                            ->numeric(),
                            
                        TextInput::make('belanja_modal') 
                            ->label('Belanja Modal (5.3)')
                            ->numeric(),
                            
                        TextInput::make('belanja_tidak_terduga') 
                            ->label('Belanja Tidak Terduga (5.4)')
                            ->numeric(),
                    ]),

                Section::make('Rincian Pembiayaan (Kode 6)') 
                    ->description('Rincian Penerimaan Pembiayaan (SILPA) dan Pengeluaran Pembiayaan (Penyertaan Modal).')
                    ->columns(2)
                    ->schema([
                        TextInput::make('silpa')
                            ->label('SILPA Tahun Sebelumnya (6.1.1)')
                            ->numeric(),

                        TextInput::make('penyertaan_modal_desa') 
                            ->label('Penyertaan Modal Desa (6.2.2)')
                            ->numeric(),
                    ]),

                Section::make('Perhitungan Hasil Akhir')
                    ->columns(2)
                    ->schema([
                        TextInput::make('surplus_defisit')
                            ->label('Surplus / Defisit (Rp)')
                            ->numeric(),
                            
                        TextInput::make('sisa_lebih_pembiayaan') 
                            ->label('Sisa Lebih Pembiayaan (Rp)')
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tahun_anggaran')
                    ->label('Tahun')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('total_pendapatan')
                    ->label('Pendapatan')
                    ->money('IDR')
                    ->sortable(),
                
                TextColumn::make('total_belanja')
                    ->label('Belanja')
                    ->money('IDR')
                    ->sortable(),
                
                TextColumn::make('silpa')
                    ->label('SILPA')
                    ->money('IDR')
                    ->sortable(),
            ])
            ->defaultSort('tahun_anggaran', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('tahun_anggaran')
                    ->options(Apbdes::pluck('tahun_anggaran', 'tahun_anggaran')->toArray()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListApbdes::route('/'),
            'create' => Pages\CreateApbdes::route('/create'),
            'edit' => Pages\EditApbdes::route('/{record}/edit'),
        ];
    } 
    public static function getModelLabel(): string {
        return static::$modelLabel ?? parent::getModelLabel();
    }
    public static function getPluralModelLabel(): string {
        return static::$pluralModelLabel ?? parent::getPluralModelLabel();
    }
}
