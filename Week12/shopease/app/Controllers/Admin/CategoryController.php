<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $categories = model(CategoryModel::class)
            ->select('categories.*, (SELECT COUNT(*) FROM ' . db_connect()->prefixTable('products') . ' p WHERE p.category_id = categories.id) AS product_count', false);

        return view('admin/categories', ['categories' => $categories->orderBy('name')->paginate(10), 'pager' => $categories->pager]);
    }

    public function form(?int $id = null): string
    {
        return view('admin/category_form', ['category' => $id ? $this->find($id) : null]);
    }

    public function save(?int $id = null)
    {
        if ($id) {
            $this->find($id);
        }
        if (! $this->validate(['name' => ['label' => 'Nama', 'rules' => 'required|max_length[100]']])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = model(CategoryModel::class);
        $name  = trim($this->request->getPost('name'));
        $data  = [
            'name'        => $name,
            'slug'        => $model->uniqueSlug($name, $id),
            'description' => trim((string) $this->request->getPost('description')),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ];
        $id ? $model->update($id, $data) : $model->insert($data);

        return redirect()->to('/admin/categories')->with('success', 'Kategori disimpan.');
    }

    public function delete(int $id)
    {
        $this->find($id);
        if (model(ProductModel::class)->where('category_id', $id)->first()) {
            return redirect()->back()->with('error', 'Kategori masih memiliki produk. Nonaktifkan saja.');
        }
        model(CategoryModel::class)->delete($id);

        return redirect()->back()->with('success', 'Kategori dihapus.');
    }

    private function find(int $id): array
    {
        return model(CategoryModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
