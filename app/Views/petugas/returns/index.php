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
            max-width: 1150px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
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

        .search-form {
            display: flex;
            gap: 12px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 13px;
            border: 1px solid #D8D0C0;
            border-radius: 7px;
            font-family: inherit;
        }

        button {
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .primary {
            background: #14251F;
            color: #E7E1D5;
            padding: 12px 18px;
            border-radius: 7px;
        }

        .primary:hover {
            background: #69766B;
        }

        .secondary {
            background: #D8D0C0;
            color: #252B27;
            padding: 12px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }

        .alert {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #DCE5DA;
            color: #294438;
        }

        .error {
            background: #F2DEDA;
            color: #8A3328;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .info-item {
            padding: 13px;
            background: #EAE5DA;
            border-radius: 7px;
        }

        .info-item small {
            display: block;
            color: #69766B;
            margin-bottom: 5px;
        }

        .info-item strong {
            color: #14251F;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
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

        .quantity {
            width: 100px;
            padding: 9px;
            border: 1px solid #D8D0C0;
            border-radius: 6px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #DCE5DA;
            color: #294438;
            font-size: 11px;
        }

        .status-complete {
            background: #D8D0C0;
            color: #252B27;
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        textarea {
            width: 100%;
            min-height: 75px;
            padding: 12px;
            border: 1px solid #D8D0C0;
            border-radius: 7px;
            resize: vertical;
            font-family: inherit;
        }

        .empty {
            padding: 25px;
            text-align: center;
            color: #69766B;
        }

        @media(max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .brand-sub {
                margin-bottom: 20px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .search-form {
                flex-direction: column;
            }

            .info-grid {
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
            <div>
                <h1>Pengembalian Buku</h1>
                <p>Cari transaksi peminjaman dan proses pengembalian buku</p>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <section class="panel">
            <h3>Cari Peminjaman</h3>

            <form action="<?= site_url('petugas/returns') ?>"
                  method="get"
                  class="search-form">

                <input
                    type="text"
                    name="loan_code"
                    placeholder="Masukkan kode peminjaman..."
                    value="<?= esc($loanCode) ?>"
                    required
                >

                <button type="submit" class="primary">
                    Cari Transaksi
                </button>
            </form>
        </section>

        <?php if ($loanCode !== '' && ! $loan): ?>
            <section class="panel">
                <div class="empty">
                    Transaksi peminjaman dengan kode
                    <strong><?= esc($loanCode) ?></strong>
                    tidak ditemukan.
                </div>
            </section>
        <?php endif; ?>

        <?php if ($loan): ?>

            <section class="panel">
                <h3>Informasi Peminjaman</h3>

                <div class="info-grid">
                    <div class="info-item">
                        <small>Kode Peminjaman</small>
                        <strong><?= esc($loan['loan_code']) ?></strong>
                    </div>

                    <div class="info-item">
                        <small>Nama Anggota</small>
                        <strong>
                            <?= esc($loan['member_name']) ?>
                            (<?= esc($loan['member_code']) ?>)
                        </strong>
                    </div>

                    <div class="info-item">
                        <small>Tanggal Pinjam</small>
                        <strong><?= esc($loan['loan_date']) ?></strong>
                    </div>

                    <div class="info-item">
                        <small>Jatuh Tempo</small>
                        <strong><?= esc($loan['due_date']) ?></strong>
                    </div>

                    <div class="info-item">
                        <small>Status Transaksi</small>
                        <strong><?= esc(ucfirst($loan['status'])) ?></strong>
                    </div>
                </div>
            </section>

            <section class="panel">
                <h3>Daftar Buku</h3>

                <?php if ($loan['status'] === 'active'): ?>

                    <form action="<?= site_url('petugas/returns') ?>"
                          method="post">

                        <?= csrf_field() ?>

                        <input type="hidden"
                               name="loan_id"
                               value="<?= esc($loan['id']) ?>">

                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Judul Buku</th>
                                        <th>Dipinjam</th>
                                        <th>Sudah Kembali</th>
                                        <th>Sisa Pinjaman</th>
                                        <th>Jumlah Dikembalikan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach ($details as $detail): ?>
                                        <?php
                                            $remaining = (int) $detail['quantity']
                                                - (int) $detail['returned_quantity'];
                                        ?>

                                        <?php if ($remaining > 0): ?>
                                            <tr>
                                                <td>
                                                    <strong>
                                                        <?= esc($detail['title']) ?>
                                                    </strong>
                                                </td>

                                                <td><?= esc($detail['quantity']) ?></td>

                                                <td>
                                                    <?= esc($detail['returned_quantity']) ?>
                                                </td>

                                                <td><?= $remaining ?></td>

                                                <td>
                                                    <input
                                                        type="hidden"
                                                        name="loan_detail_id[]"
                                                        value="<?= esc($detail['id']) ?>"
                                                    >

                                                    <input
                                                        type="number"
                                                        name="quantity[]"
                                                        class="quantity"
                                                        min="0"
                                                        max="<?= $remaining ?>"
                                                        value="0"
                                                    >
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div style="margin-top: 22px;">
                            <label for="notes">
                                Catatan Pengembalian
                            </label>

                            <textarea
                                name="notes"
                                id="notes"
                                placeholder="Catatan tambahan (opsional)"
                            ></textarea>
                        </div>

                        <div class="form-footer">
                            <small style="color:#69766B;">
                                Isi jumlah buku yang benar-benar dikembalikan.
                                Kosongkan dengan nilai 0 jika belum kembali.
                            </small>

                            <button type="submit" class="primary">
                                Proses Pengembalian
                            </button>
                        </div>
                    </form>

                <?php else: ?>

                    <div class="empty">
                        Semua buku pada transaksi ini sudah dikembalikan.
                    </div>

                <?php endif; ?>

                <?php if ($loan['status'] === 'completed'): ?>
                    <div style="margin-top:15px;">
                        <span class="status status-complete">
                            Transaksi Selesai
                        </span>
                    </div>
                <?php endif; ?>

            </section>

        <?php endif; ?>

    </div>
</main>

</body>
</html>
