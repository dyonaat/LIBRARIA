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
            max-width: 900px;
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
            padding: 30px;
        }

        .panel h3 {
            color: #14251F;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .required {
            color: #A34F3D;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #D8D0C0;
            border-radius: 7px;
            background: white;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        input:focus,
        textarea:focus {
            border-color: #A58D65;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .alert {
            background: #F5E3DE;
            color: #8B392A;
            border: 1px solid #D9B2A8;
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .cancel-button {
            background: #D8D0C0;
            color: #252B27;
            padding: 12px 19px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
        }

        .save-button {
            background: #14251F;
            color: #E7E1D5;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            font-size: 13px;
            cursor: pointer;
        }

        .save-button:hover {
            background: #69766B;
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
                flex-wrap: wrap;
            }

            .panel {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<?= view('admin/partials/sidebar', [
    'activeMenu' => 'publishers'
]) ?>

<main class="main">
    <div class="container">

        <div class="header">
            <div>
                <h1>Edit Penerbit</h1>
                <p>Perbarui informasi penerbit buku LIBRARIA</p>
            </div>

            <a href="<?= site_url('admin/publishers') ?>" class="back">
                Kembali
            </a>
        </div>

        <div class="panel">

            <h3>Formulir Edit Penerbit</h3>

            <?php $errors = session()->getFlashdata('errors') ?? []; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert">
                    <strong>Periksa kembali formulir:</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('admin/publishers/update/' . $publisher['id']) ?>"
                  method="post">

                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="name">
                        Nama Penerbit <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        maxlength="150"
                        value="<?= esc(old('name') ?? $publisher['name']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="address">Alamat Penerbit</label>

                    <textarea
                        id="address"
                        name="address"
                        placeholder="Masukkan alamat penerbit"
                    ><?= esc(old('address') ?? $publisher['address'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        maxlength="20"
                        value="<?= esc(old('phone') ?? $publisher['phone'] ?? '') ?>"
                        placeholder="Masukkan nomor telepon"
                    >
                </div>

                <div class="buttons">
                    <a href="<?= site_url('admin/publishers') ?>"
                       class="cancel-button">
                        Batal
                    </a>

                    <button type="submit" class="save-button">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</main>

</body>
</html>
