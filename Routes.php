<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(true);
$routes->get('/', 'Home::index');
$routes->get('encrypt', 'Home::encrypt');
$routes->post('encrypt-process', 'Home::encryptProcess');

$routes->get('decrypt', 'Home::decrypt');
$routes->post('decrypt-process', 'Home::decryptProcess');