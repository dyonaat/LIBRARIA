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
            font-family: "Segoe UI", Arial, sans-serif;
            background: #E7E1D5;
            color: #252B27;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            overflow-y: auto;
            background: #14251F;
            color: #E7E1D5;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 20px;
            z-index: 10;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #69766B;
            border-radius: 10px;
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
            transition: background .2s ease;
        }

        .menu a:hover,
        .menu a.active {
            background: #69766B;
            color: white;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            padding: 38px;
        }

        .container {
            max-width: 1400px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .header h1 {
            color: #14251F;
            font-size: 28px;
            font-weight: 700;
        }

        .header p {
            color: #69766B;
            margin-top: 7px;
            font-size: 13px;
        }

        /* PANEL */
        .panel {
            background: #F4F0E8;
            border: 1px solid #D8D0C0;
            border-radius: 13px;
            padding: 28px;
            box-shadow: 0 5px 18px rgba(20, 37, 31, .04);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .toolbar h3 {
            color: #14251F;
            font-size: 18px;
            font-weight: 650;
        }

        /* BUTTONS */
        button,
        .btn {
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 36px;
            white-space: nowrap;
            transition: background .2s ease, transform .2s ease;
        }

        button:hover,
        .btn:hover {
            transform: translateY(-1px);
        }

        .primary {
            background: #14251F;
            color: #E7E1D5;
        }

        .primary:hover {
            background: #69766B;
        }

        .secondary {
            background: #D8D0C0;
            color: #252B27;
        }

        .secondary:hover {
            background: #C8BEAA;
        }

        .edit {
            background: #DCE5DA;
            color: #294438;
        }

        .edit:hover {
            background: #C8D8C7;
        }

        .status-button {
            background: #EADFCB;
            color: #72572F;
        }

        .status-button:hover {
            background: #DED0B4;
        }

        .delete-button {
            background: #F2DEDA;
            color: #8A3328;
        }

        .delete-button:hover {
            background: #E8C5BE;
        }

        /* SEARCH */
        .search-form {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .search-form input {
            width: 260px;
            max-width: 100%;
            min-height: 38px;
            padding: 10px 13px;
            border: 1px solid #D8D0C0;
            border-radius: 6px;
            background: #FFFDF9;
            color: #252B27;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        .search-form input:focus {
            border-color: #A58D65;
            box-shadow: 0 0 0 3px rgba(165, 141, 101, .12);
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        thead th {
            background: #14251F;
            color: #E7E1D5;
            padding: 15px 14px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        thead th:first-child {
            border-radius: 7px 0 0 0;
            text-align: center;
            width: 55px;
        }

        thead th:last-child {
            border-radius: 0 7px 0 0;
            text-align: center;
            min-width: 310px;
        }

        tbody td {
            padding: 16px 14px;
            border-bottom: 1px solid #D8D0C0;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr {
            transition: background .2s ease;
        }

        tbody tr:hover {
            background: #EAE5DA;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody td:first-child {
            text-align: center;
            color: #69766B;
        }

        tbody td strong {
            color: #14251F;
            font-weight: 650;
        }

        /* STATUS BADGE */
        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .active-status {
            background: #DCE5DA;
            color: #294438;
        }

        .inactive-status {
            background: #F2DEDA;
            color: #8A3328;
        }

        /* ACTION BUTTONS */
        .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .action-buttons form {
            display: inline-flex;
            margin: 0;
        }

        /* ALERT */
        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #DCE5DA;
            color: #294438;
            border: 1px solid #C5D7C3;
        }

        .error {
            background: #F2DEDA;
            color: #8A3328;
            border: 1px solid #E8C5BE;
        }

        /* EMPTY DATA */
        .empty {
            text-align: center;
            padding: 35px !important;
            color: #69766B;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .main {
                padding: 25px;
            }

            .panel {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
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
            }

            .toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                flex: 1;
                width: 100%;
            }

            .panel {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <?= view('admin/partials/sidebar', [
        'activeMenu' => 'staff'
    ]) ?>

    <!-- MAIN CONTENT -->
    <main class="main">
        <div class="container">

            <!-- HEADER -->
            <div class="header">
                <div>
                    <h1>Manajemen Akun Petugas</h1>
                    <p>Kelola akun pengguna Petugas LIBRARIA</p>
                </div>

                <a href="<?= site_url('admin/staff/new') ?>"
                   class="btn primary">
                    + Tambah Petugas
                </a>
            </div>

            <!-- NOTIFIKASI BERHASIL -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert success">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <!-- NOTIFIKASI ERROR -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert error">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <!-- PANEL DATA PETUGAS -->
            <section class="panel">

                <div class="toolbar">
                    <h3>Daftar Akun Petugas</h3>

                    <!-- FORM PENCARIAN -->
                    <form action="<?= site_url('admin/staff') ?>"
                          method="get"
                          class="search-form">

                        <input
                            type="text"
                            name="keyword"
                            placeholder="Cari nama atau username..."
                            value="<?= esc($keyword ?? '') ?>"
                        >

                        <button type="submit" class="primary">
                            Cari
                        </button>

                        <a href="<?= site_url('admin/staff') ?>"
                           class="btn secondary">
                            Reset
                        </a>
                    </form>
                </div>

                <!-- TABEL PETUGAS -->
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Petugas</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (! empty($staff)): ?>

                                <?php foreach ($staff as $index => $person): ?>

                                    <tr>
                                        <!-- NOMOR -->
                                        <td>
                                            <?= $index + 1 ?>
                                        </td>

                                        <!-- NAMA -->
                                        <td>
                                            <strong>
                                                <?= esc($person['name']) ?>
                                            </strong>
                                        </td>

                                        <!-- USERNAME -->
                                        <td>
                                            <?= esc($person['username']) ?>
                                        </td>

                                        <!-- EMAIL -->
                                        <td>
                                            <?= esc($person['email'] ?? '-') ?>
                                        </td>

                                        <!-- TELEPON -->
                                        <td>
                                            <?= esc($person['phone'] ?? '-') ?>
                                        </td>

                                        <!-- STATUS -->
                                        <td>
                                            <?php if ($person['status'] === 'active'): ?>

                                                <span class="status active-status">
                                                    Aktif
                                                </span>

                                            <?php else: ?>

                                                <span class="status inactive-status">
                                                    Nonaktif
                                                </span>

                                            <?php endif; ?>
                                        </td>

                                        <!-- AKSI -->
                                        <td>
                                            <div class="action-buttons">

                                                <!-- EDIT -->
                                                <a
                                                    href="<?= site_url('admin/staff/edit/' . $person['id']) ?>"
                                                    class="btn edit">
                                                    Edit
                                                </a>

                                                <!-- AKTIF / NONAKTIF -->
                                                <form
                                                    action="<?= site_url('admin/staff/toggle-status/' . $person['id']) ?>"
                                                    method="post"
                                                    onsubmit="return confirm('Yakin ingin mengubah status akun ini?')">

                                                    <?= csrf_field() ?>

                                                    <button
                                                        type="submit"
                                                        class="status-button">

                                                        <?= $person['status'] === 'active'
                                                            ? 'Nonaktifkan'
                                                            : 'Aktifkan' ?>

                                                    </button>
                                                </form>

                                                <!-- HAPUS -->
                                                <form
                                                    action="<?= site_url('admin/staff/delete/' . $person['id']) ?>"
                                                    method="post"
                                                    onsubmit="return confirm('Yakin ingin menghapus akun Petugas <?= esc($person['name'], 'js') ?>?')">

                                                    <?= csrf_field() ?>

                                                    <button
                                                        type="submit"
                                                        class="btn delete-button">
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="empty">
                                        Belum ada akun Petugas.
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
