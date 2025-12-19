<?php

use App\Controllers\AuthController;
use CodeIgniter\Commands\Utilities\Routes;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// $routes->get('/kategori-produk', 'HomeController::dataCategory');
// $routes->get('/produk', 'HomeController::dataProduct');

$routes->group('', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('login/loging', 'AuthController::loginProcess');
});

$routes->group('', ['filter' => 'role:admin'], function($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('data-akun', 'AdminController::dataAkun');
    $routes->get('data-produk', 'AdminController::dataProduct');
    $routes->get('data-kategori-produk', 'AdminController::dataCategory');
    $routes->get('data-transaksi', 'AdminController::dataTransaction');
    $routes->get('analisis-kmeans', 'AdminController::analisisKmeans');
    $routes->get('analisis-fpgrowth', 'AdminController::analisisFpGrowth');
    $routes->get('laporan-pola-belanja', 'AdminController::laporanPolaBelanja');
    $routes->get('logout', 'AuthController::logout');
});

$routes->group('api', ['namespace' => 'App\Controllers\Api'], function ($routes) {
    //Kategori API
    $routes->get('category', 'CategoryApi::index');
    $routes->get('category/(:any)', 'CategoryApi::show/$1');
    $routes->put('category/restore/(:any)', 'CategoryApi::restore/$1');
    $routes->post('category', 'CategoryApi::create');
    $routes->put('category/(:any)', 'CategoryApi::update/$1');
    $routes->delete('category/(:any)', 'CategoryApi::delete/$1');
    
    //Produk API
    $routes->get('product', 'ProductApi::index');
    $routes->get('product/(:any)', 'ProductApi::show/$1');
    $routes->put('product/restore/(:any)', 'ProductApi::restore/$1');
    $routes->post('product', 'ProductApi::create');
    $routes->put('product/(:any)', 'ProductApi::update/$1');
    $routes->delete('product/(:any)', 'ProductApi::delete/$1');

    // API Analisis
    $routes->post('analisis-kmeans/run', 'KMeansApi::run');
    $routes->post('analisis-fpgrowth/run', 'FPGrowthApi::run');
});