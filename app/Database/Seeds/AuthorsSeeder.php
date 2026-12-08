<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AuthorsSeeder extends Seeder
{
    public function run()
    {
        $authors = [
            [
                'name' => 'Tere Liye',
                'biography' => 'Penulis novel Indonesia.',
            ],
            [
                'name' => 'Andrea Hirata',
                'biography' => 'Penulis novel Laskar Pelangi.',
            ],
            [
                'name' => 'James Clear',
                'biography' => 'Penulis buku Atomic Habits.',
            ],
            [
                'name' => 'Henry Manampiring',
                'biography' => 'Penulis buku Filosofi Teras.',
            ],
            [
                'name' => 'Dee Lestari',
                'biography' => 'Penulis dan musisi Indonesia.',
            ],
            [
                'name' => 'Pramoedya Ananta Toer',
                'biography' => 'Sastrawan Indonesia.',
            ],
            [
                'name' => 'Stephen R. Covey',
                'biography' => 'Penulis buku pengembangan diri.',
            ],
            [
                'name' => 'J. K. Rowling',
                'biography' => 'Penulis seri Harry Potter.',
            ],
        ];

        foreach ($authors as $author) {
            $exists = $this->db->table('authors')
                ->where('name', $author['name'])
                ->countAllResults();

            if ($exists === 0) {
                $this->db->table('authors')->insert($author);
            }
        }
    }
}
