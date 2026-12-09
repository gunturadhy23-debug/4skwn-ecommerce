<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Katalog & Detail Produk
$routes->get('shop', 'Shop::index');
$routes->get('product', 'Product::show');
$routes->get('product/(:segment)', 'Product::show/$1');

// Keranjang Belanja (Session)
$routes->get('cart', 'Cart::index');
$routes->post('cart/add', 'Cart::add');
$routes->post('cart/update', 'Cart::update');
$routes->post('cart/remove', 'Cart::remove');
$routes->post('cart/promo', 'Cart::promo');

// Checkout & Konfirmasi Pesanan
$routes->get('checkout', 'Checkout::index');
$routes->post('checkout', 'Checkout::process');
$routes->get('order-confirmation', 'OrderConfirmation::index');

// Halaman Editorial & Brand
$routes->get('lookbook', 'Pages::lookbook');
$routes->get('about', 'Pages::about');
$routes->get('contact', 'Pages::contact');
$routes->post('contact', 'Pages::sendContact');
$routes->post('newsletter', 'Pages::subscribeNewsletter');
$routes->get('design-system', 'Pages::designSystem');

// Custom 404 Page
$routes->set404Override('App\Controllers\Pages::error404');
