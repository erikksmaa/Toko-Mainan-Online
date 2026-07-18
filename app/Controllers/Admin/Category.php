<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Category extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $search = $this->request->getGet('search') ?? '';

        $query = $this->categoryModel->orderBy('name', 'ASC');
        if ($search) $query->like('name', $search);

        $categories = $query->paginate(10, 'categories');

        $data = [
            'title'      => 'Manajemen Kategori - Omah Nini',
            'categories' => $categories,
            'pager'      => $this->categoryModel->pager,
            'search'     => $search,
        ];

        return view('admin/categories/index', $data);
    }


    public function create()
    {
        return view('admin/categories/form', [
            'title'    => 'Tambah Kategori - Omah Nini',
            'category' => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');

        $this->categoryModel->save([
            'name' => $name,
            'slug' => url_title($name, '-', true),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('admin/categories/form', [
            'title'    => 'Edit Kategori - Omah Nini',
            'category' => $category,
        ]);
    }

    public function update($id)
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');

        $this->categoryModel->update($id, [
            'name' => $name,
            'slug' => url_title($name, '-', true),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus!');
    }
}
