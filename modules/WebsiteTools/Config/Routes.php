<?php

$routes->group('website-tools', [
    'namespace' => 'Modules\WebsiteTools\Controllers',
    'filter' => 'auth',
], function ($routes) {
    $routes->get('', 'WebsiteTools::index');
    $routes->get('form', 'WebsiteTools::form');
    $routes->get('form/(:num)', 'WebsiteTools::form/$1');

    $routes->post('store', 'WebsiteTools::store');
    $routes->post('update/(:num)', 'WebsiteTools::update/$1');
    $routes->post('delete/(:num)', 'WebsiteTools::delete/$1');

    $routes->post('upload-image/(:num)', 'WebsiteTools::uploadImage/$1');
    $routes->post('delete-image/(:num)', 'WebsiteTools::deleteImage/$1');
});
