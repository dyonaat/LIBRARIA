<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Book;

class Books extends BaseController
{
    protected $bookModel;

    public function __construct()
    {
        $this->bookModel = new Book();
    }

    
    // Menampilkan katalog buku
    public function index()
    {
        $books = $this->bookModel
            ->select('books.*, categories.name AS category_name, publishers.name AS publisher_name')
            ->join('categories', 'categories.id = books.category_id')
            ->join('publishers', 'publishers.id = books.publisher_id')
            ->orderBy('books.id', 'DESC')
            ->findAll();

        $db = db_connect();

        // Mengambil nama penulis setiap buku
        foreach ($books as &$book) {
            $authors = $db->table('book_authors')
                ->select('authors.name')
                ->join('authors', 'authors.id = book_authors.author_id')
                ->where('book_authors.book_id', $book['id'])
                ->get()
                ->getResultArray();

            $book['authors'] = array_column($authors, 'name');
        }

        unset($book);

        return view('admin/books/index', [
            'title' => 'Data Buku',
            'books' => $books,
        ]);
    }

    

    // Mengambil data kategori, penerbit, dan penulis
    private function getFormData()
    {
        $db = db_connect();

        return [
            'categories' => $db->table('categories')
                ->orderBy('name', 'ASC')
                ->get()->getResultArray(),

            'publishers' => $db->table('publishers')
                ->orderBy('name', 'ASC')
                ->get()->getResultArray(),

            'authors' => $db->table('authors')
                ->orderBy('name', 'ASC')
                ->get()->getResultArray(),
        ];
    }

    // Menampilkan formulir tambah buku
    public function new()
    {
        return view('admin/books/create', array_merge(
            ['title' => 'Tambah Buku'],
            $this->getFormData()
        ));
    }

    // Menyimpan buku baru
    public function create()
    {
        $rules = [
            'title' => 'required|max_length[200]',
            'category_id' => 'required|integer',
            'publisher_id' => 'required|integer',
            'authors' => 'required',
            'isbn' => 'permit_empty|regex_match[/^(?:[0-9]{10}|[0-9]{13})$/]|is_unique[books.isbn]',
            'publication_year' => 'permit_empty|integer|greater_than_equal_to[0]|less_than_equal_to[2155]',
            'total_stock' => 'required|integer|greater_than_equal_to[0]',
            'shelf_location' => 'permit_empty|max_length[50]',
            'description' => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Ambil dan validasi ID penulis SEBELUM menyimpan buku
        $authorIds = array_unique(
            array_map('intval', $this->request->getPost('authors') ?? [])
        );

        $db = db_connect();

        $validAuthors = count($authorIds) > 0
            ? $db->table('authors')->whereIn('id', $authorIds)->countAllResults()
            : 0;

        if (count($authorIds) === 0 || $validAuthors !== count($authorIds)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Penulis yang dipilih tidak valid.');
        }

        $totalStock = (int) $this->request->getPost('total_stock');

        $data = [
            'category_id'      => $this->request->getPost('category_id'),
            'publisher_id'     => $this->request->getPost('publisher_id'),
            'isbn'             => trim((string) $this->request->getPost('isbn')) ?: null,
            'title'            => trim($this->request->getPost('title')),
            'description'      => $this->request->getPost('description'),
            'publication_year' => $this->request->getPost('publication_year') ?: null,
            'total_stock'      => $totalStock,
            'available_stock'  => $totalStock,
            'shelf_location'   => $this->request->getPost('shelf_location'),
            'status'           => 'active',
        ];

        // Simpan buku dan relasi penulis dalam satu transaksi
        $db->transBegin();

        if (! $this->bookModel->insert($data)) {
            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Buku gagal disimpan.');
        }

        $bookId = $this->bookModel->getInsertID();

        foreach ($authorIds as $authorId) {
            $db->table('book_authors')->insert([
                'book_id'   => $bookId,
                'author_id' => $authorId,
            ]);
        }

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Buku dan relasi penulis gagal disimpan.');
        }

        $db->transCommit();

        return redirect()->to('/admin/books')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // Menampilkan formulir edit buku
    public function edit($id)
    {
        $book = $this->bookModel->find($id);

        if (! $book) {
            return redirect()->to('/admin/books')
                ->with('error', 'Data buku tidak ditemukan.');
        }

        $formData = $this->getFormData();

        $selectedAuthors = db_connect()
            ->table('book_authors')
            ->where('book_id', $id)
            ->get()
            ->getResultArray();

        $selectedAuthorIds = array_column($selectedAuthors, 'author_id');

        return view('admin/books/edit', array_merge(
            [
                'title' => 'Edit Buku',
                'book' => $book,
                'selectedAuthorIds' => $selectedAuthorIds,
                'authors' => $formData['authors'],
            ],
            $formData
        ));
    }

    // Memperbarui data buku
    public function update($id)
    {
        $book = $this->bookModel->find($id);

        if (! $book) {
            return redirect()->to('/admin/books')
                ->with('error', 'Data buku tidak ditemukan.');
        }

        $rules = [
            'title' => 'required|max_length[200]',
            'category_id' => 'required|integer',
            'publisher_id' => 'required|integer',
            'publication_year' => 'permit_empty|integer|greater_than_equal_to[0]|less_than_equal_to[2155]',
            'total_stock' => 'required|integer|greater_than_equal_to[0]',
            'shelf_location' => 'permit_empty|max_length[50]',
            'description' => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $isbn = trim((string) $this->request->getPost('isbn'));

        if ($isbn !== '') {
            if (! preg_match('/^(?:[0-9]{10}|[0-9]{13})$/', $isbn)) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', [
                        'ISBN harus terdiri dari 10 atau 13 angka.'
                    ]);
            }

            $duplicate = $this->bookModel
                ->where('isbn', $isbn)
                ->where('id !=', $id)
                ->first();

            if ($duplicate) {
                return redirect()->back()
                    ->withInput()
                    ->with('errors', [
                        'ISBN sudah digunakan oleh buku lain.'
                    ]);
            }
        }

