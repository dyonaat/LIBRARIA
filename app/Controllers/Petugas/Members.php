<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\Member;

class Members extends BaseController
{
    protected $memberModel;

    public function __construct()
    {
        $this->memberModel = new Member();
    }

    // Menampilkan daftar anggota perpustakaan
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

        return view('petugas/members/index', [
            'title'      => 'Data Anggota Perpustakaan',
            'members'    => $members,
            'keyword'    => $keyword,
            'activeMenu' => 'members',
        ]);
    }
}