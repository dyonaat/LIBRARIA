<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;

class History extends BaseController
{
    public function index()
    {
        $db = db_connect();

        // Mengambil seluruh riwayat peminjaman
        $loans = $db->table('loans')
            ->select("
                loans.loan_code AS transaction_code,
                'Peminjaman' AS transaction_type,
                members.name AS member_name,
                members.member_code,
                users.name AS officer_name,
                loans.loan_date AS transaction_date,
                loans.due_date,
                loans.status,
                COALESCE(SUM(loan_details.quantity), 0) AS total_books
            ")
            ->join('members', 'members.id = loans.member_id')
            ->join('users', 'users.id = loans.processed_by')
            ->join('loan_details', 'loan_details.loan_id = loans.id', 'left')
            ->groupBy('loans.id')
            ->get()
            ->getResultArray();

        // Mengambil seluruh riwayat pengembalian
        $returns = $db->table('returns')
            ->select("
                returns.return_code AS transaction_code,
                'Pengembalian' AS transaction_type,
                members.name AS member_name,
                members.member_code,
                users.name AS officer_name,
                returns.return_date AS transaction_date,
                NULL AS due_date,
                'completed' AS status,
                COALESCE(SUM(return_details.quantity), 0) AS total_books
            ")
            ->join('return_details', 'return_details.return_id = returns.id')
            ->join('loan_details', 'loan_details.id = return_details.loan_detail_id')
            ->join('loans', 'loans.id = loan_details.loan_id')
            ->join('members', 'members.id = loans.member_id')
            ->join('users', 'users.id = returns.processed_by')
            ->groupBy('returns.id')
            ->get()
            ->getResultArray();

        // Menggabungkan kedua jenis transaksi
        $transactions = array_merge($loans, $returns);

        // Mengurutkan transaksi terbaru di bagian atas
        usort($transactions, function ($a, $b) {
            return strtotime($b['transaction_date'])
                <=> strtotime($a['transaction_date']);
        });

        // Menghitung jumlah transaksi
        $totalLoans = count($loans);
        $totalReturns = count($returns);

        return view('petugas/history/index', [
            'title'        => 'Riwayat Transaksi',
            'transactions' => $transactions,
            'totalLoans'   => $totalLoans,
            'totalReturns' => $totalReturns,
            'activeMenu'   => 'history',
        ]);
    }
}
