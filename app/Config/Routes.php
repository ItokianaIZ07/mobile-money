<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group('/login',function($routes){
    $routes->get("", "Login::index");
    $routes->post("/log", "User::login");
});


$routes->group("/", function($routes){
    $routes->get("", 'Accueil::index');
    $routes->post('validate', "Caisse::createSession");
});

$routes->group("/achat", function($routes){
    $routes->get('', "Achat::index");
    $routes->post('cloture', "Achat::create");
});