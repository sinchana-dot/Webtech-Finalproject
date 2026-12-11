<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public pages
$routes->get('/', 'News::index');
$routes->get('article/(:num)', 'News::article/$1');
$routes->get('category', 'News::category');
$routes->get('search', 'News::search');

// Login
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login', ['filter' => 'csrf']);

// Registration
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::register', ['filter' => 'csrf']);

// Logout
$routes->post('logout', 'Auth::logout', ['filter' => 'csrf']);

// Admin Dashboard
$routes->get('admin', 'Admin::index');

// Add Article
$routes->get('admin/add', 'Admin::add');
$routes->post('admin/add', 'Admin::add', ['filter' => 'csrf']);

// Edit Article
$routes->get('admin/edit/(:num)', 'Admin::edit/$1');
$routes->post('admin/edit/(:num)', 'Admin::edit/$1', ['filter' => 'csrf']);

// Delete Article
$routes->post('admin/delete/(:num)', 'Admin::delete/$1', ['filter' => 'csrf']);