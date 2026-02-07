<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('aboutpage', 'Home::aboutPage' );
// Use a unique path like 'test-page' to verify it works
// This handles both the initial page load AND the form submission
$routes->match(['get', 'post'], 'login', 'PageController::login');
// This allows the URL to handle both loading the page AND the form submission
$routes->match(['get', 'post'], 'register', 'PageController::register');
$routes->get('dashboard', 'PageController::dashboard');
$routes->get('logout', 'PageController::logout');
$routes->get('menu', 'PageController::menu');
// app/Config/Routes.php
$routes->match(['get', 'post'], 'add_product', 'PageController::add_product');
$routes->get('reports', 'PageController::reports');
$routes->setAutoRoute(false);

// Ensure 'show-page' has no starting /about