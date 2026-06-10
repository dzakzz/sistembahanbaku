<?php

namespace App\Filament\Resources\TransaksiKeluarResource\Pages;

use App\Filament\Resources\TransaksiKeluarResource;
use App\Services\InventoryService;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Exception;

class CreateTransaksiKeluar extends CreateRecord
{
    protected static string $resource = TransaksiKeluarResource::class;
    protected static bool $canCreateAnother = false;

    protected function handleRecordCreation(array $data): Model
    {
        try {
            $transaksi = InventoryService::deductFifoStock(
                bahanBakuId: $data['bahan_baku_id'],
                jumlah: $data['jumlah'],
                tglKeluar: $data['tgl_keluar'],
                userId: $data['user_id'] ?? auth()->id(),
                keterangan: $data['keterangan'] ?? null,
                permintaanBahanId: $data['permintaan_bahan_id'] ?? null
            );

            return $transaksi;
        } catch (Exception $e) {
            Notification::make()
                ->title('Gagal Memproses Transaksi')
                ->body($e->getMessage())
                ->danger()
                ->send();

            $this->halt();
        }
    }

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
