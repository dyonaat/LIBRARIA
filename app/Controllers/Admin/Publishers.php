<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Publisher;

class Publishers extends BaseController
{
    protected $publisherModel;

    public function __construct()
    {
        $this->publisherModel = new Publisher();
    }

    // Menampilkan daftar penerbit
    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $builder = $this->publisherModel;

        if ($keyword) {
            $builder = $builder->like('name', $keyword);
        }

        $data = [
            'title'      => 'Data Penerbit',
            'publishers' => $builder->orderBy('name', 'ASC')->findAll(),
            'keyword'    => $keyword,
            'activeMenu' => 'publishers',
        ];

        return view('admin/publishers/index', $data);
    }

    // Menampilkan form tambah penerbit
    public function new()
    {
        $data = [
            'title'      => 'Tambah Penerbit',
            'activeMenu' => 'publishers',
        ];

        return view('admin/publishers/new', $data);
    }

    // Menyimpan penerbit baru
    public function create()
    {
        $rules = [
            'name' => [
                'rules'  => 'required|max_length[150]',
                'errors' => [
                    'required'   => 'Nama penerbit wajib diisi.',
                    'max_length' => 'Nama penerbit maksimal 150 karakter.',
                ],
            ],
            'address' => [
                'rules' => 'permit_empty',
            ],
            'phone' => [
                'rules'  => 'permit_empty|max_length[20]',
                'errors' => [
                    'max_length' => 'Nomor telepon maksimal 20 karakter.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->publisherModel->insert([
            'name'    => trim($this->request->getPost('name')),
            'address' => $this->request->getPost('address'),
            'phone'   => $this->request->getPost('phone'),
        ]);

        return redirect()->to(site_url('admin/publishers'))
            ->with('success', 'Penerbit berhasil ditambahkan.');
    }


    // Menampilkan form edit penerbit
    public function edit($id)
    {
        $publisher = $this->publisherModel->find($id);

        if (!$publisher) {
            return redirect()->to(site_url('admin/publishers'))
                ->with('error', 'Data penerbit tidak ditemukan.');
        }

        $data = [
            'title'      => 'Edit Penerbit',
            'publisher'  => $publisher,
            'activeMenu' => 'publishers',
        ];

        return view('admin/publishers/edit', $data);
    }

    // Memperbarui data penerbit
    public function update($id)
    {
        $publisher = $this->publisherModel->find($id);

        if (!$publisher) {
            return redirect()->to(site_url('admin/publishers'))
                ->with('error', 'Data penerbit tidak ditemukan.');
        }

        $rules = [
            'name' => [
                'rules'  => 'required|max_length[150]',
                'errors' => [
                    'required'   => 'Nama penerbit wajib diisi.',
                    'max_length' => 'Nama penerbit maksimal 150 karakter.',
                ],
            ],
            'address' => [
                'rules' => 'permit_empty',
            ],
            'phone' => [
                'rules'  => 'permit_empty|max_length[20]',
                'errors' => [
                    'max_length' => 'Nomor telepon maksimal 20 karakter.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->publisherModel->update($id, [
            'name'    => trim($this->request->getPost('name')),
            'address' => $this->request->getPost('address'),
            'phone'   => $this->request->getPost('phone'),
        ]);

        return redirect()->to(site_url('admin/publishers'))
            ->with('success', 'Data penerbit berhasil diperbarui.');
    }


    // Menghapus data penerbit
    public function delete($id)
    {
        $publisher = $this->publisherModel->find($id);

        if (! $publisher) {
            return redirect()->to(site_url('admin/publishers'))
                ->with('error', 'Data penerbit tidak ditemukan.');
        }

        $db = db_connect();

        // Periksa apakah penerbit masih digunakan oleh buku
        $hasBook = $db->table('books')
            ->where('publisher_id', $id)
            ->countAllResults();

        if ($hasBook > 0) {
            return redirect()->to(site_url('admin/publishers'))
                ->with('error', 'Penerbit tidak dapat dihapus karena masih terhubung dengan data buku.');
        }

        if ($this->publisherModel->delete($id) === false) {
            return redirect()->to(site_url('admin/publishers'))
                ->with('error', 'Data penerbit gagal dihapus.');
        }

        return redirect()->to(site_url('admin/publishers'))
            ->with('success', 'Data penerbit berhasil dihapus.');
    }


}
