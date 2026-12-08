<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Novel', 'description' => 'Kumpulan karya fiksi dan sastra'],
            ['name' => 'Teknologi', 'description' => 'Buku teknologi dan komputer'],
            ['name' => 'Pendidikan', 'description' => 'Buku pembelajaran dan akademik'],
            ['name' => 'Sejarah', 'description' => 'Buku sejarah dan kebudayaan'],
            ['name' => 'Bisnis', 'description' => 'Buku bisnis dan manajemen'],
            ['name' => 'Filsafat', 'description' => 'Buku pemikiran dan filsafat'],
            ['name' => 'Pengembangan Diri', 'description' => 'Buku motivasi dan pengembangan diri'],
            ['name' => 'Psikologi', 'description' => 'Buku ilmu psikologi'],
        ];

        foreach ($categories as $category) {
            $exists = $this->db->table('categories')
                ->where('name', $category['name'])
                ->countAllResults();

            if ($exists === 0) {
                $this->db->table('categories')->insert($category);
            }
        }
    }
}
