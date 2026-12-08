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
            max-width: 1100px;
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
            margin-bottom: 20px;
        }

        .panel h3 {
            color: #14251F;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #252B27;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #D8D0C0;
            border-radius: 7px;
            background: white;
            color: #252B27;
            font-family: inherit;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #A58D65;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .book-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 120px auto;
            gap: 12px;
            align-items: end;
            padding: 15px;
            background: #EAE5DA;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .remove-button {
            border: none;
            background: #F2DEDA;
            color: #8A3328;
            padding: 12px;
            border-radius: 7px;
            cursor: pointer;
        }

        .add-button {
            border: 1px solid #A58D65;
            background: transparent;
            color: #14251F;
            padding: 11px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .add-button:hover {
            background: #D8D0C0;
        }

        .submit-button {
            border: none;
            background: #14251F;
            color: #E7E1D5;
            padding: 13px 22px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
        }

        .submit-button:hover {
            background: #69766B;
        }

        .alert {
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .error {
            background: #F2DEDA;
            color: #8A3328;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .book-row {
                grid-template-columns: 1fr;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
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
                <h1>Tambah Peminjaman</h1>
                <p>Catat peminjaman buku anggota perpustakaan</p>
            </div>

            <a href="<?= site_url('petugas/loans') ?>" class="back">
                Kembali
            </a>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert error">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('petugas/loans') ?>" method="post">
            <?= csrf_field() ?>

            <section class="panel">
                <h3>Informasi Peminjaman</h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="member_id">Anggota *</label>

                        <select name="member_id" id="member_id" required>
                            <option value="">-- Pilih Anggota --</option>

                            <?php foreach ($members as $member): ?>
                                <option
                                    value="<?= esc($member['id']) ?>"
                                    <?= old('member_id') == $member['id'] ? 'selected' : '' ?>
                                >
                                    <?= esc($member['member_code']) ?>
                                    - <?= esc($member['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="loan_date">Tanggal Pinjam *</label>
                        <input
                            type="date"
                            name="loan_date"
                            id="loan_date"
                            value="<?= esc(old('loan_date') ?: date('Y-m-d')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="due_date">Tanggal Jatuh Tempo *</label>
                        <input
                            type="date"
                            name="due_date"
                            id="due_date"
                            value="<?= esc(old('due_date') ?: date('Y-m-d', strtotime('+7 days'))) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan</label>
                        <textarea
                            name="notes"
                            id="notes"
                            placeholder="Catatan tambahan (opsional)"
                        ><?= esc(old('notes')) ?></textarea>
                    </div>
                </div>
            </section>

            <section class="panel">
                <h3>Daftar Buku yang Dipinjam</h3>

                <div id="bookContainer"></div>

                <button
                    type="button"
                    class="add-button"
                    id="addBook"
                >
                    + Tambah Buku
                </button>
            </section>

            <div class="actions">
                <a href="<?= site_url('petugas/loans') ?>" class="back">
                    Batal
                </a>

                <button type="submit" class="submit-button">
                    Simpan Peminjaman
                </button>
            </div>
        </form>
    </div>
</main>

<script>
    const books = <?= json_encode(array_map(function ($book) {
        return [
            'id' => $book['id'],
            'title' => $book['title'],
            'stock' => (int) $book['available_stock'],
        ];
    }, $books), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

    const oldBookIds = <?= json_encode(old('book_id') ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const oldQuantities = <?= json_encode(old('quantity') ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

    const container = document.getElementById('bookContainer');
    const addButton = document.getElementById('addBook');

    function createBookRow(selectedId = '', quantity = 1) {
        const row = document.createElement('div');
        row.className = 'book-row';

        const groupBook = document.createElement('div');
        groupBook.className = 'form-group';

        const labelBook = document.createElement('label');
        labelBook.textContent = 'Pilih Buku *';

        const select = document.createElement('select');
        select.name = 'book_id[]';
        select.required = true;

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = '-- Pilih Buku --';
        select.appendChild(placeholder);

        books.forEach(book => {
            const option = document.createElement('option');
            option.value = book.id;
            option.textContent = `${book.title} (Tersedia: ${book.stock})`;
            option.dataset.stock = book.stock;
            option.selected = String(book.id) === String(selectedId);
            select.appendChild(option);
        });

        groupBook.append(labelBook, select);

        const groupQuantity = document.createElement('div');
        groupQuantity.className = 'form-group';

        const labelQuantity = document.createElement('label');
        labelQuantity.textContent = 'Jumlah *';

        const input = document.createElement('input');
        input.type = 'number';
        input.name = 'quantity[]';
        input.min = '1';
        input.value = quantity;
        input.required = true;

        groupQuantity.append(labelQuantity, input);

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'remove-button';
        remove.textContent = 'Hapus';

        remove.addEventListener('click', () => {
            row.remove();

            if (container.children.length === 0) {
                createBookRow();
            }
        });

        select.addEventListener('change', () => {
            const option = select.selectedOptions[0];
            input.max = option.dataset.stock || '';
        });

        if (selectedId) {
            const option = select.selectedOptions[0];
            input.max = option.dataset.stock || '';
        }

        row.append(groupBook, groupQuantity, remove);
        container.appendChild(row);
    }

    addButton.addEventListener('click', () => {
        createBookRow();
    });

    if (oldBookIds.length > 0) {
        oldBookIds.forEach((id, index) => {
            createBookRow(id, oldQuantities[index] || 1);
        });
    } else {
        createBookRow();
    }
</script>

</body>
</html>
