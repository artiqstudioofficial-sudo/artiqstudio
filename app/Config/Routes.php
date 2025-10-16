<?php

use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'Home\Home::home');
$routes->get('/about', 'Home\Home::about');
$routes->get('/contact', 'Home\Home::contact');
$routes->get('/services', 'Service\Service::services');
$routes->get('/webandapps', 'Service\Service::webandapps');
$routes->get('/mobileapps', 'Service\Service::mobileapps');
$routes->get('/socialmediamanajemen', 'Service\Service::socialmediamanajemen');
$routes->get('/digitalads', 'Service\Service::digitalads');
$routes->get('/kontenkreator', 'Service\Service::kontenkreator');
$routes->get('/brand', 'Service\Service::brand');
$routes->get('/influencer', 'Service\Service::influencer');
$routes->get('/fotoproduk', 'Service\Service::fotoproduk');
$routes->get('/uiux', 'Service\Service::uiux');
$routes->get('/chatbot', 'Service\Service::chatbot');
$routes->get('/produkdigital', 'Service\Service::produkdigital');
$routes->get('/blog', 'Service\Service::blog');
$routes->get('/faq', 'Service\Service::faq');
$routes->get('/language/(:segment)', 'Language\Language::switch/$1');
