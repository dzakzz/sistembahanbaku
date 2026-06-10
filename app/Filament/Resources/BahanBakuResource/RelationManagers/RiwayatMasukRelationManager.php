<?php

namespace App\Filament\Resources\BahanBakuResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RiwayatMasukRelationManager extends RelationManager
{
    protected static string $relationship = 'penerimaanBahans';

    protected static ?string $title = 'Riwayat Masuk';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('no_batch')
            ->columns([
                Tables\Columns\TextColumn::make('no_batch')
                    ->label('No. Batch')
                    ->searchable()
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('supplier.nama_supplier')
                    ->label('Supplier')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_masuk')
                    ->label('Tgl Masuk')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_expired')
                    ->label('Tgl Expired')
                    ->date('d M Y')
                    ->sortable()
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah Masuk')
                    ->numeric()
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('sisa_stok')
                    ->label('Sisa Stok Batch')
                    ->numeric()
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'info' : 'gray'),
                Tables\Columns\TextColumn::make('satuan')
                    ->label('Satuan')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('status_qc')
                    ->label('Status QC')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending'  => 'warning',
                        'Lulus'    => 'success',
                        'Ditolak'  => 'danger',
                        default    => 'gray',
                    }),
                Tables\Columns\TextColumn::make('catatan_kondisi_fisik')
                    ->label('Catatan Kondisi')
                    ->limit(40)
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tgl_masuk', 'desc')
            ->filters([])
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }
}
