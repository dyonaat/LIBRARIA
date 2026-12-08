<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class TransactionReport extends BaseController
{
    
public function index()
{
    $db = db_connect();

    $startDate = $this->request->getGet('start_date');
    $endDate   = $this->request->getGet('end_date');

    // Validasi format tanggal
    $validDate = function ($date) {
        if (! $date) {
            return true;
        }

        $parsed = \DateTime::createFromFormat('!Y-m-d', $date);

        return $parsed && $parsed->format('Y-m-d') === $date;
    };

    if (! $validDate($startDate) || ! $validDate($endDate)) {
        return redirect()->back()
            ->with('error', 'Format tanggal tidak valid.');
    }

    if ($startDate && $endDate && $startDate > $endDate) {
        return redirect()->back()
            ->with('error', 'Tanggal awal tidak boleh melebihi tanggal akhir.');
    }

    // Jika filter kosong, ambil seluruh periode data
    $tanggalMulai = $startDate ?: '1000-01-01';
    $tanggalAkhir = $endDate ?: '9999-12-31';

    // Panggil Stored Procedure peminjaman
    $loanResult = $db->query(
        'CALL sp_laporan_peminjaman(?, ?)',
        [$tanggalMulai, $tanggalAkhir]
    );

    $loanRows = $loanResult->getResultArray();
    $loanResult->freeResult();

    // Panggil Stored Procedure pengembalian
    $returnResult = $db->query(
        'CALL sp_laporan_pengembalian(?, ?)',
        [$tanggalMulai, $tanggalAkhir]
    );

    $returnRows = $returnResult->getResultArray();
    $returnResult->freeResult();

    // Kelompokkan data peminjaman berdasarkan kode transaksi
    $loanGroups = [];

    foreach ($loanRows as $row) {
        $code = $row['loan_code'];

        if (! isset($loanGroups[$code])) {
            $loanGroups[$code] = [
                'transaction_code' => $code,
                'transaction_type' => 'Peminjaman',
                'member_name'      => $row['nama_anggota'],
                'member_code'      => $row['member_code'],
                'officer_name'     => '-',
                'transaction_date' => $row['loan_date'],
                'total_books'      => 0,
                'status'           => $row['status_peminjaman'],
            ];
        }

        $loanGroups[$code]['total_books'] += (int) $row['quantity'];
    }

    // Kelompokkan data pengembalian berdasarkan kode transaksi
    $returnGroups = [];

    foreach ($returnRows as $row) {
        $code = $row['return_code'];

        if (! isset($returnGroups[$code])) {
            $returnGroups[$code] = [
                'transaction_code' => $code,
                'transaction_type' => 'Pengembalian',
                'member_name'      => $row['nama_anggota'],
                'member_code'      => $row['member_code'],
                'officer_name'     => '-',
                'transaction_date' => $row['return_date'],
                'total_books'      => 0,
                'status'           => 'completed',
            ];
        }

        $returnGroups[$code]['total_books'] +=
            (int) $row['jumlah_dikembalikan'];
    }

    // Gabungkan kedua jenis transaksi
    $transactions = array_merge(
        array_values($loanGroups),
        array_values($returnGroups)
    );

    // Urutkan dari transaksi terbaru
    usort($transactions, function ($a, $b) {
        return strtotime($b['transaction_date'])
            <=> strtotime($a['transaction_date']);
    });

    return view('admin/reports/transactions', [
        'title'        => 'Laporan Transaksi',
        'transactions' => $transactions,
        'totalLoans'   => count($loanGroups),
        'totalReturns' => count($returnGroups),
        'startDate'    => $startDate,
        'endDate'      => $endDate,
        'activeMenu'   => 'transactions',
    ]);
}

}