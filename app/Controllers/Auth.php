<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole();
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Username dan password wajib diisi.');
        }

        $user = db_connect()->table('users')
            ->select('users.*, roles.role_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.username', $username)
            ->where('users.status', 'active')
            ->get()
            ->getRowArray();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Username atau password salah.');
        }

        session()->regenerate();

        session()->set([
            'user_id'    => $user['id'],
            'name'       => $user['name'],
            'username'   => $user['username'],
            'role_name'  => $user['role_name'],
            'isLoggedIn' => true,
        ]);

        return $this->redirectByRole();
    }

    private function redirectByRole()
    {
        $role = session()->get('role_name');

        if ($role === 'Admin') {
            return redirect()->to('/admin/dashboard');
        }

        if ($role === 'Petugas') {
            return redirect()->to('/petugas/dashboard');
        }

        session()->destroy();

        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'Berhasil logout.');
    }
}
