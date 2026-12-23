<?php

namespace App\Controllers;

use App\Models\AuthModel;

class Auth extends BaseController
{
    public function login()
    {
        return model(AuthModel::class)->currentUser() ? redirect()->to('/admin') : view('login_form');
    }

    public function attempt()
    {
        $rules = [
            'username' => ['label' => 'Username', 'rules' => 'required'],
            'password' => ['label' => 'Password', 'rules' => 'required|max_length[255]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (! model(AuthModel::class)->login($this->request->getPost('username'), $this->request->getPost('password'))) {
            return redirect()->back()->withInput()->with('message_login_error', 'Login Gagal, pastikan username dan password benar!');
        }

        return redirect()->to('/admin');
    }

    public function logout()
    {
        model(AuthModel::class)->logout();

        return redirect()->to('/');
    }
}
