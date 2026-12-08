<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MembersSeeder extends Seeder
{
    public function run()
    {
        $staff = $this->db->table('users')
            ->where('username', 'petugas01')
            ->get()
            ->getRowArray();

        if (!$staff) {
            throw new \RuntimeException('Akun petugas01 tidak ditemukan.');
        }

        $members = [
            [
                'member_code' => 'MBR-0001',
                'name' => 'Andi Pratama',
                'gender' => 'male',
                'address' => 'Tangerang',
                'phone' => '081234567801',
                'email' => 'andi@example.test',
            ],
            [
                'member_code' => 'MBR-0002',
                'name' => 'Siti Rahma',
                'gender' => 'female',
                'address' => 'Serang',
                'phone' => '081234567802',
                'email' => 'siti@example.test',
            ],
            [
                'member_code' => 'MBR-0003',
                'name' => 'Budi Santoso',
                'gender' => 'male',
                'address' => 'Cikande',
                'phone' => '081234567803',
                'email' => 'budi@example.test',
            ],
            [
                'member_code' => 'MBR-0004',
                'name' => 'Dewi Anggraini',
                'gender' => 'female',
                'address' => 'Tangerang',
                'phone' => '081234567804',
                'email' => 'dewi@example.test',
            ],
            [
                'member_code' => 'MBR-0005',
                'name' => 'Rizky Maulana',
                'gender' => 'male',
                'address' => 'Serang',
                'phone' => '081234567805',
                'email' => 'rizky@example.test',
            ],
        ];

        foreach ($members as $member) {
            $exists = $this->db->table('members')
                ->where('member_code', $member['member_code'])
                ->countAllResults();

            if ($exists > 0) {
                continue;
            }

            $member['registered_by'] = $staff['id'];
            $member['registered_at'] = date('Y-m-d');
            $member['status'] = 'active';

            $this->db->table('members')->insert($member);
        }
    }
}