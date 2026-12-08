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
            max-width: 900px;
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
            padding: 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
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
            color: #14251F;
            font-size: 13px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #D8D0C0;
            border-radius: 6px;
            background: #FFFEFA;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus {
            border-color: #69766B;
        }

        .hint {
            color: #69766B;
            font-size: 11px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 28px;
        }

        .btn {
            border: none;
            padding: 12px 18px;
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

        .secondary {
            background: #D8D0C0;
            color: #252B27;
        }

        .alert {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .error {
            background: #F2DEDA;
            color: #8A3328;
        }

        .error-list {
            padding-left: 20px;
            margin-top: 7px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<?= view('admin/partials/sidebar', [
    'activeMenu' => 'staff'
]) ?>

<main class="main">
    <div class="container">

        <div class="header">
            <h1>Tambah Akun Petugas</h1>
            <p>Masukkan informasi untuk membuat akun Petugas baru</p>
        </div>

        <?php
        $errors = session()->getFlashdata('errors') ?? [];
        ?>

        <?php if (! empty($errors)): ?>
            <div class="alert error">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <section class="panel">

            <form action="<?= site_url('admin/staff/create') ?>"
                  method="post">

                <?= csrf_field() ?>

                <div class="form-grid">

                    <div class="form-group full">
                        <label for="name">Nama Lengkap Petugas *</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="<?= esc(old('name') ?? '') ?>"
                               placeholder="Masukkan nama lengkap"
                               maxlength="100"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text"
                               id="username"
                               name="username"
                               value="<?= esc(old('username') ?? '') ?>"
                               placeholder="Buat username"
                               maxlength="50"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="<?= esc(old('email') ?? '') ?>"
                               placeholder="contoh@email.com"
                               maxlength="100">
                    </div>

                    <div class="form-group full">
                        <label for="phone">Nomor Telepon</label>
                        <input type="text"
                               id="phone"
                               name="phone"
                               value="<?= esc(old('phone') ?? '') ?>"
                               placeholder="Masukkan nomor telepon"
                               maxlength="20">
                    </div>

                    <div class="form-group full">
                        <label for="password">Password *</label>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Minimal 8 karakter"
                               minlength="8"
                               required>
                        <small class="hint">
                            Password minimal terdiri dari 8 karakter.
                        </small>
                    </div>

                </div>

                <div class="buttons">
                    <button type="submit" class="btn primary">
                        Simpan Akun
                    </button>

                    <a href="<?= site_url('admin/staff') ?>"
                       class="btn secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </section>

    </div>
</main>

</body>
</html>