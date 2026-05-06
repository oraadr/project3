<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/about', 'Page::about');
$routes->get('/contact', 'Page::contact');
$routes->get('/faqs', 'Page::faqs');

$routes->get('/post', 'Post::index');
$routes->get('/post/(:any)', 'Post::viewPost/$1');

$routes->get('/surat', 'Surat::index');
$routes->post('/surat/generate', 'Surat::generate');

$routes->get('/surat', 'Surat::index');
$routes->post('/surat/buat', 'Surat::buat');
$routes->post('/import-excel', 'Surat::importExcel');


$routes->get('/', function() {
    return view('home');
});

$routes->get('/profil', function() {
    return view('profil');
});

$routes->get('/event', function() {
    return view('event');
});

$routes->group('admin', ['filter' => 'login'],function($routes){ # update
	$routes->get('post', 'PostAdmin::index'); 
	$routes->get('post/(:segment)/preview', 'PostAdmin::preview/$1');
	$routes->add('post/new', 'PostAdmin::create');
	$routes->add('post/(:segment)/edit', 'PostAdmin::edit/$1');
	$routes->get('post/(:segment)/delete', 'PostAdmin::delete/$1');
});