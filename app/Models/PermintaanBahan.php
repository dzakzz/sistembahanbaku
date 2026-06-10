<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanBahan extends Model
{
    //

    protected $fillable = [
        'user_id',
        'bahan_baku_id',
        'jumlah',
        'tgl_permintaan',
        'tgl_dibutuhkan',
        'status',
        'keterangan',
        'diproses_oleh',
        'alasan_penolakan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class);
    }

    public function pemroses()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function transaksiKeluar()
    {
        return $this->hasOne(TransaksiKeluar::class, 'permintaan_bahan_id');
    }

    protected static function booted()
    {
        static::updated(function (PermintaanBahan $permintaan) {
            // Check if status changed to 'Disetujui'
            if ($permintaan->isDirty('status') && $permintaan->status === 'Disetujui') {
                // Ensure we haven't already created a TransaksiKeluar for this request
                $exists = \App\Models\TransaksiKeluar::where('permintaan_bahan_id', $permintaan->id)->exists();
                
                if (!$exists) {
                    try {
                        \App\Services\InventoryService::deductFifoStock(
                            bahanBakuId: $permintaan->bahan_baku_id,
                            jumlah: $permintaan->jumlah,
                            tglKeluar: now()->format('Y-m-d'),
                            userId: auth()->id() ?? $permintaan->diproses_oleh,
                            keterangan: "Persetujuan Permintaan Bahan #" . $permintaan->id,
                            permintaanBahanId: $permintaan->id
                        );
                    } catch (\Exception $e) {
                        // In a real app we might want to fail the transaction or log this
                        throw $e;
                    }
                }
            }
        });
    }
}
