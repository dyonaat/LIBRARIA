<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | LIBRARIA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #14251F;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: #252B27;
            padding: 45px 38px;
            border: 1px solid #69766B;
            border-radius: 14px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }

        .brand {
            text-align: center;
            margin-bottom: 35px;
        }

        .brand h1 {
            color: #D8D0C0;
            font-size: 30px;
            letter-spacing: 5px;
            font-weight: 600;
        }

        .brand p {
            color: #A58D65;
            font-size: 11px;
            letter-spacing: 3px;
            margin-top: 9px;
        }

        .subtitle {
            color: #E7E1D5;
            text-align: center;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #D8D0C0;
            font-size: 13px;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            background: #14251F;
            border: 1px solid #69766B;
            border-radius: 7px;
            color: #E7E1D5;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #A58D65;
        }

        input::placeholder {
            color: #89948A;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            background: #A58D65;
            color: #14251F;
            border: none;
            border-radius: 7px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: .2s;
        }

        .login-button:hover {
            background: #D8D0C0;
        }

        .alert {
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .error {
            background: #512D2D;
            color: #F1D5D5;
        }

        .success {
            background: #294438;
            color: #D5E9D9;
        }

        .footer {
            text-align: center;
            color: #A5ACA5;
            font-size: 11px;
            margin-top: 30px;
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="brand">
        <h1>LIBRARIA</h1>
        <p>LIBRARY MANAGEMENT SYSTEM</p>
    </div>

    <p class="subtitle">Silakan masuk ke akun Anda</p>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="Masukkan username"
                value="<?= esc(old('username') ?? '') ?>"
                autocomplete="username"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
            >
        </div>

        <button type="submit" class="login-button">
            MASUK
        </button>
    </form>

    <div class="footer">
        &copy; <?= date('Y') ?> LIBRARIA. All Rights Reserved.
    </div>

</div>

</body>
</html>
