<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            [
                'role_name' => 'Admin',
                'description' => 'Pengelola utama seluruh sistem LIBRARIA',
            ],
            [
                'role_name' => 'Petugas',
                'description' => 'Pengelola operasional perpustakaan',
            ],
        ];

        foreach ($roles as $role) {
            $existing = $this->db->table('roles')
                ->where('role_name', $role['role_name'])
                ->countAllResults();

            if ($existing === 0) {
                $this->db->table('roles')->insert($role);
            }
        }
    }
}
