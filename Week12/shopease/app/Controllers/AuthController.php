<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function register(): string
    {
        return view('auth/register');
    }

    public function store()
    {
        $rules = [
            'name'             => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'email'            => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]|is_unique[users.email]'],
            'password'         => ['label' => 'Password', 'rules' => 'required|min_length[8]|max_length[72]|regex_match[/^(?=.*[A-Za-z])(?=.*\d)/]',
                'errors' => ['regex_match' => 'Password harus mengandung huruf dan angka.']],
            'password_confirm' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model(UserModel::class)->insert([
            'name'          => trim($this->request->getPost('name')),
            'email'         => strtolower($this->request->getPost('email')),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'customer', // role tidak pernah diambil dari input
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function login(): string
    {
        return view('auth/login');
    }

    public function attempt()
    {
        $email = strtolower((string) $this->request->getPost('email'));
        $user  = model(UserModel::class)->where('email', $email)->first();

        // Pesan sama untuk semua kegagalan agar keberadaan email tidak bocor
        if (! $user || ! $user['is_active'] || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->regenerate(true);
        session()->set(['user_id' => (int) $user['id'], 'role' => $user['role'], 'name' => $user['name']]);

        $home = ['admin' => '/admin', 'operator' => '/admin/orders', 'customer' => '/'][$user['role']];

        return redirect()->to($home)->with('success', 'Selamat datang, ' . $user['name'] . '.');
    }

    public function logout()
    {
        session()->remove(['user_id', 'role', 'name']);
        session()->regenerate(true);

        return redirect()->to('/')->with('success', 'Anda telah logout.');
    }
}
