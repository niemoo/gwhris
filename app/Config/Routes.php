<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
// Auth
$routes->get('/',                'Auth::index');
$routes->post('/auth/select-pt', 'Auth::selectPT');
$routes->get('/login',           'Auth::login');
$routes->post('/auth/login',     'Auth::attemptLogin');
$routes->get('/logout',          'Auth::logout');

// Dashboard (protected)
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);