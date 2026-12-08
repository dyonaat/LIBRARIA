<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class Dashboard extends BaseController
{
    public function index()
    {
        // Menghubungkan aplikasi ke database
        $db = Database::connect();

        // Memanggil Function MySQL
        $result = $db->query(
            'SELECT fn_total_stok_tersedia() AS total_stok_tersedia'
        )->getRow();

        $data = [
            'title' => 'Dashboard Admin',
            'name'  => session()->get('name'),
            'totalStokTersedia' => (int) ($result->total_stok_tersedia ?? 0),
        ];

        return view('admin/dashboard', $data);
    }
}
