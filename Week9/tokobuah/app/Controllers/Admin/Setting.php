<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AuthModel;

class Setting extends BaseController
{
    public function index(): string
    {
        return view('admin/setting_upload_avatar', ['user' => model(AuthModel::class)->currentUser()]);
    }

    public function uploadAvatar()
    {
        // Batas dari tutorial: gif/jpg/jpeg/png, maks. 1 MB, maks. 1080x1080 piksel
        $rules = ['avatar' => ['label' => 'Avatar', 'rules' => 'uploaded[avatar]|max_size[avatar,1024]|is_image[avatar]|ext_in[avatar,gif,jpg,jpeg,png]|mime_in[avatar,image/gif,image/jpeg,image/png]|max_dims[avatar,1080,1080]']];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $user = model(AuthModel::class)->currentUser();
        $file = $this->request->getFile('avatar');
        // Nama file = id user, ekstensi ditentukan dari isi file
        $name = str_replace('.', '', $user['id']) . '.' . $file->guessExtension();

        $this->deleteFile($user['avatar']);
        $file->move(FCPATH . 'upload/avatar', $name, true);
        model(AuthModel::class)->update($user['id'], ['avatar' => $name]);

        return redirect()->to('/admin/setting')->with('success', 'Avatar updated!');
    }

    public function removeAvatar()
    {
        $user = model(AuthModel::class)->currentUser();
        $this->deleteFile($user['avatar']);
        model(AuthModel::class)->update($user['id'], ['avatar' => null]);

        return redirect()->to('/admin/setting')->with('success', 'Avatar dihapus.');
    }

    private function deleteFile(?string $avatar): void
    {
        if ($avatar && is_file($path = FCPATH . 'upload/avatar/' . basename($avatar))) {
            unlink($path);
        }
    }
}
