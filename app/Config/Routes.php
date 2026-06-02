<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->group('',['filter'=> 'auth'], function($routes){
//     $routes->get('/', 'Home::index' ,['filter' => 'auth']);
//     $routes->get('/profile','ProfileController::index');
// });

$routes->get('/', 'Home::index' ,['filter' => 'auth']);

$routes->get('login', 'AuthController::login'); 
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

$routes->group('produk', ['filter' => 'auth'], function ($routes) { 
    $routes->get('', 'ProdukController::index');
    $routes->post('', 'ProdukController::create');
    $routes->post('edit/(:any)', 'ProdukController::edit/$1');
    $routes->get('delete/(:any)', 'ProdukController::delete/$1');
});

$routes->get('profile','ProfileController::index',['filter' => 'auth']);


