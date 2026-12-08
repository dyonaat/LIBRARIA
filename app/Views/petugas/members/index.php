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
        }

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

        .panel {
            background: #F4F0E8;
            border: 1px solid #D8D0C0;
            border-radius: 12px;
            padding: 25px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .search-form {
            display: flex;
            gap: 8px;
        }

        input {
            padding: 11px 13px;
            border: 1px solid #D8D0C0;
            border-radius: 6px;
            font-family: inherit;
        }

        button, .btn {
            border: none;
            padding: 11px 16px;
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

        .secondary {
            background: #D8D0C0;
            color: #252B27;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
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

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .active-status {
            background: #DCE5DA;
            color: #294438;
        }

        .inactive-status {
            background: #F2DEDA;
            color: #8A3328;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #69766B;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<?= view('petugas/partials/sidebar', [
    'activeMenu' => 'members'
]) ?>

<main class="main">
    <div class="container">

        <div class="header">
            <h1>Data Anggota Perpustakaan</h1>
            <p>Informasi anggota terdaftar di perpustakaan LIBRARIA</p>
        </div>

        <section class="panel">

            <div class="toolbar">
                <h3>Daftar Anggota</h3>

                <form action="<?= site_url('petugas/members') ?>"
                      method="get"
                      class="search-form">

                    <input type="text"
                           name="keyword"
                           placeholder="Cari kode, nama, atau telepon..."
                           value="<?= esc($keyword ?? '') ?>">

                    <button type="submit" class="primary">
                        Cari
                    </button>

                    <a href="<?= site_url('petugas/members') ?>"
                       class="btn secondary">
                        Reset
                    </a>
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Anggota</th>
                            <th>Nama Anggota</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (! empty($members)): ?>

                            <?php foreach ($members as $index => $member): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <strong>
                                            <?= esc($member['member_code']) ?>
                                        </strong>
                                    </td>

                                    <td><?= esc($member['name']) ?></td>

                                    <td><?= esc($member['phone'] ?? '-') ?></td>

                                    <td><?= esc($member['email'] ?? '-') ?></td>

                                    <td><?= esc($member['registered_at']) ?></td>

                                    <td>
                                        <?php if ($member['status'] === 'active'): ?>
                                            <span class="status active-status">
                                                Aktif
                                            </span>
                                        <?php else: ?>
                                            <span class="status inactive-status">
                                                Nonaktif
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada data anggota perpustakaan.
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