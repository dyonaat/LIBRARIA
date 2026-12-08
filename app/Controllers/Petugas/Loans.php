<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\Member;
use App\Models\Book;
use App\Models\ActivityLog;

class Loans extends BaseController
{
    protected $loanModel;
    protected $loanDetailModel;
    protected $memberModel;
    protected $bookModel;
    protected $activityLogModel;

    public function __construct()
    {
        $this->loanModel       = new Loan();
        $this->loanDetailModel = new LoanDetail();
        $this->memberModel     = new Member();
        $this->bookModel       = new Book();
        $this->activityLogModel = new ActivityLog();
    }

    // Menampilkan riwayat peminjaman
    public function index()
    {
        $loans = $this->loanModel
            ->select('loans.*, members.member_code, members.name AS member_name, users.name AS officer_name')
            ->join('members', 'members.id = loans.member_id')
            ->join('users', 'users.id = loans.processed_by')
            ->orderBy('loans.id', 'DESC')
            ->findAll();

        return view('petugas/loans/index', [
    'title'      => 'Data Peminjaman',
    'loans'      => $loans,
    'activeMenu' => 'loans',
    ]);
    }

    
// Menampilkan formulir peminjaman
public function new()
{
    $members = $this->memberModel
        ->where('status', 'active')
        ->orderBy('name', 'ASC')
        ->findAll();

    $books = $this->bookModel
        ->where('status', 'active')
        ->where('available_stock >', 0)
        ->orderBy('title', 'ASC')
        ->findAll();

    return view('petugas/loans/new', [
        'title'      => 'Tambah Peminjaman',
        'members'    => $members,
        'books'      => $books,
        'activeMenu' => 'loans',
    ]);
}


    // Menyimpan transaksi peminjaman
    public function create()
    {
        $memberId = (int) $this->request->getPost('member_id');
        $loanDate = $this->request->getPost('loan_date');
        $dueDate  = $this->request->getPost('due_date');
        $bookIds  = $this->request->getPost('book_id');
        $quantities = $this->request->getPost('quantity');

        // Validasi anggota
        $member = $this->memberModel->find($memberId);

        if (! $member || $member['status'] !== 'active') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Anggota tidak ditemukan atau tidak aktif.');
        }

        // Validasi tanggal
        $validLoanDate = $loanDate
            && \DateTime::createFromFormat('!Y-m-d', $loanDate);

        $validDueDate = $dueDate
            && \DateTime::createFromFormat('!Y-m-d', $dueDate);

        if (! $validLoanDate || ! $validDueDate || $dueDate < $loanDate) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tanggal peminjaman atau jatuh tempo tidak valid.');
        }

        // Validasi daftar buku
        if (
            ! is_array($bookIds) ||
            ! is_array($quantities) ||
            count($bookIds) === 0 ||
            count($bookIds) !== count($quantities)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Pilih minimal satu buku.');
        }

        $items = [];
        $usedBookIds = [];

        foreach ($bookIds as $index => $bookId) {
            $bookId = (int) $bookId;
            $quantity = filter_var(
                $quantities[$index],
                FILTER_VALIDATE_INT
            );

            if (
                $bookId <= 0 ||
                $quantity === false ||
                $quantity <= 0 ||
                in_array($bookId, $usedBookIds, true)
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Pilihan buku atau jumlahnya tidak valid. Pastikan buku tidak dipilih dua kali.');
            }

            $usedBookIds[] = $bookId;

            $items[] = [
                'book_id' => $bookId,
                'quantity' => $quantity,
            ];
        }

        $db = db_connect();
        $db->transBegin();

        try {
            // Membuat kode peminjaman unik
            $loanCode = 'LBR-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3)));

            $loanId = $this->loanModel->insert([
                'member_id'   => $memberId,
                'processed_by' => session()->get('user_id'),
                'loan_code'   => $loanCode,
                'loan_date'   => $loanDate,
                'due_date'    => $dueDate,
                'status'      => 'active',
                'notes'       => trim((string) $this->request->getPost('notes')),
            ]);

            if (! $loanId) {
                throw new \RuntimeException('Transaksi peminjaman gagal disimpan.');
            }

            foreach ($items as $item) {
                // Mengunci data buku selama proses transaksi
                $book = $db->query(
                    'SELECT id, title, available_stock, status
                     FROM books
                     WHERE id = ?
                     FOR UPDATE',
                    [$item['book_id']]
                )->getRowArray();

                if (! $book || $book['status'] !== 'active') {
                    throw new \RuntimeException('Buku tidak ditemukan atau sedang nonaktif.');
                }

                if ((int) $book['available_stock'] < $item['quantity']) {
                    throw new \RuntimeException(
                        'Stok buku "' . $book['title'] . '" tidak mencukupi.'
                    );
                }

                // Mengurangi stok tersedia
                $updated = $db->table('books')
                    ->where('id', $item['book_id'])
                    ->where('available_stock >=', $item['quantity'])
                    ->set(
                        'available_stock',
                        'available_stock - ' . $item['quantity'],
                        false
                    )
                    ->update();

                if (! $updated || $db->affectedRows() !== 1) {
                    throw new \RuntimeException('Gagal memperbarui stok buku.');
                }

                // Menyimpan detail peminjaman
                $detailId = $this->loanDetailModel->insert([
                    'loan_id'          => $loanId,
                    'book_id'          => $item['book_id'],
                    'quantity'         => $item['quantity'],
                    'returned_quantity' => 0,
                    'status'           => 'borrowed',
                ]);

                if (! $detailId) {
                    throw new \RuntimeException('Detail peminjaman gagal disimpan.');
                }
            }

            // Mencatat aktivitas peminjaman
$logged = $this->activityLogModel->insert([
    'user_id'     => session()->get('user_id'),
    'action'      => 'Peminjaman',
    'description' => 'Petugas membuat transaksi peminjaman '
        . $loanCode . ' untuk anggota '
        . $member['name'],
    'created_at'  => date('Y-m-d H:i:s'),
]);

if (! $logged) {
    throw new \RuntimeException(
        'Aktivitas peminjaman gagal dicatat.'
    );
}

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();

            return redirect()->to(site_url('petugas/loans'))
                ->with('success', 'Peminjaman berhasil disimpan. Kode: ' . $loanCode);

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Peminjaman gagal: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}