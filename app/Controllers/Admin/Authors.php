<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Author;

class Authors extends BaseController
{
    protected $authorModel;

    public function __construct()
    {
        $this->authorModel = new Author();
    }

    // Menampilkan daftar penulis
    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $builder = $this->authorModel;

        if ($keyword) {
            $builder = $builder->like('name', $keyword);
        }

        $data = [
            'title'      => 'Data Penulis',
            'authors'    => $builder->orderBy('name', 'ASC')->findAll(),
            'keyword'    => $keyword,
            'activeMenu' => 'authors',
        ];

        return view('admin/authors/index', $data);
    }

    // Menampilkan form tambah penulis
    public function new()
    {
        $data = [
            'title'      => 'Tambah Penulis',
            'activeMenu' => 'authors',
        ];

        return view('admin/authors/new', $data);
    }

    // Menyimpan penulis baru
    public function create()
    {
        $rules = [
            'name' => [
                'rules'  => 'required|max_length[150]',
                'errors' => [
                    'required'   => 'Nama penulis wajib diisi.',
                    'max_length' => 'Nama penulis maksimal 150 karakter.',
                ],
            ],
            'biography' => [
                'rules' => 'permit_empty',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->authorModel->insert([
            'name'      => trim($this->request->getPost('name')),
            'biography' => $this->request->getPost('biography'),
        ]);

        return redirect()->to(site_url('admin/authors'))
            ->with('success', 'Penulis berhasil ditambahkan.');
    }


    // Menampilkan form edit penulis
    public function edit($id)
    {
        $author = $this->authorModel->find($id);

        if (!$author) {
            return redirect()->to(site_url('admin/authors'))
                ->with('error', 'Data penulis tidak ditemukan.');
        }

        $data = [
            'title'      => 'Edit Penulis',
            'author'     => $author,
            'activeMenu' => 'authors',
        ];

        return view('admin/authors/edit', $data);
    }

    // Memperbarui data penulis
    public function update($id)
    {
        $author = $this->authorModel->find($id);

        if (!$author) {
            return redirect()->to(site_url('admin/authors'))
                ->with('error', 'Data penulis tidak ditemukan.');
        }

        $rules = [
            'name' => [
                'rules'  => 'required|max_length[150]',
                'errors' => [
                    'required'   => 'Nama penulis wajib diisi.',
                    'max_length' => 'Nama penulis maksimal 150 karakter.',
                ],
            ],
            'biography' => [
                'rules' => 'permit_empty',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->authorModel->update($id, [
            'name'      => trim($this->request->getPost('name')),
            'biography' => $this->request->getPost('biography'),
        ]);

        return redirect()->to(site_url('admin/authors'))
            ->with('success', 'Data penulis berhasil diperbarui.');
    }


    // Menghapus data penulis
    public function delete($id)
    {
        $author = $this->authorModel->find($id);

        if (! $author) {
            return redirect()->to(site_url('admin/authors'))
                ->with('error', 'Data penulis tidak ditemukan.');
        }

        $db = db_connect();

        // Periksa apakah penulis masih terhubung dengan buku
        $hasBook = $db->table('book_authors')
            ->where('author_id', $id)
            ->countAllResults();

        if ($hasBook > 0) {
            return redirect()->to(site_url('admin/authors'))
                ->with('error', 'Penulis tidak dapat dihapus karena masih terhubung dengan data buku.');
        }

        if ($this->authorModel->delete($id) === false) {
            return redirect()->to(site_url('admin/authors'))
                ->with('error', 'Data penulis gagal dihapus.');
        }

        return redirect()->to(site_url('admin/authors'))
            ->with('success', 'Data penulis berhasil dihapus.');
    }


}
