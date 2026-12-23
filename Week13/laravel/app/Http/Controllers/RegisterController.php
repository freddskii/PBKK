<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('register');
    }

    public function store(Request $request): RedirectResponse
    {
        // Jika gagal, Laravel otomatis kembali ke form beserta error dan input lama.
        $data = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password',
        ]);

        // Password di-hash otomatis oleh cast 'hashed' pada model User.
        User::create([
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        return redirect()->route('register')->with(
            'register_success',
            'Selamat, Anda telah resmi menjadi pengangguran, silakan cek email untuk aktivasi :P'
        );
    }
}
