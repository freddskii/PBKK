<?php

namespace App\Controllers;

use App\Models\UserModel;

class AccountController extends BaseController
{
    public function index(): string
    {
        return view('auth/account', ['title' => 'Akun', 'user' => model(UserModel::class)->find(session('user_id'))]);
    }
}
