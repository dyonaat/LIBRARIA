<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> | LIBRARIA</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", sans-serif;
            background: #E7E1D5;
            color: #252B27;
            min-height: 100vh;
        }


.sidebar {
    width: 250px;
    min-height: 100vh;
    background: #14251F;
    color: #E7E1D5;
    position: fixed;
    top: 0;
    left: 0;
    padding: 28px 20px;
    z-index: 10;
}

.brand {
    color: #D8D0C0;
    font-size: 25px;
    letter-spacing: 4px;
}

.brand-sub {
    color: #A58D65;
    font-size: 10px;
    letter-spacing: 2px;
    margin: 8px 0 45px;
}

.menu-title {
    color: #A58D65;
    font-size: 11px;
    margin: 25px 0 12px;
    letter-spacing: 1px;
}

.menu a {
    display: block;
    color: #D8D0C0;
    text-decoration: none;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 5px;
    font-size: 14px;
}

.menu a:hover,
.menu a.active {
    background: #69766B;
    color: white;
}


        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .container {
            max-width: 1300px;
            margin: auto;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #14251F;
            font-size: 27px;
        }

        .header p {
            color: #69766B;
            margin-top: 6px;
            font-size: 13px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: #F4F0E8;
            border: 1px solid #D8D0C0;
            border-radius: 12px;
            padding: 23px;
        }

        .summary-card p {
            color: #69766B;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .summary-card h2 {
            color: #14251F;
            font-size: 30px;
        }

        .panel {
            background: #F4F0E8;
            border: 1px solid #D8D0C0;
            border-radius: 12px;
            padding: 25px;
        }

        .panel h3 {
            color: #14251F;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th {
            background: #14251F;
            color: #E7E1D5;
            padding: 14px;
            text-align: left;
            font-size: 12px;
            font-weight: 500;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #D8D0C0;
            font-size: 13px;
        }

        tr:hover td {
            background: #EAE5DA;
        }

        .code {
            color: #14251F;
            font-weight: 700;
        }

        .type {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            background: #D8D0C0;
            color: #252B27;
        }

        .type-return {
            background: #DCE5DA;
            color: #294438;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #DCE5DA;
            color: #294438;
            font-size: 11px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #69766B;
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 20px;
            }

            .sidebar {
    position: relative;
    width: 100%;
    min-height: auto;
}

.brand-sub {
    margin-bottom: 20px;
}

            .summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<?= $this->include('petugas/partials/sidebar') ?>

<main class="main">
    <div class="container">

        <div class="header">
            <h1>Riwayat Transaksi</h1>
            <p>Catatan seluruh aktivitas peminjaman dan pengembalian buku LIBRARIA</p>
        </div>

        <div class="summary">
            <div class="summary-card">
                <p>Total Transaksi Peminjaman</p>
                <h2><?= esc($totalLoans) ?></h2>
            </div>

            <div class="summary-card">
                <p>Total Transaksi Pengembalian</p>
                <h2><?= esc($totalReturns) ?></h2>
            </div>
        </div>

        <section class="panel">

            <h3>Daftar Seluruh Transaksi</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Transaksi</th>
                            <th>Jenis Transaksi</th>
                            <th>Anggota</th>
                            <th>Petugas</th>
                            <th>Tanggal Transaksi</th>
                            <th>Jumlah Buku</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (! empty($transactions)): ?>

                            <?php foreach ($transactions as $index => $transaction): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td class="code">
                                        <?= esc($transaction['transaction_code']) ?>
                                    </td>

                                    <td>
                                        <?php if ($transaction['transaction_type'] === 'Pengembalian'): ?>
                                            <span class="type type-return">
                                                Pengembalian
                                            </span>
                                        <?php else: ?>
                                            <span class="type">
                                                Peminjaman
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= esc($transaction['member_name']) ?>
                                        </strong>
                                        <br>
                                        <small>
                                            <?= esc($transaction['member_code']) ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?= esc($transaction['officer_name']) ?>
                                    </td>

                                    <td>
                                        <?= esc($transaction['transaction_date']) ?>
                                    </td>

                                    <td>
                                        <?= esc($transaction['total_books']) ?>
                                    </td>

                                    <td>
                                        <span class="status">
                                            <?= esc(ucfirst($transaction['status'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8" class="empty">
                                    Belum ada riwayat transaksi.
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

    </div>
</main>

</body>
</html>