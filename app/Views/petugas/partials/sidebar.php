<?php
$activeMenu = $activeMenu ?? '';
?>

<aside class="sidebar">
    <h1 class="brand">LIBRARIA</h1>
    <p class="brand-sub">LIBRARY MANAGEMENT</p>

    <nav class="menu">
        <p class="menu-title">MENU UTAMA</p>

        <a href="<?= site_url('petugas/dashboard') ?>"
           class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
            Dashboard
        </a>

        <p class="menu-title">OPERASIONAL</p>

        <a href="<?= site_url('petugas/members') ?>"
   class="<?= $activeMenu === 'members' ? 'active' : '' ?>">
    Data Anggota
</a>

        <a href="<?= site_url('petugas/loans') ?>"
           class="<?= $activeMenu === 'loans' ? 'active' : '' ?>">
            Peminjaman
        </a>

        <a href="<?= site_url('petugas/returns') ?>"
   class="<?= $activeMenu === 'returns' ? 'active' : '' ?>">
    Pengembalian
</a>

        <p class="menu-title">RIWAYAT</p>

        <a href="<?= site_url('petugas/history') ?>"
   class="<?= $activeMenu === 'history' ? 'active' : '' ?>">
    Riwayat Transaksi
</a><a href="<?= site_url('petugas/activities') ?>"
   class="<?= $activeMenu === 'activities' ? 'active' : '' ?>">
    Aktivitas Saya
</a>
        <p class="menu-title">AKUN</p>

        <a href="<?= site_url('logout') ?>">Logout</a>
    </nav>
</aside>
