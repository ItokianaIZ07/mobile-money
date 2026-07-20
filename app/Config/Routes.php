<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group('/',function($routes){
    $routes->get("", "Login::index");
    $routes->post("/login", "Compte::login");
});

$routes->group("/client/", function($routes){
    $routes->get("", "Compte::index");
    $routes->get("logout", "Compte::logout");
    $routes->get("depot", "Depot::index");
    $routes->post("depot", "Depot::depose");
});