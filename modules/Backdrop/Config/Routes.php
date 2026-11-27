<?php

$routes->group('backdrop', ['namespace' => 'Modules\Backdrop\Controllers'], function ($routes) {
    $routes->get('', 'Backdrop::index');
    $routes->get('screen', 'Backdrop::screen');
    $routes->post('preview', 'Backdrop::preview');
    $routes->post('save', 'Backdrop::save');
    $routes->post('logo/upload-live', 'Backdrop::uploadLogoLive');
    $routes->post('logo/delete-live', 'Backdrop::deleteLogoLive');
});

// Legacy routes (backward-compatible)
$routes->get('wallpaper', 'Modules\Backdrop\Controllers\Backdrop::index');
$routes->get('wallpaper/screen', 'Modules\Backdrop\Controllers\Backdrop::screen');
$routes->post('wallpaper/save', 'Modules\Backdrop\Controllers\Backdrop::save');
$routes->get('wallpaper-studio', 'Modules\Backdrop\Controllers\Backdrop::index');
$routes->get('wallpaper-studio/screen', 'Modules\Backdrop\Controllers\Backdrop::screen');
$routes->post('wallpaper-studio/save', 'Modules\Backdrop\Controllers\Backdrop::save');
