<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PublishersSeeder extends Seeder
{
    public function run()
    {
        $publishers = [
            [
            'name' => 'Penerbit Buku Kompas',
           'address' => 'Jakarta',
            'phone' => null,
           ],
            [
                'name' => 'Gramedia Pustaka Utama',
                'address' => 'Jakarta, Indonesia',
                'phone' => null,
            ],
            [
                'name' => 'Erlangga',
                'address' => 'Jakarta, Indonesia',
                'phone' => null,
            ],
            [
                'name' => 'Mizan Publishing',
                'address' => 'Bandung, Indonesia',
                'phone' => null,
            ],
            [
                'name' => 'Bentang Pustaka',
                'address' => 'Yogyakarta, Indonesia',
                'phone' => null,
            ],
            [
                'name' => 'Elex Media Komputindo',
                'address' => 'Jakarta, Indonesia',
                'phone' => null,
            ],
        ];

        foreach ($publishers as $publisher) {
            $exists = $this->db->table('publishers')
                ->where('name', $publisher['name'])
                ->countAllResults();

            if ($exists === 0) {
                $this->db->table('publishers')->insert($publisher);
            }
        }
    }
}
