<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = ['peminjam_id', 'barang_id', 'user_id', 'tanggal_pinjam', 'tanggal_kembali', 'jumlah_pinjam', 'status_peminjaman'];

    protected $dates = ['tanggal_pinjam', 'tanggal_kembali'];

    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
