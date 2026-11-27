<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', function () {
    // Jika sudah login → redirect ke dashboard
    if (session()->get('logged_in')) {
        return redirect()->to('/dashboard');
    }

    // Jika belum login → tampilkan halaman login
    return redirect()->to('auth/login');
});


$routes->group('', ['namespace' => 'Modules\Auth\Controllers'], function($routes) {
    $routes->get('auth/login', 'Auth::login');
    $routes->post('auth/attempt', 'Auth::attempt');
    $routes->get('auth/logout', 'Auth::logout');
});

