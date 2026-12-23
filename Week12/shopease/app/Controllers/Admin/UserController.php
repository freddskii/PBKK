<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class UserController extends BaseController
{
    public function index(): string
    {
        $q     = trim((string) $this->request->getGet('q'));
        $users = model(UserModel::class);
        if ($q !== '') {
            $users->groupStart()->like('name', $q)->orLike('email', $q)->groupEnd();
        }

        return view('admin/users', ['users' => $users->orderBy('id')->paginate(10), 'pager' => $users->pager, 'q' => $q]);
    }

    public function toggle(int $id)
    {
        $user = model(UserModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
        if ($id === (int) session('user_id')) {
            return redirect()->back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }
        model(UserModel::class)->update($id, ['is_active' => $user['is_active'] ? 0 : 1]);

        return redirect()->back()->with('success', 'Status akun diperbarui.');
    }
}
