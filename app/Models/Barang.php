<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = ['nama_barang', 'kategori_barang', 'stok', 'kondisi_barang', 'foto_barang'];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
