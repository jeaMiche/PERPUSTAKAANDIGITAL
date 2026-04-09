<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_pinjam'; // sesuai migration: id_pinjam

    protected $fillable = [
        'id_user',      // sesuai migration: id_user (bukan user_id)
        'id_buku',
        'tgl_pinjam',
        'tgl_kembali',
        'durasi',       // jangan lupa durasi
        'status'
    ];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }
}