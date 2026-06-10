<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    //

    // add fillable
    protected $fillable = [
        'nama_supplier',
        'alamat',
        'no_telp',
    ];
    // add guaded
    protected $guarded = ['id'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at'];

    public function penerimaanBahans()
    {
        return $this->hasMany(PenerimaanBahan::class);
    }
}