        $authorIds = array_unique(
            array_map('intval', $this->request->getPost('authors') ?? [])
        );

        $db = db_connect();

        $validAuthors = count($authorIds) > 0
            ? $db->table('authors')->whereIn('id', $authorIds)->countAllResults()
            : 0;

        if (count($authorIds) === 0 || $validAuthors !== count($authorIds)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Pilih minimal satu penulis yang valid.');
        }

        $totalStock = (int) $this->request->getPost('total_stock');

        $borrowedStock = (int) $book['total_stock']
            - (int) $book['available_stock'];

        if ($totalStock < $borrowedStock) {
            return redirect()->back()
                ->withInput()
                ->with('errors', [
                    'Total stok tidak boleh lebih kecil dari jumlah buku yang sedang dipinjam.'
                ]);
        }

        $data = [
            'category_id'      => $this->request->getPost('category_id'),
            'publisher_id'     => $this->request->getPost('publisher_id'),
            'isbn'             => $isbn !== '' ? $isbn : null,
            'title'            => trim($this->request->getPost('title')),
            'description'      => $this->request->getPost('description'),
            'publication_year' => $this->request->getPost('publication_year') ?: null,
            'total_stock'      => $totalStock,
            'available_stock'  => $totalStock - $borrowedStock,
            'shelf_location'   => $this->request->getPost('shelf_location'),
        ];

        $db->transBegin();

        if (! $this->bookModel->update($id, $data)) {
            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Buku gagal diperbarui.');
        }

        // Perbarui relasi penulis
        $db->table('book_authors')
            ->where('book_id', $id)
            ->delete();

        foreach ($authorIds as $authorId) {
            $db->table('book_authors')->insert([
                'book_id'   => $id,
                'author_id' => $authorId,
            ]);
        }

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Perubahan buku gagal disimpan.');
        }

        $db->transCommit();

        return redirect()->to('/admin/books')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // Mengaktifkan atau menonaktifkan buku
    public function toggleStatus($id)
    {
        $book = $this->bookModel->find($id);

        if (! $book) {
            return redirect()->to('/admin/books')
                ->with('error', 'Data buku tidak ditemukan.');
        }

        $newStatus = $book['status'] === 'active'
            ? 'inactive'
            : 'active';

        $this->bookModel->update($id, [
            'status' => $newStatus,
        ]);

        $message = $newStatus === 'active'
            ? 'Buku berhasil diaktifkan kembali.'
            : 'Buku berhasil dinonaktifkan.';

        return redirect()->to('/admin/books')
            ->with('success', $message);
    }
}
