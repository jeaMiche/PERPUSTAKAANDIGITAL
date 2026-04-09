<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $buku = Buku::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul_buku', 'like', '%' . $search . '%')
                  ->orWhere('pengarang', 'like', '%' . $search . '%');
            });
        })->orderBy('id_buku', 'desc')->get();

        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_buku'  => 'required|max:150',
            'pengarang'   => 'required|max:100',
            'penerbit'    => 'required|max:100',
            'tahun_terbit'=> 'required|digits:4|integer|min:1901|max:' . (date('Y') + 1),
            'kategori'    => 'required|max:50',
            'stok'        => 'required|numeric|min:0',
        ]);

        Buku::create($request->only([
            'judul_buku', 'pengarang', 'penerbit', 'tahun_terbit', 'kategori', 'stok'
        ]));

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function show(Buku $buku)
    {
        //
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul_buku'  => 'required|max:150',
            'pengarang'   => 'required|max:100',
            'penerbit'    => 'required|max:100',
            'tahun_terbit'=> 'required|digits:4|integer|min:1901|max:' . (date('Y') + 1),
            'kategori'    => 'required|max:50',
            'stok'        => 'required|numeric|min:0',
        ]);

        $buku->update($request->only([
            'judul_buku', 'pengarang', 'penerbit', 'tahun_terbit', 'kategori', 'stok'
        ]));

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate!');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}