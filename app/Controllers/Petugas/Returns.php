<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\ReturnModel;
use App\Models\ReturnDetail;
use App\Models\ActivityLog;

class Returns extends BaseController
{
    protected $loanModel;
    protected $loanDetailModel;
    protected $returnModel;
    protected $returnDetailModel;
    protected $activityLogModel;

    public function __construct()
    {
        $this->loanModel         = new Loan();
        $this->loanDetailModel   = new LoanDetail();
        $this->returnModel       = new ReturnModel();
        $this->returnDetailModel = new ReturnDetail();
        $this->activityLogModel = new ActivityLog();
    }

    // Menampilkan halaman pencarian peminjaman
    public function index()
    {
        $loanCode = trim((string) $this->request->getGet('loan_code'));
        $loan = null;
        $details = [];

        if ($loanCode !== '') {
            $loan = $this->loanModel
                ->select('loans.*, members.member_code, members.name AS member_name')
                ->join('members', 'members.id = loans.member_id')
                ->where('loans.loan_code', $loanCode)
                ->first();

            if ($loan) {
                $details = $this->loanDetailModel
                    ->select('loan_details.*, books.title, books.available_stock')
                    ->join('books', 'books.id = loan_details.book_id')
                    ->where('loan_details.loan_id', $loan['id'])
                    ->orderBy('loan_details.id', 'ASC')
                    ->findAll();
            }
        }

        return view('petugas/returns/index', [
            'title'      => 'Pengembalian Buku',
            'loanCode'   => $loanCode,
            'loan'       => $loan,
            'details'    => $details,
            'activeMenu' => 'returns',
        ]);
    }

    // Memproses pengembalian buku
    public function create()
    {
        $loanId = (int) $this->request->getPost('loan_id');
        $detailIds = $this->request->getPost('loan_detail_id');
        $quantities = $this->request->getPost('quantity');

        if (
            $loanId <= 0 ||
            ! is_array($detailIds) ||
            ! is_array($quantities) ||
            count($detailIds) === 0 ||
            count($detailIds) !== count($quantities)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data pengembalian tidak valid.');
        }

        $items = [];
        $usedIds = [];

        foreach ($detailIds as $index => $detailId) {
            $detailId = (int) $detailId;
            $quantity = filter_var(
                $quantities[$index],
                FILTER_VALIDATE_INT
            );

            if (
                $detailId <= 0 ||
                $quantity === false ||
                $quantity < 0 ||
                in_array($detailId, $usedIds, true)
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Detail buku atau jumlah pengembalian tidak valid.');
            }

            $usedIds[] = $detailId;

            if ($quantity > 0) {
                $items[] = [
                    'loan_detail_id' => $detailId,
                    'quantity'       => $quantity,
                ];
            }
        }

        if (count($items) === 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Masukkan jumlah buku yang akan dikembalikan.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            // Mengunci transaksi peminjaman
            $loan = $db->query(
                'SELECT id, loan_code, status
                 FROM loans
                 WHERE id = ?
                 FOR UPDATE',
                [$loanId]
            )->getRowArray();

            if (! $loan || $loan['status'] !== 'active') {
                throw new \RuntimeException(
                    'Transaksi tidak ditemukan atau sudah selesai.'
                );
            }

            // Membuat kode pengembalian
            $returnCode = 'RET-' . date('YmdHis') . '-'
                . strtoupper(bin2hex(random_bytes(3)));

            $returnId = $this->returnModel->insert([
                'processed_by' => session()->get('user_id'),
                'return_code'  => $returnCode,
                'return_date'  => date('Y-m-d H:i:s'),
                'notes'        => trim((string) $this->request->getPost('notes')),
            ]);

            if (! $returnId) {
                throw new \RuntimeException(
                    'Transaksi pengembalian gagal disimpan.'
                );
            }

            foreach ($items as $item) {
                // Mengunci detail peminjaman
                $detail = $db->query(
                    'SELECT id, loan_id, book_id, quantity,
                            returned_quantity, status
                     FROM loan_details
                     WHERE id = ? AND loan_id = ?
                     FOR UPDATE',
                    [$item['loan_detail_id'], $loanId]
                )->getRowArray();

                if (! $detail) {
                    throw new \RuntimeException(
                        'Detail peminjaman tidak ditemukan.'
                    );
                }

                $remaining = (int) $detail['quantity']
                    - (int) $detail['returned_quantity'];

                if (
                    $item['quantity'] <= 0 ||
                    $item['quantity'] > $remaining
                ) {
                    throw new \RuntimeException(
                        'Jumlah pengembalian melebihi sisa buku yang dipinjam.'
                    );
                }

                // Menyimpan detail pengembalian
                $returnDetailId = $this->returnDetailModel->insert([
                    'return_id'      => $returnId,
                    'loan_detail_id' => $detail['id'],
                    'quantity'       => $item['quantity'],
                    'created_at'     => date('Y-m-d H:i:s'),
                ]);

                if (! $returnDetailId) {
                    throw new \RuntimeException(
                        'Detail pengembalian gagal disimpan.'
                    );
                }

                // Memperbarui jumlah yang sudah dikembalikan
                $newReturned = (int) $detail['returned_quantity']
                    + $item['quantity'];

                $newStatus = $newReturned >= (int) $detail['quantity']
                    ? 'returned'
                    : 'borrowed';

                $updatedDetail = $this->loanDetailModel->update(
                    $detail['id'],
                    [
                        'returned_quantity' => $newReturned,
                        'status'            => $newStatus,
                    ]
                );

                if (! $updatedDetail) {
                    throw new \RuntimeException(
                        'Status detail peminjaman gagal diperbarui.'
                    );
                }

                // Menambahkan stok buku yang dikembalikan
                $updatedBook = $db->table('books')
                    ->where('id', $detail['book_id'])
                    ->set(
                        'available_stock',
                        'available_stock + ' . $item['quantity'],
                        false
                    )
                    ->update();

                if (! $updatedBook || $db->affectedRows() !== 1) {
                    throw new \RuntimeException(
                        'Stok buku gagal diperbarui.'
                    );
                }
            }

            // Memeriksa apakah semua buku sudah dikembalikan
            $outstanding = $db->table('loan_details')
                ->where('loan_id', $loanId)
                ->where('returned_quantity < quantity')
                ->countAllResults();

            if ($outstanding === 0) {
                $this->loanModel->update($loanId, [
                    'status' => 'completed',
                ]);
            }


// Mencatat aktivitas pengembalian
$logged = $this->activityLogModel->insert([
    'user_id'     => session()->get('user_id'),
    'action'      => 'Pengembalian',
    'description' => 'Petugas memproses pengembalian '
        . $returnCode . ' untuk peminjaman '
        . $loan['loan_code'],
    'created_at'  => date('Y-m-d H:i:s'),
]);

if (! $logged) {
    throw new \RuntimeException(
        'Aktivitas pengembalian gagal dicatat.'
    );
}


            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi database gagal.'
                );
            }

            $db->transCommit();

            return redirect()->to(
                site_url('petugas/returns?loan_code=' . urlencode($loan['loan_code']))
            )->with(
                'success',
                'Pengembalian berhasil disimpan. Kode: ' . $returnCode
            );

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Pengembalian gagal: ' . $e->getMessage()
            );

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
