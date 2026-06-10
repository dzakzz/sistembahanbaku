<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiKeluar extends Model
{
    protected $fillable = [
        'bahan_baku_id',
        'user_id',
        'permintaan_bahan_id',
        'jumlah',
        'tgl_keluar',
        'keterangan',
    ];

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function permintaanBahan()
    {
        return $this->belongsTo(PermintaanBahan::class);
    }

    public function batches()
    {
        return $this->hasMany(TransaksiKeluarBatch::class);
    }

    // add guaded
    protected $guarded = ['id'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at'];
}
