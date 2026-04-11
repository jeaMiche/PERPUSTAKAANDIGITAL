<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        // Ganti 'anggota.user' menjadi 'user'
        $data = Peminjaman::with(['user', 'buku'])
            ->where('status', 'dipinjam')
            ->orderBy('tgl_kembali')
            ->get();

        $riwayat = Peminjaman::with(['user', 'buku'])
            ->where('status', 'dikembalikan')
            ->orderBy('updated_at', 'desc')
            ->get();

        $userList = User::where('role', 'siswa')->orderBy('nama_lengkap')->get();
        $bukuList = Buku::where('stok', '>', 0)->orderBy('judul_buku')->get();

        return view('admin.pinjaman', compact('data', 'riwayat', 'userList', 'bukuList'));
    

    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku' => ['required', 'exists:buku,id_buku'],
            'durasi' => ['nullable', 'integer', 'min:1', 'max:3'],
        ]);

        if ($request->filled('durasi')) {
            // Dashboard Siswa
            $tglPinjam = now()->toDateString();
            $tglKembali = now()->addDays((int) $request->durasi)->toDateString();
            $idUser = Auth::id(); // Langsung ambil ID user yang login
        } else {
            // Form Admin
            $request->validate([
                'id_user' => ['required', 'exists:users,id_user'], // Ganti id_anggota ke id_user
                'tgl_pinjam' => ['required', 'date'],
                'tgl_kembali' => ['required', 'date', 'after:tgl_pinjam'],
            ]);
            $tglPinjam = $request->tgl_pinjam;
            $tglKembali = $request->tgl_kembali;
            $idUser = $request->id_user;
        }

        Peminjaman::create([
            'id_user' => $idUser, // Gunakan id_user
            'id_buku' => $request->id_buku,
            'tgl_pinjam' => $tglPinjam,
            'tgl_kembali' => $tglKembali,
            'status' => 'dipinjam',
        ]);

        Buku::where('id_buku', $request->id_buku)->decrement('stok');

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.pinjaman')->with('success', 'Peminjaman berhasil ditambahkan!');
        }

        return redirect()->route('peminjaman.riwayat')->with('success', 'Buku berhasil dipinjam!');
    }

    public function riwayat()
    {
        // Langsung filter berdasarkan id_user yang sedang login
        $peminjaman = Peminjaman::with('buku')
            ->where('id_user', Auth::id())
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        $daftarBuku = Buku::where('stok', '>', 0)->get();

        return view('peminjaman.riwayat', compact('peminjaman', 'daftarBuku'));
    }

    public function kembali($id)
    {
        // Cek peminjaman berdasarkan id_user langsung
        $peminjaman = Peminjaman::where('id_peminjaman', $id)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        if ($peminjaman->status === 'dipinjam') {
            $peminjaman->update([
                'status' => 'dikembalikan',
                'tgl_kembali' => Carbon::now()->toDateString(),
            ]);

            Buku::where('id_buku', $peminjaman->id_buku)->increment('stok');

            return redirect()->route('peminjaman.riwayat')->with('success', 'Buku berhasil dikembalikan!');
        }

        return back()->with('error', 'Gagal mengembalikan buku.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_user' => ['required'], // Ganti id_anggota ke id_user
            'id_buku' => ['required'],
            'tgl_pinjam' => ['required', 'date'],
            'tgl_kembali' => ['required', 'date'],
            'status' => ['required', 'in:dipinjam,dikembalikan'],
        ]);

        $pinjaman = Peminjaman::where('id_peminjaman', $id)->firstOrFail();

        if ($pinjaman->status === 'dipinjam' && $request->status === 'dikembalikan') {
            Buku::where('id_buku', $pinjaman->id_buku)->increment('stok');
        }

        if ($pinjaman->status === 'dikembalikan' && $request->status === 'dipinjam') {
            Buku::where('id_buku', $pinjaman->id_buku)->decrement('stok');
        }

        $pinjaman->update($request->only(['id_user', 'id_buku', 'tgl_pinjam', 'tgl_kembali', 'status']));

        return redirect()->route('admin.pinjaman')->with('success', 'Peminjaman berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pinjaman = Peminjaman::where('id_peminjaman', $id)->firstOrFail();

        if ($pinjaman->status === 'dipinjam') {
            Buku::where('id_buku', $pinjaman->id_buku)->increment('stok');
        }

        $pinjaman->delete();

        return redirect()->route('admin.pinjaman')->with('success', 'Data peminjaman dihapus.');
    }

    public function exportPdf()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        // Ganti 'anggota' menjadi 'user'
        $peminjaman = Peminjaman::with(['buku', 'user'])
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        $pdf = Pdf::loadView('peminjaman.pdf', compact('peminjaman'));

        return $pdf->download('riwayat-peminjaman.pdf');
    }
}