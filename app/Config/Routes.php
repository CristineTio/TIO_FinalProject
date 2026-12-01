<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');

    foreach (['products' => 'Products', 'customers' => 'Customers', 'staff' => 'Staff'] as $uri => $ctrl) {
        $routes->get($uri, "$ctrl::index");
        $routes->get("$uri/new", "$ctrl::new");
        $routes->post($uri, "$ctrl::create");
        $routes->get("$uri/(:num)/edit", "$ctrl::edit/$1");
        $routes->post("$uri/(:num)", "$ctrl::update/$1");
        $routes->post("$uri/(:num)/delete", "$ctrl::delete/$1");
    }
    $routes->post('products/(:num)/restore', 'Products::restore/$1');

    $routes->get('sales', 'Sales::index');
    $routes->get('sales/new', 'Sales::new');
    $routes->post('sales', 'Sales::create');
});
