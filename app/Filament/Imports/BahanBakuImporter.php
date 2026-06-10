<?php

namespace App\Filament\Imports;

use App\Models\BahanBaku;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class BahanBakuImporter extends Importer
{
    protected static ?string $model = BahanBaku::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('nama')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('satuan')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('deskripsi')
                ->rules(['nullable']),
        ];
    }

    public function resolveRecord(): ?BahanBaku
    {
        return new BahanBaku();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Import bahan baku telah selesai dan ' . number_format($import->successful_rows) . ' ' . str('baris')->plural($import->successful_rows) . ' berhasil diimport.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('baris')->plural($failedRowsCount) . ' gagal diimport.';
        }

        return $body;
    }
}
