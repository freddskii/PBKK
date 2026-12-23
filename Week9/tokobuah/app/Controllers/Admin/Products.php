<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Products extends BaseController
{
    public function index(): string
    {
        return view('admin/product/list', ['products' => model(ProductModel::class)->orderBy('name')->findAll()]);
    }

    public function add(): string
    {
        return view('admin/product/new_form');
    }

    public function edit(string $id): string
    {
        return view('admin/product/edit_form', ['product' => $this->find($id)]);
    }

    public function save(?string $id = null)
    {
        $existing = $id !== null ? $this->find($id) : null;
        $model    = model(ProductModel::class);
        $rules    = $model->rules();

        $file = $this->request->getFile('image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = ['label' => 'Foto', 'rules' => 'uploaded[image]|max_size[image,1024]|is_image[image]|ext_in[image,gif,jpg,jpeg,png]|mime_in[image,image/gif,image/jpeg,image/png]'];
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'        => $this->request->getPost('name'),
            'price'       => $this->request->getPost('price'),
            'description' => $this->request->getPost('description'),
        ];
        if (isset($rules['image'])) {
            $data['image'] = $file->getRandomName();
            $file->move(FCPATH . 'upload/product', $data['image']);
            $this->removeImage($existing['image'] ?? null);
        }

        $id !== null ? $model->update($id, $data) : $model->insert($data + ['product_id' => uniqid()]);

        return redirect()->to('/admin/products')->with('success', 'Berhasil disimpan');
    }

    public function delete(string $id)
    {
        $product = $this->find($id);
        model(ProductModel::class)->delete($id);
        $this->removeImage($product['image']);

        return redirect()->to('/admin/products')->with('success', 'Berhasil dihapus');
    }

    private function find(string $id): array
    {
        return model(ProductModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function removeImage(?string $image): void
    {
        $path = FCPATH . 'upload/product/' . basename((string) $image);
        if ($image && $image !== ProductModel::DEFAULT_IMAGE && is_file($path)) {
            unlink($path);
        }
    }
}
