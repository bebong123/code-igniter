<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('aboutpage', 'Home::aboutPage' );
// Use a unique path like 'test-page' to verify it works
$routes->get('login', 'PageController::Loginpage');
$routes->get('register', 'PageController::Registerpage');
$routes->setAutoRoute(false);

// Ensure 'show-page' has no starting /about