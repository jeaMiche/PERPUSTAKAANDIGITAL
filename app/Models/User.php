<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user'; // ← tambahkan ini

    protected $fillable = [
        'nama_lengkap',
        'username',
        'nis',
        'kelas',
        'alamat',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function anggota()
    {
        return $this->hasOne(Anggota::class, 'id_user', 'id_user');
    }
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}