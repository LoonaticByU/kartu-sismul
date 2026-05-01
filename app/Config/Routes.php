<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Cards::index');
$routes->get('/cards', 'Cards::index');
$routes->get('/cards/(:num)', 'Cards::show/$1');
$routes->get('/cards/new', 'Cards::new');
$routes->post('/cards', 'Cards::create');
$routes->get('/cards/edit/(:num)', 'Cards::edit/$1');
$routes->post('/cards/(:num)', 'Cards::update/$1');
$routes->post('/cards/delete/(:num)', 'Cards::delete/$1');
