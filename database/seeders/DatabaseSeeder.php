<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Buku;
use App\Models\Anggota;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'nama_lengkap' => 'Administrator',
            'username'     => 'admin',
            'password'     => Hash::make('admin123'),
            'role'         => 'admin',
            'status'       => 'aktif',
        ]);

        Anggota::create([
            'id_user' => $admin->id_user,
            'nis'     => '000000',
            'kelas'   => '-',
            'alamat'  => 'Sekolah',
        ]);

        $siswa1 = User::create([
            'nama_lengkap' => 'jeamichell',
            'username'     => 'jeyam',
            'password'     => Hash::make('jeam1022'),
            'role'         => 'siswa',
            'status'       => 'nonaktif',
        ]);

        Anggota::create([
            'id_user' => $siswa1->id_user,
            'nis'     => '123456',
            'kelas'   => 'XII IPA 1',
            'alamat'  => 'Jl. Mawar No. 10, Yogyakarta',
        ]);

        $siswa2 = User::create([
            'nama_lengkap' => 'maheswara',
            'username'     => 'mahes',
            'password'     => Hash::make('mahes0101'),
            'role'         => 'siswa',
            'status'       => 'aktif',
        ]);

        Anggota::create([
            'id_user' => $siswa2->id_user,
            'nis'     => '123457',
            'kelas'   => 'XI IPS 2',
            'alamat'  => 'Jl. Melati No. 5, Yogyakarta',
        ]);

        $buku = [
            [
                'judul_buku'  => 'Laskar Pelangi',
                'pengarang'   => 'Andrea Hirata',
                'penerbit'    => 'Bentang Pustaka',
                'tahun_terbit'=> 2005,
                'kategori'    => 'Novel',
                'stok'        => 5,
            ],
            [
                'judul_buku'  => 'Bumi Manusia',
                'pengarang'   => 'Pramoedya Ananta Toer',
                'penerbit'    => 'Hasta Mitra',
                'tahun_terbit'=> 1980,
                'kategori'    => 'Novel',
                'stok'        => 3,
            ],
            [
                'judul_buku'  => 'Matematika Kelas XII',
                'pengarang'   => 'Sartono Wirodikromo',
                'penerbit'    => 'Erlangga',
                'tahun_terbit'=> 2020,
                'kategori'    => 'Pelajaran',
                'stok'        => 8,
            ],
            [
                'judul_buku'  => 'Fisika Dasar',
                'pengarang'   => 'Halliday & Resnick',
                'penerbit'    => 'Erlangga',
                'tahun_terbit'=> 2019,
                'kategori'    => 'Pelajaran',
                'stok'        => 2,
            ],
            [
                'judul_buku'  => 'Kimia Organik',
                'pengarang'   => 'Fessenden',
                'penerbit'    => 'Binapura Aksara',
                'tahun_terbit'=> 2018,
                'kategori'    => 'Pelajaran',
                'stok'        => 0,
            ],
            [
                'judul_buku'  => 'Sejarah Indonesia Modern',
                'pengarang'   => 'M.C. Ricklefs',
                'penerbit'    => 'Gadjah Mada University Press',
                'tahun_terbit'=> 2017,
                'kategori'    => 'Sejarah',
                'stok'        => 4,
            ],
            [
                'judul_buku'  => 'Atomic Habits',
                'pengarang'   => 'James Clear',
                'penerbit'    => 'Penguin Books',
                'tahun_terbit'=> 2018,
                'kategori'    => 'Pengembangan Diri',
                'stok'        => 6,
            ],
            [
                'judul_buku'  => 'Biologi untuk SMA Kelas XI',
                'pengarang'   => 'Irnaningtyas',
                'penerbit'    => 'Erlangga',
                'tahun_terbit'=> 2021,
                'kategori'    => 'Pelajaran',
                'stok'        => 7,
            ],
        ];

        foreach ($buku as $b) {
            Buku::create($b);
        }
    }
}