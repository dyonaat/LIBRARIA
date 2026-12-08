<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\User;

class Staff extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // Menampilkan seluruh akun Petugas
    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $builder = db_connect()->table('users')
            ->select('users.*, roles.role_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('roles.role_name', 'Petugas');

        if ($keyword) {
    $builder->groupStart()
        ->like('users.name', $keyword)
        ->orLike('users.username', $keyword)
        ->groupEnd();
}

        $staff = $builder
            ->orderBy('users.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/staff/index', [
            'title'   => 'Manajemen Akun Petugas',
            'staff'   => $staff,
            'keyword' => $keyword,
            'activeMenu' => 'staff',
        ]);
    }

    // Menampilkan formulir tambah Petugas
    public function new()
    {
        return view('admin/staff/new', [
            'title' => 'Tambah Akun Petugas',
            'activeMenu' => 'staff',
        ]);
    }

    // Menyimpan akun Petugas baru
    public function create()
    {
        $rules = [
            'name' => 'required|max_length[100]',
            'username' => 'required|max_length[50]|is_unique[users.username]',
            'email' => 'permit_empty|valid_email|max_length[100]|is_unique[users.email]',
            'phone' => 'permit_empty|max_length[20]',
            'password' => 'required|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $role = db_connect()->table('roles')
            ->where('role_name', 'Petugas')
            ->get()
            ->getRowArray();

        if (! $role) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Role Petugas tidak ditemukan.');
        }

        $data = [
            'role_id'  => $role['id'],
            'name'     => trim($this->request->getPost('name')),
            'username' => trim($this->request->getPost('username')),
            'email'    => trim((string) $this->request->getPost('email')) ?: null,
            'phone'    => trim((string) $this->request->getPost('phone')) ?: null,
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'status' => 'active',
        ];

        if ($this->userModel->insert($data) === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Akun Petugas gagal dibuat.');
        }

        return redirect()->to(site_url('admin/staff'))
            ->with('success', 'Akun Petugas berhasil ditambahkan.');
    }

    // Menampilkan formulir edit
    public function edit($id)
    {
        $staff = $this->findStaff($id);

        return view('admin/staff/edit', [
            'title' => 'Edit Akun Petugas',
            'staff' => $staff,
            'activeMenu' => 'staff',
        ]);
    }

    // Memperbarui akun Petugas
    public function update($id)
    {
        $staff = $this->findStaff($id);

        $rules = [
            'name' => 'required|max_length[100]',
            'username' => "required|max_length[50]|is_unique[users.username,id,{$id}]",
            'email' => "permit_empty|valid_email|max_length[100]|is_unique[users.email,id,{$id}]",
            'phone' => 'permit_empty|max_length[20]',
            'password' => 'permit_empty|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'     => trim($this->request->getPost('name')),
            'username' => trim($this->request->getPost('username')),
            'email'    => trim((string) $this->request->getPost('email')) ?: null,
            'phone'    => trim((string) $this->request->getPost('phone')) ?: null,
        ];

        $password = $this->request->getPost('password');

        if ($password !== '') {
            $data['password'] = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
        }

        if ($this->userModel->update($id, $data) === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Akun Petugas gagal diperbarui.');
        }

        return redirect()->to(site_url('admin/staff'))
            ->with('success', 'Akun Petugas berhasil diperbarui.');
    }

    // Mengaktifkan atau menonaktifkan akun
    public function toggleStatus($id)
    {
        $staff = $this->findStaff($id);

        $newStatus = $staff['status'] === 'active'
            ? 'inactive'
            : 'active';

        $this->userModel->update($id, [
            'status' => $newStatus,
        ]);

        return redirect()->to(site_url('admin/staff'))
            ->with('success', 'Status akun berhasil diperbarui.');
    }


    // Menghapus akun Petugas
    public function delete($id)
    {
        $staff = $this->findStaff($id);
        $db = db_connect();

        // Periksa riwayat peminjaman
        $hasLoan = $db->table('loans')
            ->where('processed_by', $id)
            ->countAllResults();

        // Periksa riwayat pengembalian
        $hasReturn = $db->table('returns')
            ->where('processed_by', $id)
            ->countAllResults();

        // Periksa catatan aktivitas
        $hasActivity = $db->table('activity_logs')
            ->where('user_id', $id)
            ->countAllResults();

        // Periksa anggota yang didaftarkan Petugas
        $hasMember = $db->table('members')
            ->where('registered_by', $id)
            ->countAllResults();

        if ($hasLoan > 0 || $hasReturn > 0 || $hasActivity > 0 || $hasMember > 0) {
            return redirect()->to(site_url('admin/staff'))
                ->with('error', 'Akun tidak dapat dihapus karena masih memiliki riwayat transaksi atau aktivitas. Silakan nonaktifkan akun.');
        }

        if ($this->userModel->delete($id) === false) {
            return redirect()->to(site_url('admin/staff'))
                ->with('error', 'Akun Petugas gagal dihapus.');
        }

        return redirect()->to(site_url('admin/staff'))
            ->with('success', 'Akun Petugas berhasil dihapus.');
    }

    // Memastikan akun yang dipilih benar-benar Petugas
    private function findStaff($id)
    {
        $staff = db_connect()->table('users')
            ->select('users.*, roles.role_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.id', $id)
            ->where('roles.role_name', 'Petugas')
            ->get()
            ->getRowArray();

        if (! $staff) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Akun Petugas tidak ditemukan.'
            );
        }

        return $staff;
    }
}