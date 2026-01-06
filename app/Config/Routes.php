<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Crypto::index');
$routes->get('/generate-key', 'Crypto::generateKey');
$routes->post('/encrypt', 'Crypto::encrypt');
$routes->post('/decrypt', 'Crypto::decrypt');

// History
$routes->get('/history', 'HistoryController::index');
$routes->post('/history/delete/(:num)', 'HistoryController::delete/$1');
$routes->post('/history/delete-all', 'HistoryController::deleteAll');









