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
    overflow-y: auto;
}

.brand {
    color: #D8D0C0;
    font-size: 25px;
    letter-spacing: 4px;
    margin-bottom: 8px;
}

.brand-sub {
    color: #A58D65;
    font-size: 10px;
    letter-spacing: 2px;
    margin-bottom: 45px;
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

.menu a.active,
.menu a:hover {
    background: #69766B;
    color: white;
}

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .container {
            max-width: 1250px;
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

        .back {
            color: #E7E1D5;
            background: #14251F;
            padding: 11px 17px;
            text-decoration: none;
            border-radius: 6px;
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
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .search {
            width: 100%;
            max-width: 350px;
            padding: 12px 14px;
            border: 1px solid #D8D0C0;
            border-radius: 7px;
            background: white;
            outline: none;
        }

        .search:focus {
            border-color: #A58D65;
        }

        .add-button {
            display: inline-block;
            background: #14251F;
            color: #E7E1D5;
            padding: 12px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            white-space: nowrap;
        }

        .reset-button {
    display: inline-block;
    background: #D8D0C0;
    color: #252B27;
    padding: 12px 17px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 13px;
    white-space: nowrap;
}

.reset-button:hover {
    background: #A58D65;
    color: #14251F;
}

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
        }

        tr:hover td {
            background: #EAE5DA;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #DCE5DA;
            color: #294438;
            font-size: 11px;
        }

        .count {
            color: #69766B;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #69766B;
        }

        .edit-button {
            display: inline-block;
            padding: 7px 13px;
            background: #A58D65;
            color: #14251F;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }


.delete-button {
    display: inline-block;
    padding: 7px 13px;
    background: #F2DEDA;
    color: #8A3328;
    border: none;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
}


       @media(max-width: 700px) {
    .sidebar {
        position: relative;
        width: 100%;
        min-height: auto;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

    .brand-sub {
        margin-bottom: 20px;
    }

    .header {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .toolbar {
        align-items: stretch;
        flex-direction: column;
    }

    .search {
        max-width: 100%;
    }
}
    </style>
</head>

<body>

<?= view('admin/partials/sidebar', [
    'activeMenu' => 'members'
]) ?>

<main class="main">
    <div class="container">

        <div class="header">
            <div>
                <h1>Data Anggota</h1>
                <p>Manajemen anggota perpustakaan LIBRARIA</p>
            </div>

            <a href="<?= site_url('admin/dashboard') ?>" class="back">
                Kembali
            </a>
        </div>

        <section class="panel">

            <?php if (session()->getFlashdata('success')): ?>
                <p style="background:#DCE5DA; padding:12px; border-radius:7px; margin-bottom:15px;">
                    <?= esc(session()->getFlashdata('success')) ?>
                </p>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <p style="background:#F2DEDA; padding:12px; border-radius:7px; margin-bottom:15px;">
                    <?= esc(session()->getFlashdata('error')) ?>
                </p>
            <?php endif; ?>

            <div class="toolbar">
    <h3>Daftar Anggota</h3>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">

        <form action="<?= site_url('admin/members') ?>" method="get">
            <input
                type="text"
                name="keyword"
                class="search"
                placeholder="Cari nama, kode, atau telepon..."
                value="<?= esc($keyword ?? '') ?>"
            >
        </form>

        <?php if (!empty($keyword)): ?>
            <a href="<?= site_url('admin/members') ?>"
               class="reset-button">
                Reset
            </a>
        <?php endif; ?>

        <a href="<?= site_url('admin/members/new') ?>"
           class="add-button">
            + Tambah Anggota
        </a>

    </div>
</div>

            <p class="count">
                Total anggota: <?= count($members) ?> orang
            </p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Anggota</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($members)): ?>

                            <?php foreach ($members as $index => $member): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <strong><?= esc($member['member_code']) ?></strong>
                                    </td>

                                    <td><?= esc($member['name']) ?></td>

                                    <td><?= esc(ucfirst($member['gender'])) ?></td>

                                    <td><?= esc($member['phone'] ?? '-') ?></td>

                                    <td><?= esc($member['email'] ?? '-') ?></td>

                                    <td><?= esc($member['registered_at']) ?></td>

                                    <td>
                                        <span class="status">
                                            <?= esc(ucfirst($member['status'])) ?>
                                        </span>
                                    </td>

                                    
<td style="text-align:center; white-space:nowrap;">
    <a href="<?= site_url('admin/members/edit/' . $member['id']) ?>"
       class="edit-button">
        Edit
    </a>

    <form action="<?= site_url('admin/members/delete/' . $member['id']) ?>"
          method="post"
          style="display:inline;"
          onsubmit="return confirm('Yakin ingin menghapus anggota <?= esc($member['name'], 'js') ?>?')">

        <?= csrf_field() ?>

        <button type="submit" class="delete-button">
            Hapus
        </button>
    </form>
</td>

                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="9" class="empty">
                                    Belum ada data anggota.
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
