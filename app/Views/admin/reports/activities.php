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

        /* SIDEBAR */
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

        /* MAIN */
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

        /* SUMMARY */
        .summary-card {
            background: #F4F0E8;
            border: 1px solid #D8D0C0;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 22px;
        }

        .summary-card small {
            color: #69766B;
        }

        .summary-card h2 {
            color: #14251F;
            font-size: 29px;
            margin-top: 10px;
        }

        /* PANEL */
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

        /* FILTER */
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

        /* TABLE */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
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
            vertical-align: top;
        }

        tr:hover td {
            background: #EAE5DA;
        }

        .action {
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

        @media(max-width: 768px) {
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
        }
    </style>
</head>

<body>

<?= view('admin/partials/sidebar', [
    'activeMenu' => 'activities'
]) ?>

<main class="main">
    <div class="container">

        <div class="header">
            <h1>Laporan Activity Logs</h1>
            <p>Pemantauan seluruh aktivitas pengguna LIBRARIA</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="summary-card">
            <small>Total Aktivitas Tercatat</small>
            <h2><?= count($activities) ?></h2>
        </div>

        <section class="panel">
            <h3>Filter Periode Aktivitas</h3>

            <form action="<?= site_url('admin/reports/activities') ?>"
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

                <a href="<?= site_url('admin/reports/activities') ?>"
                   class="reset">
                    Reset
                </a>
            </form>
        </section>

        <section class="panel">
            <h3>Daftar Seluruh Aktivitas</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pengguna</th>
                            <th>Jenis Aktivitas</th>
                            <th>Deskripsi</th>
                            <th>Waktu Aktivitas</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (! empty($activities)): ?>

                            <?php foreach ($activities as $index => $activity): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <strong>
                                            <?= esc($activity['user_name'] ?? 'Pengguna tidak tersedia') ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="action">
                                            <?= esc($activity['action']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= esc($activity['description'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= esc($activity['created_at']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="empty">
                                    Belum ada aktivitas pada periode ini.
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