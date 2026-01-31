<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RegisterController extends Controller
{
    // Menampilkan form register
    public function showForm()
    {
        return view('pages.auth.register');
    }

    // Proses simpan user baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|max:150',
            'last_name'  => 'required|max:150',
            'username'   => 'required|max:150|unique:users,username',
            'email'      => 'required|email|max:150|unique:users,email',
            'password'   => 'required|min:6',
        ]);

        // Simpan ke database
        User::create([
            'firstname' => $validated['first_name'],
            'lastname'  => $validated['last_name'],
            'username'  => $validated['username'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
        ]);

        return redirect()->route('auth.login')->with('success', 'Akun berhasil dibuat, silakan login!');
    }
}
