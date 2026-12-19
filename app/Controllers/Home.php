<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');$routes->get('dashboard', 'Home::index');

// Kategori
$routes->get('kategori', 'Kategori::index');
$routes->post('kategori/store', 'Kategori::store');$routes->post('kategori/update/(:num)', 'Kategori::update/$1');$routes->get('kategori/delete/(:num)', 'Kategori::delete/$1');

// Produk
$routes->get('produk', 'Produk::index');
$routes->post('produk/store', 'Produk::store');$routes->post('produk/update/(:num)', 'Produk::update/$1');$routes->get('produk/delete/(:num)', 'Produk::delete/$1');

// Transaksi
$routes->get('transaksi', 'Transaksi::index');
$routes->post('transaksi/store', 'Transaksi::store');$routes->get('transaksi/delete/(:num)', 'Transaksi::delete/$1');

// Laporan
$routes->get('laporan', 'Laporan::index');