<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Category;

class Categories extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
    }

    // Menampilkan daftar kategori
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('keyword'));

        $builder = $this->categoryModel;

        if ($keyword !== '') {
            $builder = $builder->like('name', $keyword);
        }

        $categories = $builder
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('admin/categories/index', [
            'title'      => 'Data Kategori',
            'categories' => $categories,
            'keyword'    => $keyword,
        ]);
    }

        // Menampilkan formulir tambah kategori
    public function new()
    {
        return view('admin/categories/new', [
            'title' => 'Tambah Kategori',
        ]);
    }

    // Menyimpan kategori baru
    public function create()
    {
        $rules = [
            'name' => [
                'label' => 'Nama Kategori',
                'rules' => 'required|max_length[100]|is_unique[categories.name]',
                'errors' => [
                    'required' => '{field} wajib diisi.',
                    'max_length' => '{field} maksimal 100 karakter.',
                    'is_unique' => 'Nama kategori sudah terdaftar.',
                ],
            ],
            'description' => [
                'label' => 'Deskripsi',
                'rules' => 'permit_empty',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => trim($this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
        ];

        if ($this->categoryModel->insert($data) === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kategori gagal disimpan.');
        }

        return redirect()->to(site_url('admin/categories'))
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

        // Menampilkan formulir edit kategori
    public function edit($id)
    {
        $category = $this->categoryModel->find($id);

        if (! $category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data kategori tidak ditemukan.'
            );
        }

        return view('admin/categories/edit', [
            'title'    => 'Edit Kategori',
            'category' => $category,
        ]);
    }

    // Memperbarui kategori
    public function update($id)
    {
        $category = $this->categoryModel->find($id);

        if (! $category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data kategori tidak ditemukan.'
            );
        }

        $name = trim((string) $this->request->getPost('name'));

        $rules = [
            'name' => [
                'label' => 'Nama Kategori',
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required' => '{field} wajib diisi.',
                    'max_length' => '{field} maksimal 100 karakter.',
                ],
            ],
            'description' => [
                'label' => 'Deskripsi',
                'rules' => 'permit_empty',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Memeriksa nama kategori duplikat selain kategori yang sedang diedit
        $duplicate = $this->categoryModel
            ->where('name', $name)
            ->where('id !=', $id)
            ->first();

        if ($duplicate) {
            return redirect()->back()
                ->withInput()
                ->with('errors', [
                    'Nama kategori sudah digunakan oleh kategori lain.',
                ]);
        }

        $data = [
            'name' => $name,
            'description' => trim((string) $this->request->getPost('description')),
        ];

        if ($this->categoryModel->update($id, $data) === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kategori gagal diperbarui.');
        }

        return redirect()->to(site_url('admin/categories'))
            ->with('success', 'Kategori berhasil diperbarui.');
    }
}
