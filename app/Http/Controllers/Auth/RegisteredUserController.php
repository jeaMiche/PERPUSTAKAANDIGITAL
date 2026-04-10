<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Anggota; 
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username'     => ['required', 'string', 'max:50', 'unique:users,username'], 
            'nis'          => ['nullable', 'string', 'max:20', 'unique:anggota,nis'],
            'kelas'        => ['nullable', 'string', 'max:20'],
            'alamat'       => ['nullable', 'string', 'max:500'],
            'role'         => ['required', 'in:siswa,admin'],
            'password'     => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'password'     => Hash::make($request->password),
            'role'         => $request->role,
            'status'       => 'aktif',
        ]);

        Anggota::create([
            'id_user' => $user->id_user,
            'nis'     => $request->nis,
            'kelas'   => $request->kelas,
            'alamat'  => $request->alamat,
        ]);

        event(new Registered($user));

        return redirect(route('login'))->with('status', 'Registrasi berhasil! Silakan login.');
    }
}