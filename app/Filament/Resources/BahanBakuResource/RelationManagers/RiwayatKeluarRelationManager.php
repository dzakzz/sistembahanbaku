<?php

namespace App\Filament\Resources\BahanBakuResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RiwayatKeluarRelationManager extends RelationManager
{
    protected static string $relationship = 'transaksiKeluars';

    protected static ?string $title = 'Riwayat Keluar';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('tgl_keluar')
                    ->label('Tgl Keluar')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah Keluar')
                    ->numeric()
                    ->badge()
                    ->color('danger'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Dikeluarkan Oleh')
                    ->sortable(),
                Tables\Columns\TextColumn::make('permintaan_bahan_id')
                    ->label('Ref. Permintaan')
                    ->formatStateUsing(fn ($state) => $state ? "Req #{$state}" : '-')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(50)
                    ->placeholder('-')
                    ->wrap(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dicatat Pada')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('tgl_keluar', 'desc')
            ->filters([])
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }
}
