<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> | LIBRARIA</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: "Segoe UI", sans-serif;
            background: #E7E1D5;
            color: #252B27;
            min-height: 100vh;
        }


/* SIDEBAR ADMIN */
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
    box-sizing: border-box;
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

/* RESPONSIVE */
@media (max-width: 768px) {
    .sidebar {
        position: relative;
        width: 100%;
        min-height: auto;
    }

    .brand-sub {
        margin-bottom: 20px;
    }

    .main {
        margin-left: 0 !important;
    }
}


        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .container {
            max-width: 1350px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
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
            gap: 18px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: #F4F0E8;
            border: 1px solid #D8D0C0;
            border-radius: 10px;
            padding: 22px;
        }

        .summary-card small {
            color: #69766B;
        }

        .summary-card h2 {
            color: #14251F;
            font-size: 29px;
            margin-top: 10px;
        }

        .panel {
            background: #F4F0E8;
            border: 1px solid #D8D0C0;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 22px;
        }

        .panel h3 {
            color: #14251F;
            margin-bottom: 18px;
        }

        .filter-form {
            display: flex;
            align-items: end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .filter-group label {
            color: #69766B;
            font-size: 12px;
        }

        input[type="date"] {
            padding: 11px;
            border: 1px solid #D8D0C0;
            border-radius: 6px;
            font-family: inherit;
        }

        button, .reset {
            border: none;
            padding: 12px 17px;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            text-decoration: none;
        }

        .primary {
            background: #14251F;
            color: #E7E1D5;
        }

        .primary:hover {
            background: #69766B;
        }

        .reset {
            background: #D8D0C0;
            color: #252B27;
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
            background: #D8D0C0;
            color: #252B27;
            font-size: 11px;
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

        .alert {
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
            background: #F2DEDA;
            color: #8A3328;
            font-size: 13px;
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 0;
                padding: 20px;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .filter-form {
                align-items: stretch;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<?= view('admin/partials/sidebar', [
    'activeMenu' => 'transactions'
]) ?>

<main class="main">
    <div class="container">

        <div class="header">
            <h1>Laporan Transaksi</h1>
            <p>Pemantauan seluruh transaksi peminjaman dan pengembalian LIBRARIA</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <section class="summary">
            <div class="summary-card">
                <small>Total Transaksi Peminjaman</small>
                <h2><?= esc($totalLoans) ?></h2>
            </div>

            <div class="summary-card">
                <small>Total Transaksi Pengembalian</small>
                <h2><?= esc($totalReturns) ?></h2>
            </div>
        </section>

        <section class="panel">
            <h3>Filter Periode Transaksi</h3>

            <form action="<?= site_url('admin/reports/transactions') ?>"
                  method="get"
                  class="filter-form">

                <div class="filter-group">
                    <label for="start_date">Tanggal Awal</label>
                    <input type="date"
                           id="start_date"
                           name="start_date"
                           value="<?= esc($startDate ?? '') ?>">
                </div>

                <div class="filter-group">
                    <label for="end_date">Tanggal Akhir</label>
                    <input type="date"
                           id="end_date"
                           name="end_date"
                           value="<?= esc($endDate ?? '') ?>">
                </div>

                <button type="submit" class="primary">
                    Terapkan Filter
                </button>

                <a href="<?= site_url('admin/reports/transactions') ?>"
                   class="reset">
                    Reset
                </a>
            </form>
        </section>

        <section class="panel">
            <h3>Daftar Seluruh Transaksi</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Transaksi</th>
                            <th>Jenis</th>
                            <th>Anggota</th>
                            <th>Tanggal</th>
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
                                    Tidak ada transaksi pada periode ini.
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