<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->get('/', function () {
    if (session()->get('logged_in')) {
        return redirect()->to('/dashboard');
    }
    return redirect()->to('/auth/login');
});


//routing ke tiap modul
$moduleRoutes = glob(ROOTPATH . 'modules/*/Config/Routes.php');

foreach ($moduleRoutes as $routeFile) {
    require $routeFile;
}
