<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function index(): string
    {
        $q        = trim((string) $this->request->getGet('q'));
        $category = (int) $this->request->getGet('category');
        $status   = (string) $this->request->getGet('status');

        $products = model(ProductModel::class)->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id');
        if ($q !== '') {
            $products->like('products.name', $q);
        }
        if ($category) {
            $products->where('category_id', $category);
        }
        if ($status !== '') {
            $products->where('products.status', $status);
        }

        return view('admin/products', [
            'products'   => $products->orderBy('products.id', 'DESC')->paginate(10),
            'pager'      => $products->pager,
            'categories' => model(CategoryModel::class)->orderBy('name')->findAll(),
            'q'          => $q,
            'category'   => $category,
            'status'     => $status,
        ]);
    }

    public function form(?int $id = null): string
    {
        return view('admin/product_form', [
            'product'    => $id ? $this->find($id) : null,
            'categories' => model(CategoryModel::class)->orderBy('name')->findAll(),
        ]);
    }

    public function save(?int $id = null)
    {
        $existing = $id ? $this->find($id) : null;
        $rules    = [
            'name'        => ['label' => 'Nama', 'rules' => 'required|max_length[150]'],
            'category_id' => ['label' => 'Kategori', 'rules' => 'required|is_natural_no_zero|is_not_unique[categories.id]'],
            'price'       => ['label' => 'Harga', 'rules' => 'required|decimal|greater_than_equal_to[0]|less_than[10000000000]'],
            'stock'       => ['label' => 'Stok', 'rules' => 'required|is_natural|less_than[1000000000]'],
            'status'      => ['label' => 'Status', 'rules' => 'required|in_list[active,inactive]'],
        ];
        $file = $this->request->getFile('image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = ['label' => 'Gambar', 'rules' => 'uploaded[image]|max_size[image,2048]|is_image[image]|ext_in[image,jpg,jpeg,png,webp]|mime_in[image,image/jpeg,image/png,image/webp]'];
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = model(ProductModel::class);
        $name  = trim($this->request->getPost('name'));
        $data  = [
            'name'        => $name,
            'slug'        => $model->uniqueSlug($name, $id),
            'category_id' => $this->request->getPost('category_id'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'status'      => $this->request->getPost('status'),
            'description' => trim((string) $this->request->getPost('description')),
        ];

        if (isset($rules['image'])) {
            $data['image'] = $file->getRandomName();
            $file->move(FCPATH . 'uploads/products', $data['image']);
            $this->removeImage($existing['image'] ?? null);
        }
        $id ? $model->update($id, $data) : $model->insert($data);

        return redirect()->to('/admin/products')->with('success', 'Produk disimpan.');
    }

    /** Produk yang sudah pernah dipesan hanya dinonaktifkan agar riwayat tetap utuh. */
    public function delete(int $id)
    {
        $product = $this->find($id);

        if (db_connect()->table('order_items')->where('product_id', $id)->countAllResults()) {
            model(ProductModel::class)->update($id, ['status' => 'inactive']);

            return redirect()->back()->with('success', 'Produk sudah pernah dipesan, sehingga dinonaktifkan.');
        }
        model(ProductModel::class)->delete($id);
        $this->removeImage($product['image']);

        return redirect()->back()->with('success', 'Produk dihapus.');
    }

    private function removeImage(?string $file): void
    {
        if ($file && is_file($path = FCPATH . 'uploads/products/' . basename($file))) {
            unlink($path);
        }
    }

    private function find(int $id): array
    {
        return model(ProductModel::class)->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
