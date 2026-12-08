<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Member;

class Members extends BaseController
{
    protected $memberModel;

    public function __construct()
    {
        $this->memberModel = new Member();
    }

    // Menampilkan daftar anggota
    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $builder = $this->memberModel;

        if ($keyword) {
            $builder = $builder
                ->groupStart()
                    ->like('member_code', $keyword)
                    ->orLike('name', $keyword)
                    ->orLike('phone', $keyword)
                ->groupEnd();
        }

        $members = $builder
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('admin/members/index', [
            'title' => 'Data Anggota',
            'members' => $members,
            'keyword' => $keyword,
        ]);
    }

        // Menampilkan formulir tambah anggota
    public function new()
    {
        return view('admin/members/new', [
            'title' => 'Tambah Anggota',
        ]);
    }

        // Menyimpan anggota baru
    public function create()
    {
        $rules = [
            'member_code' => [
                'label' => 'Kode Anggota',
                'rules' => 'required|max_length[30]|is_unique[members.member_code]',
                'errors' => [
                    'required' => '{field} wajib diisi.',
                    'is_unique' => 'Kode anggota sudah digunakan.',
                    'max_length' => '{field} maksimal 30 karakter.',
                ],
            ],
            'name' => [
                'label' => 'Nama Lengkap',
                'rules' => 'required|max_length[100]',
            ],
            'gender' => [
                'label' => 'Jenis Kelamin',
                'rules' => 'permit_empty|in_list[Male,Female]',
            ],
            'phone' => [
                'label' => 'Nomor Telepon',
                'rules' => 'permit_empty|max_length[20]',
            ],
            'email' => [
                'label' => 'Email',
                'rules' => 'permit_empty|valid_email|max_length[100]',
            ],
            'registered_at' => [
                'label' => 'Tanggal Daftar',
                'rules' => 'required|valid_date[Y-m-d]',
            ],
            'address' => [
                'label' => 'Alamat',
                'rules' => 'permit_empty',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[active,inactive]',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'registered_by' => session()->get('user_id'),
            'member_code'   => trim($this->request->getPost('member_code')),
            'name'          => trim($this->request->getPost('name')),
            'gender'        => $this->request->getPost('gender'),
            'address'       => trim((string) $this->request->getPost('address')),
            'phone'         => trim((string) $this->request->getPost('phone')),
            'email'         => trim((string) $this->request->getPost('email')),
            'registered_at' => $this->request->getPost('registered_at'),
            'status'        => $this->request->getPost('status'),
        ];

        if ($this->memberModel->insert($data) === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data anggota gagal disimpan.');
        }

        return redirect()->to(site_url('admin/members'))
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

        // Menampilkan formulir edit anggota
    public function edit($id)
    {
        $member = $this->memberModel->find($id);

        if (! $member) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data anggota tidak ditemukan.'
            );
        }

        return view('admin/members/edit', [
            'title'  => 'Edit Anggota',
            'member' => $member,
        ]);
    }

    // Memperbarui data anggota
    public function update($id)
    {
        $member = $this->memberModel->find($id);

        if (! $member) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data anggota tidak ditemukan.'
            );
        }

        $rules = [
            'name' => [
                'label' => 'Nama Lengkap',
                'rules' => 'required|max_length[100]',
            ],
            'gender' => [
                'label' => 'Jenis Kelamin',
                'rules' => 'permit_empty|in_list[Male,Female]',
            ],
            'phone' => [
                'label' => 'Nomor Telepon',
                'rules' => 'permit_empty|max_length[20]',
            ],
            'email' => [
                'label' => 'Email',
                'rules' => 'permit_empty|valid_email|max_length[100]',
            ],
            'address' => [
                'label' => 'Alamat',
                'rules' => 'permit_empty',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[active,inactive]',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'    => trim($this->request->getPost('name')),
            'gender'  => $this->request->getPost('gender'),
            'address' => trim((string) $this->request->getPost('address')),
            'phone'   => trim((string) $this->request->getPost('phone')),
            'email'   => trim((string) $this->request->getPost('email')),
            'status'  => $this->request->getPost('status'),
        ];

        if ($this->memberModel->update($id, $data) === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data anggota gagal diperbarui.');
        }

        return redirect()->to(site_url('admin/members'))
            ->with('success', 'Data anggota berhasil diperbarui.');
    }


    // Menghapus data anggota
    public function delete($id)
    {
        $member = $this->memberModel->find($id);

        if (! $member) {
            return redirect()->to(site_url('admin/members'))
                ->with('error', 'Data anggota tidak ditemukan.');
        }

        $db = db_connect();

        // Periksa apakah anggota memiliki riwayat peminjaman
        $hasLoan = $db->table('loans')
            ->where('member_id', $id)
            ->countAllResults();

        if ($hasLoan > 0) {
            return redirect()->to(site_url('admin/members'))
                ->with('error', 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        if ($this->memberModel->delete($id) === false) {
            return redirect()->to(site_url('admin/members'))
                ->with('error', 'Data anggota gagal dihapus.');
        }

        return redirect()->to(site_url('admin/members'))
            ->with('success', 'Data anggota berhasil dihapus.');
    }


}
