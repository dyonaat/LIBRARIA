<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BooksSeeder extends Seeder
{
    public function run()
    {
        $books = [
            [
                'isbn' => '9786020658414',
                'title' => 'Atomic Habits',
                'category' => 'Pengembangan Diri',
                'publisher' => 'Gramedia Pustaka Utama',
                'author' => 'James Clear',
                'year' => 2018,
                'stock' => 5,
                'shelf' => 'A-01',
            ],
            [
                'isbn' => '9786022912820',
                'title' => 'Filosofi Teras',
                'category' => 'Filsafat',
                'publisher' => 'Penerbit Buku Kompas',
                'author' => 'Henry Manampiring',
                'year' => 2018,
                'stock' => 4,
                'shelf' => 'B-01',
            ],
            [
                'isbn' => '9786022916620',
                'title' => 'Laskar Pelangi',
                'category' => 'Novel',
                'publisher' => 'Bentang Pustaka',
                'author' => 'Andrea Hirata',
                'year' => 2005,
                'stock' => 6,
                'shelf' => 'C-01',
            ],
            [
                'isbn' => '9786020650609',
                'title' => 'Harry Potter',
                'category' => 'Novel',
                'publisher' => 'Gramedia Pustaka Utama',
                'author' => 'J. K. Rowling',
                'year' => 1997,
                'stock' => 3,
                'shelf' => 'C-02',
            ],
            [
                'isbn' => '9786024246947',
                'title' => 'Bumi',
                'category' => 'Novel',
                'publisher' => 'Gramedia Pustaka Utama',
                'author' => 'Tere Liye',
                'year' => 2014,
                'stock' => 5,
                'shelf' => 'C-03',
            ],
            [
                'isbn' => '9789791227780',
                'title' => 'Supernova',
                'category' => 'Novel',
                'publisher' => 'Bentang Pustaka',
                'author' => 'Dee Lestari',
                'year' => 2001,
                'stock' => 4,
                'shelf' => 'C-04',
            ],
        ];

        foreach ($books as $book) {
            $existing = $this->db->table('books')
                ->where('isbn', $book['isbn'])
                ->countAllResults();

            if ($existing > 0) {
                continue;
            }

            $category = $this->db->table('categories')
                ->where('name', $book['category'])
                ->get()
                ->getRowArray();

            $publisher = $this->db->table('publishers')
                ->where('name', $book['publisher'])
                ->get()
                ->getRowArray();

            $author = $this->db->table('authors')
                ->where('name', $book['author'])
                ->get()
                ->getRowArray();

            if (!$category || !$publisher || !$author) {
                throw new \RuntimeException(
                    'Kategori, penerbit, atau penulis tidak ditemukan: '
                    . $book['title']
                );
            }

            $this->db->transStart();

            $this->db->table('books')->insert([
                'category_id' => $category['id'],
                'publisher_id' => $publisher['id'],
                'isbn' => $book['isbn'],
                'title' => $book['title'],
                'description' => 'Koleksi buku LIBRARIA.',
                'publication_year' => $book['year'],
                'total_stock' => $book['stock'],
                'available_stock' => $book['stock'],
                'shelf_location' => $book['shelf'],
                'status' => 'active',
            ]);

            $bookId = $this->db->insertID();

            $this->db->table('book_authors')->insert([
                'book_id' => $bookId,
                'author_id' => $author['id'],
            ]);

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan buku: ' . $book['title']
                );
            }
        }
    }
}
