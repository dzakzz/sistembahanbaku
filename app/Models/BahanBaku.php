<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class BahanBaku extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\BahanBakuFactory> */
    use HasFactory, InteractsWithMedia;

    protected $table = 'bahan_bakus';

    protected $fillable = [
        'kode_bahan',
        'nama',
        'satuan',
        'stok',
        'deskripsi',
    ];

    protected $guarded = ['id'];

    protected $hidden = ['created_at', 'updated_at'];

    protected $casts = [
        'stok' => 'integer',
    ];

    public function registerMediaConversions(?Media $media = null): void
    {
        $this
            ->addMediaConversion('preview')
            ->fit(Fit::Contain, 300, 300)
            ->nonQueued();
    }

    public function penerimaanBahans()
    {
        return $this->hasMany(PenerimaanBahan::class);
    }

    public function permintaanBahans()
    {
        return $this->hasMany(PermintaanBahan::class);
    }

    public function transaksiKeluars()
    {
        return $this->hasMany(TransaksiKeluar::class);
    }
}
