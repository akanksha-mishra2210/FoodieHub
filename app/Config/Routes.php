<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('restaurant/(:num)', 'Home::restaurant/$1');

$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('cart', 'Cart::index');
    $routes->post('cart/add', 'Cart::add');
    $routes->post('cart/update', 'Cart::update');
    $routes->post('cart/remove', 'Cart::remove');
    
    $routes->get('checkout', 'Checkout::index');
    $routes->post('checkout/create', 'Checkout::create');
    $routes->post('checkout/verify', 'Checkout::verify');
    $routes->get('orders', 'Orders::index');
    $routes->get('orders/status', 'Orders::status');

    $routes->post('checkout/cod', 'Checkout::cod');
});

$routes->group('admin', ['filter' => 'admin'], function ($routes) {
    $routes->get('restaurants', 'Admin::restaurants');
    $routes->post('restaurants/save', 'Admin::saveRestaurant');
    $routes->post('restaurants/delete/(:num)', 'Admin::deleteRestaurant/$1');
    $routes->get('dishes/(:num)', 'Admin::dishes/$1');
    $routes->post('dishes/save', 'Admin::saveDish');
    $routes->post('dishes/delete/(:num)', 'Admin::deleteDish/$1');

    $routes->get('orders', 'Admin::orders');
    $routes->post('orders/status', 'Admin::updateStatus');
});

