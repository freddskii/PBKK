<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\UserModel;

/** Admin only: users (FR-005/007), event categories, audit log. */
class AdminController extends BaseController
{
    public function users()
    {
        return view('admin/users', [
            'users' => db_connect()->table('users u')->select('u.*, r.role_name')->join('roles r', 'r.id = u.role_id')->orderBy('u.id')->get()->getResultArray(),
            'roles' => db_connect()->table('roles')->get()->getResultArray(),
        ]);
    }

    public function saveUser()
    {
        $id    = (int) $this->request->getPost('id');
        $rules = [
            'name'    => 'required|min_length[3]|max_length[100]',
            'email'   => 'required|valid_email|max_length[150]|is_unique[users.email,id,' . $id . ']',
            'phone'   => 'permit_empty|max_length[30]',
            'role_id' => 'required|in_list[1,2,3,4]',
            'status'  => 'required|in_list[active,inactive]',
            'password' => ($id ? 'permit_empty' : 'required') . '|min_length[8]|max_length[72]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->request->getPost(['name', 'email', 'phone', 'role_id', 'status']);
        $data['phone'] = $data['phone'] ?: null;
        if ($id === user_id() && ($data['status'] !== 'active' || (int) $data['role_id'] !== 1)) {
            return redirect()->back()->with('error', 'You cannot deactivate or demote your own account.');
        }
        if ($pw = (string) $this->request->getPost('password')) {
            $data['password'] = password_hash($pw, PASSWORD_DEFAULT);
        }
        $m = new UserModel();
        $id ? $m->update($id, $data) : $m->insert($data);
        log_activity($id ? 'user.update' : 'user.create', $data['email'] . " ({$data['status']})");

        return redirect()->back()->with('success', 'User saved.');
    }

    public function categories()
    {
        return view('admin/categories', ['cats' => (new EventCategoryModel())->orderBy('id')->findAll()]);
    }

    public function saveCategory()
    {
        $id = (int) $this->request->getPost('id');
        if (! $this->validate(['category_name' => 'required|max_length[80]|is_unique[event_categories.category_name,id,' . $id . ']', 'description' => 'permit_empty|max_length[200]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = ['category_name' => $this->request->getPost('category_name'), 'description' => $this->request->getPost('description') ?: null];
        $m = new EventCategoryModel();
        $id ? $m->update($id, $data) : $m->insert($data);
        log_activity('category.save', $data['category_name']);

        return redirect()->back()->with('success', 'Category saved.');
    }

    public function logs()
    {
        return view('admin/logs', ['logs' => db_connect()->query('SELECT TOP 200 l.*, u.name FROM activity_logs l LEFT JOIN users u ON u.id = l.user_id ORDER BY l.id DESC')->getResultArray()]);
    }
}
