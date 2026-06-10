<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiKeluarBatch extends Model
{
    //

    protected $fillable = [
        'transaksi_keluar_id',
        'penerimaan_bahan_id',
        'jumlah_diambil',
    ];

    public function transaksiKeluar()
    {
        return $this->belongsTo(TransaksiKeluar::class);
    }

    public function penerimaanBahan()
    {
        return $this->belongsTo(PenerimaanBahan::class);
    }
}
