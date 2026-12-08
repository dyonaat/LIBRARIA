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
            max-width: 950px;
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

        .panel h2 {
            font-size: 19px;
            margin-bottom: 8px;
        }

        .description {
            color: #69766B;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #D8D0C0;
            border-radius: 7px;
            background: white;
            color: #252B27;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #A58D65;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .cancel, .save {
            padding: 11px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .cancel {
            color: #252B27;
            background: #D8D0C0;
        }

        .save {
            border: none;
            color: #E7E1D5;
            background: #14251F;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .header {
                align-items: flex-start;
                flex-wrap: wrap;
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
                <h1>Tambah Anggota</h1>
                <p>Daftarkan anggota baru perpustakaan LIBRARIA</p>
            </div>

            <a href="<?= site_url('admin/members') ?>" class="back">
                Kembali
            </a>
        </div>

        <div class="panel">
            <h2>Formulir Anggota</h2>
            <p class="description">
                Lengkapi informasi anggota pada formulir berikut.
            </p>

            <?php if (session()->getFlashdata('errors')): ?>
    <div style="background:#F8E5E1; color:#8B3025; padding:12px;
                border-radius:7px; margin-bottom:18px;">
        <ul style="padding-left:20px;">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <p style="color:#8B3025; margin-bottom:18px;">
        <?= esc(session()->getFlashdata('error')) ?>
    </p>
<?php endif; ?>

            <form action="<?= site_url('admin/members') ?>" method="post">
    <?= csrf_field() ?>
                <div class="form-grid">

                    <div class="form-group">
                        <label for="member_code">Kode Anggota</label>
                        <input type="text" id="member_code"
                               name="member_code"
                               value="<?= old('member_code') ?>"
                               placeholder="Contoh: MBR-0006" required>
                    </div>

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name"
                                value="<?= old('name') ?>"
                               placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="form-group">
                        <label for="gender">Jenis Kelamin</label>
                        <select id="gender" name="gender" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="Male" <?= old('gender') === 'Male' ? 'selected' : '' ?>>
    Laki-laki
</option>
<option value="Female" <?= old('gender') === 'Female' ? 'selected' : '' ?>>
    Perempuan
</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="phone">Nomor Telepon</label>
                        <input type="text" id="phone" name="phone"
                               value="<?= old('phone') ?>"
                               placeholder="Masukkan nomor telepon">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email"
                               value="<?= old('email') ?>"
                               placeholder="contoh@email.com">
                    </div>

                    <div class="form-group">
                        <label for="registered_at">Tanggal Daftar</label>
                        <input type="date" id="registered_at"
                               name="registered_at"
                               value="<?= old('registered_at', date('Y-m-d')) ?>" required>
                    </div>

                    <div class="form-group full">
                        <label for="address">Alamat</label>
                        <textarea id="address" name="address"
                            placeholder="Masukkan alamat anggota"><?= esc(old('address')) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="status">Status Anggota</label>
                        <select id="status" name="status">
                            <option value="active" <?= old('status', 'active') === 'active' ? 'selected' : '' ?>>
    Active
</option>
<option value="inactive" <?= old('status') === 'inactive' ? 'selected' : '' ?>>
    Inactive
</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="<?= site_url('admin/members') ?>"
                       class="cancel">Batal</a>

                    <button type="submit" class="save">
                         Simpan Anggota
                    </button>
                </div>
            </form>
        </div>

    </div>
</main>

</body>
</html>
