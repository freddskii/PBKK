<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Pemakaian: 'auth' (wajib login) atau 'auth:admin,operator' (role tertentu). */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $userId = session('user_id');
        // Dibaca ulang dari database agar penonaktifan akun langsung berlaku
        $user = $userId ? model(UserModel::class)->find($userId) : null;

        if (! $user || ! $user['is_active']) {
            session()->remove(['user_id', 'role', 'name']);

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($arguments && ! in_array($user['role'], $arguments, true)) {
            return service('response')->setStatusCode(403)->setBody(view('layouts/forbidden'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
