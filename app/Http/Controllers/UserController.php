<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * 
     */
    public function index()
    {
        $data = User::where('role', 'siswa')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.anggota', compact('data'));
    }
    public function create()
    {
        return view('admin.create-anggota');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'nis' => ['required', 'string'],
            'kelas' => ['required', 'string'],
            'alamat' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'username.unique' => 'Username ini sudah dipakai, cari yang lain ya!',
            'password.min' => 'Password minimal harus 8 karakter.',
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
            'status' => 'aktif',
        ]);

        return redirect()->route('admin.anggota')
            ->with('success', 'Anggota ' . $request->nama_lengkap . ' berhasil didaftarkan!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username,' . $id . ',id_user'],
            'nis' => ['required', 'string'],
            'kelas' => ['required', 'string'],
            'alamat' => ['required', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->nama_lengkap = $request->nama_lengkap;
        $user->username = $request->username;
        $user->nis = $request->nis;
        $user->kelas = $request->kelas;
        $user->alamat = $request->alamat;
        $user->status = $request->status;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.anggota')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.anggota')->with('success', 'Anggota berhasil dihapus.');
    }
}