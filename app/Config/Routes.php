
<?php


use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman login
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');

// Logout
$routes->get('logout', 'Auth::logout');

// Dashboard khusus Admin
$routes->group('admin', ['filter' => 'role:Admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('books', 'Admin\Books::index');
    $routes->get('books/new', 'Admin\Books::new');
    $routes->post('books', 'Admin\Books::create');
    $routes->get('books/edit/(:num)', 'Admin\Books::edit/$1');
    $routes->post('books/update/(:num)', 'Admin\Books::update/$1');
    $routes->post('books/toggle-status/(:num)', 'Admin\Books::toggleStatus/$1');
    $routes->get('members', 'Admin\Members::index');
    $routes->get('members/new', 'Admin\Members::new');
    $routes->post('members', 'Admin\Members::create');
    $routes->get('members/edit/(:num)', 'Admin\Members::edit/$1');
    $routes->post('members/update/(:num)', 'Admin\Members::update/$1');
    $routes->get('categories', 'Admin\Categories::index');
    $routes->get('categories/new', 'Admin\Categories::new');
    $routes->post('categories', 'Admin\Categories::create');
    $routes->get('categories/edit/(:num)', 'Admin\Categories::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\Categories::update/$1');
    $routes->post('members/delete/(:num)', 'Admin\Members::delete/$1');
    $routes->post('authors/delete/(:num)', 'Admin\Authors::delete/$1');
    $routes->post('publishers/delete/(:num)', 'Admin\Publishers::delete/$1');
    $routes->post('staff/delete/(:num)', 'Admin\Staff::delete/$1');
        // Manajemen Penulis
    $routes->get('authors', 'Admin\Authors::index');
    $routes->get('authors/new', 'Admin\Authors::new');
    $routes->post('authors', 'Admin\Authors::create');
        // Edit dan Update Penulis
    $routes->get('authors/edit/(:num)', 'Admin\Authors::edit/$1');
    $routes->post('authors/update/(:num)', 'Admin\Authors::update/$1');
        // Manajemen Penerbit
    $routes->get('publishers', 'Admin\Publishers::index');
    $routes->get('publishers/new', 'Admin\Publishers::new');
    $routes->post('publishers', 'Admin\Publishers::create');
        // Edit dan Update Penerbit
    $routes->get('publishers/edit/(:num)', 'Admin\Publishers::edit/$1');
    $routes->post('publishers/update/(:num)', 'Admin\Publishers::update/$1');
    // Laporan Transaksi
    $routes->get('reports/transactions', 'Admin\TransactionReport::index');
    $routes->get('reports/activities', 'Admin\ActivityReport::index');
    // Manajemen Akun Petugas
$routes->get('staff', 'Admin\Staff::index');
$routes->get('staff/new', 'Admin\Staff::new');
$routes->post('staff/create', 'Admin\Staff::create');
$routes->get('staff/edit/(:num)', 'Admin\Staff::edit/$1');
$routes->post('staff/update/(:num)', 'Admin\Staff::update/$1');
$routes->post('staff/toggle-status/(:num)', 'Admin\Staff::toggleStatus/$1');
});

// Dashboard dan transaksi khusus Petugas
$routes->group('petugas', ['filter' => 'role:Petugas'], static function ($routes) {
    $routes->get('dashboard', 'Petugas\Dashboard::index');

    // Transaksi Peminjaman
    $routes->get('loans', 'Petugas\Loans::index');
    $routes->get('loans/new', 'Petugas\Loans::new');
    $routes->post('loans', 'Petugas\Loans::create');
    // Transaksi Pengembalian
$routes->get('returns', 'Petugas\Returns::index');
$routes->post('returns', 'Petugas\Returns::create');
// Riwayat Transaksi
$routes->get('history', 'Petugas\History::index');
// Aktivitas Saya
$routes->get('activities', 'Petugas\Activities::index');
// Data Anggota Perpustakaan
$routes->get('members', 'Petugas\Members::index');
});


