<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{
    protected $table = 'peralatan';

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'kategori',
        'stok',
        'kondisi',
    ];

    public function transaksiPeminjaman()
    {
        return $this->hasMany(TransaksiPeminjaman::class, 'peralatan_id');
    }
}
