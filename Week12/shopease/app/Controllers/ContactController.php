<?php

namespace App\Controllers;

class ContactController extends BaseController
{
    public function index(): string
    {
        return view('frontend/contact', ['title' => 'Kontak']);
    }

    public function send()
    {
        $rules = [
            'name'    => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
            'email'   => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]'],
            'message' => ['label' => 'Pesan', 'rules' => 'required|min_length[10]|max_length[2000]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Pesan belum disimpan; ini hanya contoh alur validasi
        return redirect()->to('/contact')->with('success', 'Terima kasih, pesan Anda sudah kami terima.');
    }
}
