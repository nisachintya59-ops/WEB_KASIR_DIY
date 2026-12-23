<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('profil', 'Profil::index');
    $routes->post('profil', 'Profil::update');

    $routes->get('barang', 'Barang::index');
    $routes->get('barang/tambah', 'Barang::create', ['filter' => 'role:admin']);
    $routes->post('barang', 'Barang::store', ['filter' => 'role:admin']);
    $routes->get('barang/(:segment)/edit', 'Barang::edit/$1', ['filter' => 'role:admin']);
    $routes->post('barang/(:segment)/update', 'Barang::update/$1', ['filter' => 'role:admin']);
    $routes->post('barang/(:segment)/hapus', 'Barang::delete/$1', ['filter' => 'role:admin']);

    $routes->get('kategori', 'Kategori::index');
    $routes->post('kategori', 'Kategori::store', ['filter' => 'role:admin']);
    $routes->post('kategori/(:segment)/update', 'Kategori::update/$1', ['filter' => 'role:admin']);
    $routes->post('kategori/(:segment)/hapus', 'Kategori::delete/$1', ['filter' => 'role:admin']);

    $routes->get('kasir', 'Kasir::index', ['filter' => 'role:admin']);
    $routes->post('kasir', 'Kasir::store', ['filter' => 'role:admin']);
    $routes->post('kasir/(:segment)/update', 'Kasir::update/$1', ['filter' => 'role:admin']);
    $routes->post('kasir/(:segment)/status', 'Kasir::toggleStatus/$1', ['filter' => 'role:admin']);

    $routes->get('toko', 'Toko::index', ['filter' => 'role:admin']);
    $routes->post('toko', 'Toko::update', ['filter' => 'role:admin']);

    $routes->get('transaksi', 'Transaksi::index');
    $routes->get('transaksi/baru', 'Transaksi::create');
    $routes->post('transaksi/simpan', 'Transaksi::store');
    $routes->get('transaksi/(:segment)', 'Transaksi::show/$1');
    $routes->get('transaksi/(:segment)/struk', 'Transaksi::receipt/$1');

    $routes->get('laporan', 'Laporan::index', ['filter' => 'role:admin']);
    $routes->get('laporan/export', 'Laporan::export', ['filter' => 'role:admin']);
});
