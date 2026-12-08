<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $adminRole = $this->db->table('roles')
            ->where('role_name', 'Admin')
            ->get()
            ->getRowArray();

        $staffRole = $this->db->table('roles')
            ->where('role_name', 'Petugas')
            ->get()
            ->getRowArray();

        if (!$adminRole || !$staffRole) {
            throw new \RuntimeException(
                'Role Admin dan Petugas belum tersedia.'
            );
        }

        $users = [
            [
                'role_id' => $adminRole['id'],
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@libraria.local',
                'password' => password_hash(
                    'admin123',
                    PASSWORD_DEFAULT
                ),
                'phone' => '080000000001',
                'status' => 'active',
            ],
            [
                'role_id' => $staffRole['id'],
                'name' => 'Petugas LIBRARIA',
                'username' => 'petugas01',
                'email' => 'petugas@libraria.local',
                'password' => password_hash(
                    'petugas123',
                    PASSWORD_DEFAULT
                ),
                'phone' => '080000000002',
                'status' => 'active',
            ],
        ];

        foreach ($users as $user) {
            $existing = $this->db->table('users')
                ->where('username', $user['username'])
                ->countAllResults();

            if ($existing === 0) {
                $this->db->table('users')->insert($user);
            }
        }
    }
}
