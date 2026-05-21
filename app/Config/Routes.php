<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/login', 'Auth::login');
$routes->post('/login/acceder', 'Auth::acceder');
$routes->get('/logout', 'Auth::logout');

$routes->get('/user', 'User::index');
$routes->get('/user/create', 'User::create');
$routes->post('/user/add', 'User::add');
$routes->get('/user/list', 'User::list');
$routes->get('/user/edit/(:num)', 'User::edit/$1');
$routes->post('/user/edit/(:num)', 'User::edit/$1');
$routes->get('/user/delete/(:num)', 'User::delete/$1');

$routes->get('/imagenes', 'Image::index');
$routes->post('/imagenes/subir', 'Image::subir');
$routes->get('/imagenes/borrar/(:num)', 'Image::borrar/$1');