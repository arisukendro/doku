<?php
// ProdukHukum/Config/Routes 

$routes->group('produkhukum', [
    'namespace' => 'Modules\ProdukHukum\Controllers', 
    'filter' => 'auth'
    ], function($routes) {
    $routes->get('', 'ProdukHukum::index');
    $routes->get('dipesan-list', 'ProdukHukum::dipesanList');
    $routes->post('store', 'ProdukHukum::store');
    $routes->post('delete/(:num)', 'ProdukHukum::delete/$1');
    $routes->get('detil/(:num)', 'ProdukHukum::detil/$1');
    $routes->get('edit/(:num)', 'ProdukHukum::edit/$1');
    $routes->post('update/(:num)', 'ProdukHukum::update/$1');
    $routes->post('tambahfile/(:num)', 'ProdukHukum::tambahFile/$1');
    $routes->get('hapusfile/(:num)', 'ProdukHukum::hapusFile/$1');
    $routes->post('print', 'ProdukHukum::print');
});

$routes->group('produkhukumkategori', [
    'namespace' => 'Modules\ProdukHukum\Controllers', 
    'filter' => 'auth'
    ], function($routes) {
    $routes->get('', 'ProdukHukumKategori::index');
    $routes->post('store', 'ProdukHukumKategori::store');
    $routes->post('delete/(:num)', 'ProdukHukumKategori::delete/$1');
});
