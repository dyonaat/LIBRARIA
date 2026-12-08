<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> | LIBRARIA</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", sans-serif;
            background: #E7E1D5;
            color: #252B27;
        }

        .container {
            width: calc(100% - 250px);
            margin-left: 250px;
            padding: 35px;
        }

        .panel {
            max-width: 950px;
            margin: auto;
            background: #F4F0E8;
            padding: 30px;
            border: 1px solid #D8D0C0;
            border-radius: 12px;
        }

        h2 { color: #14251F; margin-bottom: 8px; }

        .subtitle {
            color: #69766B;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group { margin-bottom: 15px; }
        .full { grid-column: 1 / -1; }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #D8D0C0;
            background: white;
            border-radius: 7px;
            font-family: inherit;
        }

        textarea { min-height: 100px; resize: vertical; }

        .error-box {
            background: #F2DEDA;
            color: #702F2F;
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .button {
            border: none;
            border-radius: 7px;
            padding: 12px 20px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
        }

        .save { background: #14251F; color: #E7E1D5; }
        .cancel { background: #D8D0C0; color: #252B27; }

        @media(max-width: 700px) {
            .container {
                width: 100%;
                margin-left: 0;
                padding: 20px;
            }

            .form-grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }
        }

/* SIDEBAR LIBRARIA */
.sidebar {
    width: 250px;
    height: 100vh;
    background: #14251F;
    color: #E7E1D5;
    position: fixed;
    top: 0;
    left: 0;
    padding: 28px 20px;
    overflow-y: auto;
    z-index: 1000;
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
    transition: background 0.2s ease;
}

.menu a.active,
.menu a:hover {
    background: #69766B;
    color: #FFFFFF;
    text-decoration: none;
}

/* KONTEN */
.container {
    width: calc(100% - 250px);
    margin-left: 250px;
    padding: 35px;
}

/* FORM */
.panel {
    max-width: 950px;
    margin: auto;
    background: #F4F0E8;
    padding: 30px;
    border: 1px solid #D8D0C0;
    border-radius: 12px;
}

input:focus,
select:focus,
textarea:focus {
    outline: none;
    border-color: #A58D65;
    box-shadow: 0 0 0 2px rgba(165, 141, 101, 0.12);
}

.save {
    transition: background 0.2s ease;
}

.save:hover {
    background: #69766B;
}

.cancel:hover {
    background: #C9BEAA;
}

@media(max-width: 700px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        min-height: auto;
    }

    .container {
        width: 100%;
        margin-left: 0;
        padding: 20px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .full {
        grid-column: auto;
    }
}

    </style>
</head>

<body>

<?= view('admin/partials/sidebar', ['activeMenu' => 'books']) ?>

<main class="container">
    <section class="panel">

        <h2>Edit Buku</h2>
        <p class="subtitle">Perbarui informasi koleksi buku LIBRARIA.</p>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="error-box">
                <strong>Periksa kembali data:</strong>
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/books/update/' . $book['id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-grid">

                <div class="form-group full">
                    <label>Judul Buku *</label>
                    <input type="text" name="title"
                        value="<?= esc(old('title') ?? $book['title']) ?>" required>
                </div>

                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" name="isbn"
                        value="<?= esc(old('isbn') ?? $book['isbn'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Tahun Terbit</label>
                    <input type="number" name="publication_year" min="0" max="2155"
                        value="<?= esc(old('publication_year') ?? $book['publication_year'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Kategori *</label>
                    <select name="category_id" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>"
                                <?= (old('category_id') ?? $book['category_id']) == $category['id'] ? 'selected' : '' ?>>
                                <?= esc($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Penerbit *</label>
                    <select name="publisher_id" required>
                        <?php foreach ($publishers as $publisher): ?>
                            <option value="<?= $publisher['id'] ?>"
                                <?= (old('publisher_id') ?? $book['publisher_id']) == $publisher['id'] ? 'selected' : '' ?>>
                                <?= esc($publisher['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

<div class="form-group full">
    <label>Penulis *</label>

    <select name="authors[]" multiple required size="5">
        <?php foreach ($authors as $author): ?>
            <option value="<?= $author['id'] ?>"
                <?= in_array(
                    $author['id'],
                    old('authors', $selectedAuthorIds) ?? []
                ) ? 'selected' : '' ?>>
                <?= esc($author['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <small>
        Pilih satu atau beberapa penulis.
        Gunakan Ctrl untuk memilih lebih dari satu.
    </small>
</div>

                <div class="form-group">
                    <label>Total Stok *</label>
                    <input type="number" name="total_stock" min="0"
                        value="<?= esc(old('total_stock') ?? $book['total_stock']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Lokasi Rak</label>
                    <input type="text" name="shelf_location"
                        value="<?= esc(old('shelf_location') ?? $book['shelf_location'] ?? '') ?>">
                </div>

                <div class="form-group full">
                    <label>Deskripsi</label>
                    <textarea name="description"><?= esc(old('description') ?? $book['description'] ?? '') ?></textarea>
                </div>

            </div>

            <div class="actions">
                <a href="<?= site_url('admin/books') ?>" class="button cancel">Batal</a>
                <button type="submit" class="button save">Simpan Perubahan</button>
            </div>
        </form>

    </section>
</main>

</body>
</html>
