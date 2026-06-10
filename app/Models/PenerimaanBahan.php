<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaanBahan extends Model
{
    //

    // add fillable
    protected $fillable = [
        'supplier_id',
        'bahan_baku_id',
        'no_batch',
        'tgl_masuk',
        'tgl_expired',
        'jumlah',
        'sisa_stok',
        'satuan',
        'status_qc',
        'catatan_kondisi_fisik',
    ];
    // add guaded
    protected $guarded = ['id'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class);
    }

    public function transaksiKeluarBatches()
    {
        return $this->hasMany(TransaksiKeluarBatch::class);
    }

    protected static function booted()
    {
        static::creating(function (PenerimaanBahan $penerimaan) {
            if ($penerimaan->status_qc === 'Lulus') {
                $penerimaan->sisa_stok = $penerimaan->jumlah;
            } else {
                $penerimaan->sisa_stok = 0;
            }
        });

        static::created(function (PenerimaanBahan $penerimaan) {
            if ($penerimaan->status_qc === 'Lulus') {
                $bahanBaku = $penerimaan->bahanBaku;
                if ($bahanBaku) {
                    $bahanBaku->stok += $penerimaan->jumlah;
                    $bahanBaku->save();
                }
            }
        });

        static::updating(function (PenerimaanBahan $penerimaan) {
            $oldStatus = $penerimaan->getOriginal('status_qc');
            $newStatus = $penerimaan->status_qc;
            $oldJumlah = $penerimaan->getOriginal('jumlah');
            $newJumlah = $penerimaan->jumlah;
            $oldBahanBakuId = $penerimaan->getOriginal('bahan_baku_id');
            $newBahanBakuId = $penerimaan->bahan_baku_id;
            $oldSisaStok = $penerimaan->getOriginal('sisa_stok');

            // Handle status change or quantity change
            if ($oldStatus === 'Lulus' && $newStatus === 'Lulus') {
                if ($oldBahanBakuId === $newBahanBakuId) {
                    $diff = $newJumlah - $oldJumlah;
                    if ($diff != 0) {
                        $penerimaan->sisa_stok += $diff;
                        $bahanBaku = $penerimaan->bahanBaku;
                        if ($bahanBaku) {
                            $bahanBaku->stok += $diff;
                            $bahanBaku->save();
                        }
                    }
                } else {
                    // Material changed
                    $oldBahanBaku = BahanBaku::find($oldBahanBakuId);
                    if ($oldBahanBaku) {
                        $oldBahanBaku->stok -= $oldSisaStok;
                        $oldBahanBaku->save();
                    }
                    
                    $penerimaan->sisa_stok = $newJumlah;
                    $newBahanBaku = BahanBaku::find($newBahanBakuId);
                    if ($newBahanBaku) {
                        $newBahanBaku->stok += $newJumlah;
                        $newBahanBaku->save();
                    }
                }
            } elseif ($oldStatus !== 'Lulus' && $newStatus === 'Lulus') {
                $penerimaan->sisa_stok = $newJumlah;
                $bahanBaku = BahanBaku::find($newBahanBakuId);
                if ($bahanBaku) {
                    $bahanBaku->stok += $newJumlah;
                    $bahanBaku->save();
                }
            } elseif ($oldStatus === 'Lulus' && $newStatus !== 'Lulus') {
                $bahanBaku = BahanBaku::find($oldBahanBakuId);
                if ($bahanBaku) {
                    $bahanBaku->stok -= $oldSisaStok;
                    $bahanBaku->save();
                }
                $penerimaan->sisa_stok = 0;
            }
        });

        static::deleted(function (PenerimaanBahan $penerimaan) {
            if ($penerimaan->status_qc === 'Lulus') {
                $bahanBaku = $penerimaan->bahanBaku;
                if ($bahanBaku) {
                    $bahanBaku->stok -= $penerimaan->sisa_stok;
                    $bahanBaku->save();
                }
            }
        });
    }
}
