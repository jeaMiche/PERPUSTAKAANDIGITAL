<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function welcome(Request $request)
    {
        $search = $request->input('search');

        $buku = Buku::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul_buku', 'like', '%' . $search . '%')
                    ->orWhere('pengarang', 'like', '%' . $search . '%');
            });
        })->get();

        $stats = [
            'total_buku'  => Buku::count(),
            'total_stok'  => Buku::sum('stok'),
            'total_siswa' => User::where('role', 'siswa')->count(),
        ];

        return view('welcome', compact('buku', 'stats'));
    }

    public function index(Request $request)
    {
        if (Auth::user()->role == 'admin') {
            $stats = [
                'total_buku'   => Buku::count(),
                'total_stok'   => Buku::sum('stok'),
                'total_siswa'  => User::where('role', 'siswa')->count(),
                'pinjam_aktif' => Peminjaman::where('status', 'dipinjam')->count(),
            ];
            return view('dashboard', compact('stats'));
        }

        $search = $request->input('search');

        $buku = Buku::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul_buku', 'like', '%' . $search . '%')
                    ->orWhere('pengarang', 'like', '%' . $search . '%');
            });
        })->get();

        return view('dashboard', compact('buku'));
    }

    public function statsAnggota()
    {
        $data = User::where('role', 'siswa')
            ->select('id_user', 'nama_lengkap', 'username', 'status', 'created_at')
            ->orderBy('nama_lengkap')
            ->get();

        return view('admin.anggota', compact('data'));
    }

    public function statsBuku()
    {
        $buku = Buku::orderBy('id_buku', 'desc')->get();

        return view('buku.index', compact('buku'));
    }

    public function statsPinjaman()
    {
        $data = Peminjaman::with([
            'user:id_user,nama_lengkap,username',  // ganti 'siswa' -> 'user'
            'buku:id_buku,judul_buku',
        ])
            ->where('status', 'dipinjam')
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        $riwayat = Peminjaman::with([
            'user:id_user,nama_lengkap,username',  // ganti 'siswa' -> 'user'
            'buku:id_buku,judul_buku',
        ])
            ->where('status', 'dikembalikan')
            ->orderBy('updated_at', 'desc')
            ->get();

        $userList = User::where('role', 'siswa')->orderBy('nama_lengkap')->get(); // ganti $siswaList -> $userList
        $bukuList = Buku::where('stok', '>', 0)->orderBy('judul_buku')->get();

        return view('admin.pinjaman-aktif', compact('data', 'riwayat', 'userList', 'bukuList'));
    }

    public function statsStok()
    {
        $buku = Buku::select('id_buku', 'judul_buku', 'pengarang', 'stok')
            ->orderBy('stok', 'asc')
            ->get();

        return view('admin.stok-buku', compact('buku'));
    }

    public function exportPdf()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $peminjaman = Peminjaman::with(['buku', 'user'])  // ganti 'anggota', 'anggota.user' -> 'user'
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        $pdf = Pdf::loadView('peminjaman.pdf', compact('peminjaman'));

        return $pdf->download('riwayat-peminjaman.pdf');
    }
}