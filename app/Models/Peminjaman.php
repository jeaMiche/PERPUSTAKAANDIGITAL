<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_user',      // Diubah dari id_anggota ke id_user
        'id_buku',
        'tgl_pinjam',
        'tgl_kembali',
        'status',
    ];

    /**
     * Relasi ke User (sebagai peminjam)
     */
    public function user()
    {
        // Parameter: (Model, foreign_key, owner_key)
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi ke Buku
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }
}