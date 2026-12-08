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
            height: 100vh;
            background: #14251F;
            color: #E7E1D5;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 20px;
            overflow-y: auto;
            z-index: 100;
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
            transition: .2s;
        }

        .menu a.active,
        .menu a:hover {
            background: #69766B;
            color: white;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #69766B;
            border-radius: 10px;
        }

        /* KONTEN */
        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
        }

        .topbar h2 {
            font-size: 26px;
            color: #14251F;
            margin-bottom: 5px;
        }

        .topbar p {
            color: #69766B;
            font-size: 13px;
        }

        .role-label {
            background: #14251F;
            color: #E7E1D5;
            padding: 11px 18px;
            border-radius: 7px;
            font-size: 12px;
            letter-spacing: 1px;
        }

        /* SAMBUTAN */
        .welcome {
            background: linear-gradient(115deg, #252B27, #14251F);
            color: #E7E1D5;
            padding: 32px;
            border-radius: 13px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
            border-left: 5px solid #A58D65;
        }

        .welcome::after {
            content: "L";
            position: absolute;
            right: 35px;
            top: -35px;
            font-size: 180px;
            font-weight: bold;
            color: rgba(216, 208, 192, .06);
        }

        .welcome small {
            color: #C4AD83;
            letter-spacing: 2px;
            font-size: 11px;
        }

        .welcome h3 {
            color: #F4F0E8;
            margin: 12px 0 8px;
            font-size: 24px;
        }

        .welcome p {
            color: #C9D0C8;
            font-size: 14px;
            line-height: 1.6;
        }

        /* JUDUL BAGIAN */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 30px 0 15px;
            gap: 10px;
        }

        .section-heading h3 {
            color: #14251F;
            font-size: 17px;
        }

        .section-heading span {
            color: #69766B;
            font-size: 12px;
        }

        /* RINGKASAN */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .summary-card {
            background: #F4F0E8;
            border: 1px solid #D8D0C0;
            border-radius: 11px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: .2s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(37, 43, 39, .07);
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #E5E5D9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .summary-card small {
            color: #69766B;
            font-size: 12px;
        }

        .summary-card h3 {
            color: #14251F;
            font-size: 16px;
            margin-top: 6px;
        }

        /* AKSES CEPAT */
        .shortcut-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .shortcut {
            display: block;
            background: #F4F0E8;
            border: 1px solid #D8D0C0;
            border-radius: 11px;
            padding: 22px;
            text-decoration: none;
            color: #252B27;
            transition: .2s;
        }

        .shortcut:hover {
            border-color: #A58D65;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(37, 43, 39, .07);
        }

        .shortcut-icon {
            font-size: 23px;
            margin-bottom: 14px;
        }

        .shortcut h4 {
            color: #14251F;
            font-size: 15px;
            margin-bottom: 7px;
        }

        .shortcut p {
            color: #69766B;
            font-size: 12px;
            line-height: 1.5;
        }

        .shortcut .arrow {
            display: block;
            color: #A58D65;
            font-size: 12px;
            font-weight: 600;
            margin-top: 17px;
        }

        .footer-note {
            margin-top: 30px;
            padding: 17px 0;
            border-top: 1px solid #D8D0C0;
            color: #69766B;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 1000px) {
            .summary-grid,
            .shortcut-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
            }

            .topbar h2 {
                font-size: 21px;
            }

            .welcome {
                padding: 25px;
            }

            .welcome h3 {
                font-size: 20px;
            }

            .summary-grid,
            .shortcut-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<?= view('petugas/partials/sidebar', [
    'activeMenu' => 'dashboard'
]) ?>

<main class="main">

    <header class="topbar">
        <div>
            <h2>Dashboard Petugas</h2>
            <p>Ringkasan operasional perpustakaan LIBRARIA</p>
        </div>

        <span class="role-label">PETUGAS</span>
    </header>

    <section class="welcome">
        <small>LIBRARIA · LIBRARY MANAGEMENT</small>

        <h3>Selamat datang, <?= esc($name) ?>!</h3>

        <p>
            Selamat bertugas. Kelola pelayanan anggota,
            peminjaman, dan pengembalian buku melalui dashboard ini.
        </p>
    </section>

    <div class="section-heading">
        <h3>Ringkasan Operasional</h3>
        <span>Layanan petugas perpustakaan</span>
    </div>

    <section class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon">🪪</div>
            <div>
                <small>Pengelolaan Anggota</small>
                <h3>Data Anggota</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">📚</div>
            <div>
                <small>Layanan Sirkulasi</small>
                <h3>Peminjaman Buku</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">📥</div>
            <div>
                <small>Layanan Sirkulasi</small>
                <h3>Pengembalian Buku</h3>
            </div>
        </div>

    </section>

    <div class="section-heading">
        <h3>Akses Cepat</h3>
        <span>Pintasan pekerjaan petugas</span>
    </div>

    <section class="shortcut-grid">

        <a href="<?= site_url('petugas/members') ?>" class="shortcut">
            <div class="shortcut-icon">🪪</div>
            <h4>Data Anggota</h4>
            <p>Lihat informasi dan status anggota perpustakaan.</p>
            <span class="arrow">Buka halaman →</span>
        </a>

        <a href="<?= site_url('petugas/loans') ?>" class="shortcut">
            <div class="shortcut-icon">📚</div>
            <h4>Peminjaman Buku</h4>
            <p>Catat transaksi peminjaman buku oleh anggota.</p>
            <span class="arrow">Buka halaman →</span>
        </a>

        <a href="<?= site_url('petugas/returns') ?>" class="shortcut">
            <div class="shortcut-icon">📥</div>
            <h4>Pengembalian Buku</h4>
            <p>Proses pengembalian buku dari anggota.</p>
            <span class="arrow">Buka halaman →</span>
        </a>

        <a href="<?= site_url('petugas/history') ?>" class="shortcut">
            <div class="shortcut-icon">📋</div>
            <h4>Riwayat Transaksi</h4>
            <p>Lihat catatan transaksi peminjaman dan pengembalian.</p>
            <span class="arrow">Buka halaman →</span>
        </a>

        <a href="<?= site_url('petugas/activities') ?>" class="shortcut">
            <div class="shortcut-icon">📊</div>
            <h4>Aktivitas Saya</h4>
            <p>Pantau aktivitas yang dilakukan melalui akun petugas.</p>
            <span class="arrow">Buka halaman →</span>
        </a>

    </section>

    <footer class="footer-note">
        LIBRARIA Library Management System · Dashboard Petugas
    </footer>

</main>

</body>
</html>