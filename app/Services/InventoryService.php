<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\PenerimaanBahan;
use App\Models\TransaksiKeluar;
use App\Models\TransaksiKeluarBatch;
use Illuminate\Support\Facades\DB;
use Exception;

class InventoryService
{
    /**
     * Deduct stock using FIFO method based on batches.
     * Creates TransaksiKeluar and TransaksiKeluarBatch records.
     *
     * @param int $bahanBakuId
     * @param int $jumlah
     * @param string $tglKeluar
     * @param int|null $userId
     * @param string|null $keterangan
     * @param int|null $permintaanBahanId
     * @return TransaksiKeluar
     * @throws Exception
     */
    public static function deductFifoStock(
        int $bahanBakuId,
        int $jumlah,
        string $tglKeluar,
        ?int $userId = null,
        ?string $keterangan = null,
        ?int $permintaanBahanId = null
    ): TransaksiKeluar {
        return DB::transaction(function () use (
            $bahanBakuId,
            $jumlah,
            $tglKeluar,
            $userId,
            $keterangan,
            $permintaanBahanId
        ) {
            $bahanBaku = BahanBaku::lockForUpdate()->findOrFail($bahanBakuId);

            if ($bahanBaku->stok < $jumlah) {
                throw new Exception("Stok tidak mencukupi. Sisa stok: {$bahanBaku->stok}");
            }

            // Create TransaksiKeluar record
            $transaksi = TransaksiKeluar::create([
                'bahan_baku_id' => $bahanBakuId,
                'jumlah' => $jumlah,
                'tgl_keluar' => $tglKeluar,
                'user_id' => $userId ?? auth()->id(),
                'keterangan' => $keterangan,
                'permintaan_bahan_id' => $permintaanBahanId,
            ]);

            $remainingNeeded = $jumlah;

            // Get available batches ordered by tgl_masuk (FIFO)
            $batches = PenerimaanBahan::where('bahan_baku_id', $bahanBakuId)
                ->where('status_qc', 'Lulus')
                ->where('sisa_stok', '>', 0)
                ->orderBy('tgl_masuk', 'asc')
                ->orderBy('id', 'asc')
                ->lockForUpdate()
                ->get();

            foreach ($batches as $batch) {
                if ($remainingNeeded <= 0) break;

                $amountToTake = min($batch->sisa_stok, $remainingNeeded);

                // Update batch sisa_stok
                $batch->sisa_stok -= $amountToTake;
                $batch->saveQuietly(); // save without triggering updated event that recalculates main stock

                // Log the batch deduction
                TransaksiKeluarBatch::create([
                    'transaksi_keluar_id' => $transaksi->id,
                    'penerimaan_bahan_id' => $batch->id,
                    'jumlah_diambil' => $amountToTake,
                ]);

                $remainingNeeded -= $amountToTake;
            }

            if ($remainingNeeded > 0) {
                throw new Exception("Gagal melakukan FIFO: Ketidaksesuaian antara total stok utama dan stok pada batch.");
            }

            // Update main stock
            $bahanBaku->stok -= $jumlah;
            $bahanBaku->save();

            return $transaksi;
        });
    }
}
