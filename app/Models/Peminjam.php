<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{
    protected $fillable = ['nama_peminjam', 'kelas', 'jurusan', 'no_hp'];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
