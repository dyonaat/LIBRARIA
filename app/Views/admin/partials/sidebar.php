<?php $activeMenu = $activeMenu ?? ''; ?>

<aside class="sidebar">
    <h1 class="brand">LIBRARIA</h1>
    <p class="brand-sub">LIBRARY MANAGEMENT</p>

    <nav class="menu">
        <p class="menu-title">MENU UTAMA</p>

        <a href="<?= site_url('admin/dashboard') ?>"
           class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
            Dashboard
        </a>

        <p class="menu-title">MANAJEMEN</p>

        <a href="<?= site_url('admin/staff') ?>"
   class="<?= $activeMenu === 'staff' ? 'active' : '' ?>">
    Akun Petugas
</a>

        <a href="<?= site_url('admin/members') ?>"
   class="<?= $activeMenu === 'members' ? 'active' : '' ?>">
    Data Anggota
</a>

        <a href="<?= site_url('admin/books') ?>"
           class="<?= $activeMenu === 'books' ? 'active' : '' ?>">
            Data Buku
        </a>

        <a href="<?= site_url('admin/categories') ?>"
   class="<?= $activeMenu === 'categories' ? 'active' : '' ?>">
    Kategori
</a>
        <a href="<?= site_url('admin/authors') ?>"
   class="<?= $activeMenu === 'authors' ? 'active' : '' ?>">
    Penulis
</a>
        <a href="<?= site_url('admin/publishers') ?>"
   class="<?= $activeMenu === 'publishers' ? 'active' : '' ?>">
    Penerbit
</a>

        <p class="menu-title">LAPORAN</p>

        <a href="<?= site_url('admin/reports/transactions') ?>"
   class="<?= $activeMenu === 'transactions' ? 'active' : '' ?>">
    Transaksi
</a>
        <a href="<?= site_url('admin/reports/activities') ?>"
   class="<?= $activeMenu === 'activities' ? 'active' : '' ?>">
    Activity Logs
</a>

<style>
.sidebar {
    height: 100vh;
    overflow-y: auto;
    padding-bottom: 30px;
}

/* Tampilan scrollbar sidebar */
.sidebar::-webkit-scrollbar {
    width: 5px;
}

.sidebar::-webkit-scrollbar-thumb {
    background: #69766B;
    border-radius: 10px;
}

.sidebar::-webkit-scrollbar-track {
    background: #14251F;
}
</style>
    </nav>
</aside>
