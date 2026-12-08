<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
       $data = [
    'title'      => 'Dashboard Petugas',
    'name'       => session()->get('name'),
    'activeMenu' => 'dashboard',
];

        return view('petugas/dashboard', $data);
    }
}
