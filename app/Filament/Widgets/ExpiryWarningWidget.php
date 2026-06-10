<?php

namespace App\Filament\Widgets;

use App\Models\PenerimaanBahan;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class ExpiryWarningWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Peringatan Dini Bahan Baku Akan Expired';
    
    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'Admin Gudang', 'Staff QC', 'Pimpinan']);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                PenerimaanBahan::query()
                    ->where('status_qc', 'Lulus')
                    ->where('sisa_stok', '>', 0)
                    ->where('tgl_expired', '<=', now()->addMonths(6)) // Show items expiring in 6 months
                    ->orderBy('tgl_expired', 'asc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('bahanBaku.nama')
                    ->label('Bahan Baku'),
                Tables\Columns\TextColumn::make('no_batch')
                    ->label('No. Batch'),
                Tables\Columns\TextColumn::make('sisa_stok')
                    ->label('Sisa Stok')
                    ->numeric(),
                Tables\Columns\TextColumn::make('satuan')
                    ->label('Satuan'),
                Tables\Columns\TextColumn::make('tgl_expired')
                    ->label('Tgl. Expired')
                    ->date()
                    ->color(fn ($record) => $record->tgl_expired <= now()->addMonths(3) ? 'danger' : 'warning'),
            ]);
    }
}
