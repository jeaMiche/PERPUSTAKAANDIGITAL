<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        $buku = Buku::where('stok', '>', 0)->get();
        return view('peminjaman.index', compact('buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku' => 'required|exists:buku,id_buku',
            'durasi'  => 'required|integer|min:1|max:3',
        ]);

        $buku = Buku::findOrFail($request->id_buku);

        // Cek stok masih ada
        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku sudah habis.');
        }

        Peminjaman::create([
            'id_user'     => Auth::id(),
            'id_buku'     => $request->id_buku,
            'tgl_pinjam'  => Carbon::now()->toDateString(),
            'tgl_kembali' => Carbon::now()->addDays((int) $request->durasi)->toDateString(),
            'durasi'      => (int) $request->durasi,
            'status'      => 'dipinjam',
        ]);

        $buku->decrement('stok');

        return redirect()->route('dashboard')->with('success', 'Buku berhasil dipinjam selama ' . $request->durasi . ' hari!');
    }

    public function riwayat()
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('id_user', Auth::id())
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        return view('peminjaman.riwayat', compact('peminjaman'));
    }

    public function kembali($id)
    {
        $peminjaman = Peminjaman::where('id_pinjam', $id)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        if ($peminjaman->status === 'dipinjam') {
            $peminjaman->update([
                'status'      => 'dikembalikan',
                'tgl_kembali' => Carbon::now()->toDateString(),
            ]);

            Buku::where('id_buku', $peminjaman->id_buku)->increment('stok');

            return redirect()->route('peminjaman.riwayat')->with('success', 'Buku berhasil dikembalikan!');
        }

        return back()->with('error', 'Gagal mengembalikan buku.');
    }
}