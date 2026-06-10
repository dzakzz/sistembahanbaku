<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransaksiKeluarResource\Pages;
use App\Models\TransaksiKeluar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class TransaksiKeluarResource extends Resource
{
    protected static ?string $model = TransaksiKeluar::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-tray';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Transaksi Bahan Keluar';
    protected static ?string $modelLabel = 'Transaksi Bahan Keluar';
    protected static ?string $pluralModelLabel = 'Transaksi Bahan Keluar';

    public static function canViewAny(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang', 'Pimpinan']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang']);
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false; // Audit trail — tidak bisa diedit
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false; // Audit trail — tidak bisa dihapus
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Utama')
                    ->schema([
                        Infolists\Components\TextEntry::make('bahanBaku.nama')->label('Bahan Baku'),
                        Infolists\Components\TextEntry::make('jumlah')->label('Total Jumlah')->badge()->color('danger'),
                        Infolists\Components\TextEntry::make('tgl_keluar')->label('Tanggal Keluar')->date(),
                        Infolists\Components\TextEntry::make('user.name')->label('Dikeluarkan Oleh'),
                        Infolists\Components\TextEntry::make('keterangan')->label('Keterangan'),
                    ])->columns(2),
                Infolists\Components\Section::make('Rincian Pemotongan Batch (FIFO)')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('batches')
                            ->schema([
                                Infolists\Components\TextEntry::make('penerimaanBahan.no_batch')->label('No. Batch'),
                                Infolists\Components\TextEntry::make('penerimaanBahan.tgl_masuk')->label('Tgl Masuk')->date(),
                                Infolists\Components\TextEntry::make('jumlah_diambil')->label('Jumlah Diambil')->badge()->color('warning'),
                            ])
                            ->columns(3)
                            ->label('Riwayat Batch yang Dipakai')
                    ]),
            ]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('bahan_baku_id')
                    ->relationship('bahanBaku', 'nama')
                    ->searchable()
                    ->required()
                    ->label('Bahan Baku'),
                Forms\Components\Hidden::make('user_id')
                    ->default(fn () => auth()->id()),
                Forms\Components\TextInput::make('jumlah')
                    ->required()
                    ->numeric()
                    ->label('Jumlah Keluar (Berdasarkan Satuan)'),
                Forms\Components\DatePicker::make('tgl_keluar')
                    ->required()
                    ->default(now())
                    ->label('Tanggal Keluar'),
                Forms\Components\Textarea::make('keterangan')
                    ->columnSpanFull()
                    ->label('Keterangan / Catatan'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('bahanBaku.nama')
                    ->label('Bahan Baku')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jumlah')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('danger'),
                Tables\Columns\TextColumn::make('tgl_keluar')
                    ->date('d M Y')
                    ->label('Tgl Keluar')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Dikeluarkan Oleh')
                    ->sortable(),
                Tables\Columns\TextColumn::make('permintaan_bahan_id')
                    ->label('Ref Permintaan')
                    ->formatStateUsing(fn ($state) => $state ? "Req #$state" : '-')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('cetak_bukti')
                    ->label('Cetak Bukti')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn (TransaksiKeluar $record): string => route('filament.admin.resources.transaksi-keluars.cetak', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListTransaksiKeluars::route('/'),
            'create' => Pages\CreateTransaksiKeluar::route('/create'),
            'view' => Pages\ViewTransaksiKeluar::route('/{record}'),
        ];
    }
}
