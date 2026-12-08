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
    padding: 0;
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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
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

        .stock {
            color: #14251F;
            font-weight: 600;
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

        .count {
            color: #69766B;
            font-size: 12px;
            margin-bottom: 15px;
        }

        @media(max-width: 650px) {
            body { padding: 18px; }
            .header { align-items: flex-start; }
            .toolbar { align-items: stretch; flex-direction: column; }
            .search { max-width: 100%; }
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

.add-button:hover {
    background: #69766B;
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

.status-button {
    border: none;
    background: #D8D0C0;
    color: #252B27;
    padding: 7px 10px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
}

.status-button:hover {
    background: #A58D65;
}

    </style>
</head>

<body>

<?= view('admin/partials/sidebar', [
    'activeMenu' => 'books'
]) ?>

<main class="main">


<div class="container">

    <div class="header">
        <div>
            <h1>Katalog Buku</h1>
            <p>Manajemen koleksi buku perpustakaan LIBRARIA</p>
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
    <h3>Daftar Koleksi Buku</h3>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <input
            type="text"
            id="searchBook"
            class="search"
            placeholder="Cari judul, ISBN, kategori..."
        >

        <a href="<?= site_url('admin/books/new') ?>"
           class="add-button">
            + Tambah Buku
        </a>
        
    </div>
</div>

        <p class="count">
            Total koleksi: <?= count($books) ?> buku
        </p>

        <div class="table-wrapper">
            <table id="bookTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ISBN</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Penerbit</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($books)): ?>
                        <?php foreach ($books as $index => $book): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= esc($book['isbn'] ?? '-') ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= esc($book['title']) ?>
                                    </strong>
                                </td>
                                <td>
                                 <?= !empty($book['authors'])
                                   ? esc(implode(', ', $book['authors']))
                                       : '-' ?>
                                </td>
                                <td>
                                    <?= esc($book['category_name']) ?>
                                </td>

                                <td>
                                    <?= esc($book['publisher_name']) ?>
                                </td>

                                <td class="stock">
                                    <?= esc($book['available_stock']) ?>
                                    /
                                    <?= esc($book['total_stock']) ?>
                                </td>

                                <td>
                                    <span class="status">
                                        <?= esc(ucfirst($book['status'])) ?>
                                    </span>
                                </td>
                                
                                
<td style="text-align:center;">
    <div style="display:flex; justify-content:center; align-items:center; gap:6px; flex-wrap:wrap;">

        <a href="<?= site_url('admin/books/edit/' . $book['id']) ?>"
           class="edit-button">
            Edit
        </a>

        <form action="<?= site_url('admin/books/toggle-status/' . $book['id']) ?>"
              method="post"
              onsubmit="return confirm('Yakin ingin mengubah status buku ini?')">

            <?= csrf_field() ?>

            <button type="submit" class="status-button">
                <?= $book['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
            </button>
        </form>

    </div>
</td>

                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada data buku.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>
</div>

<script>
    const searchBook = document.getElementById('searchBook');
    const rows = document.querySelectorAll('#bookTable tbody tr');

    searchBook.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        rows.forEach(function (row) {
            row.style.display = row.innerText
                .toLowerCase()
                .includes(keyword) ? '' : 'none';
        });
    });
</script>
</main>
</body>
</html>
