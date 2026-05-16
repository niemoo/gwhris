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

// Dashboard
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);

// System Roles
$routes->get('/system/roles',                   'System\Roles::index',  ['filter' => 'auth']);
$routes->get('/system/roles/create',            'System\Roles::create', ['filter' => 'auth']);
$routes->post('/system/roles/store',            'System\Roles::store',  ['filter' => 'auth']);
$routes->get('/system/roles/edit/(:num)',        'System\Roles::edit/$1',   ['filter' => 'auth']);
$routes->post('/system/roles/update/(:num)',     'System\Roles::update/$1', ['filter' => 'auth']);
$routes->post('/system/roles/delete/(:num)',     'System\Roles::delete/$1', ['filter' => 'auth']);

// Master Karyawan
$routes->get('/master/karyawan',                'Master\Karyawan::index',  ['filter' => 'auth']);
$routes->get('/master/karyawan/create',         'Master\Karyawan::create', ['filter' => 'auth']);
$routes->post('/master/karyawan/store',         'Master\Karyawan::store',  ['filter' => 'auth']);
$routes->get('/master/karyawan/edit/(:segment)', 'Master\Karyawan::edit/$1',   ['filter' => 'auth']);
$routes->post('/master/karyawan/update/(:segment)', 'Master\Karyawan::update/$1', ['filter' => 'auth']);
$routes->post('/master/karyawan/delete/(:segment)', 'Master\Karyawan::delete/$1', ['filter' => 'auth']);

// Master Pengobatan - filter cek permission 'masterobat' + 'read'
$routes->get('/master/pengobatan', 'Master\Pengobatan::index', ['filter' => 'auth:masterobat,read']);

