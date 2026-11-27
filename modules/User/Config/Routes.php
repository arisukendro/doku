<?php

$routes->group('user', ['namespace' => 'Modules\User\Controllers'], function($routes) {
    $routes->post('updatePassword', 'User::updatePassword');
});



$routes->group('admin/user', ['namespace' => 'Modules\User\Controllers', 'filter' => 'admin'], function($routes) {
    $routes->get('/', 'AdminUser::index');
    $routes->post('create', 'AdminUser::create');
    $routes->post('store', 'AdminUser::store');
    $routes->post('edit/(:num)', 'AdminUser::edit/$1');
    $routes->post('delete/(:num)', 'AdminUser::delete/$1');
    $routes->post('updatePassword', 'AdminUser::updatePassword');
});
