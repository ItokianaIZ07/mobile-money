<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group('/login', function ($routes) {
    $routes->get("", "Login::index");
    $routes->post("/log", "User::login");
});

$routes->group('operator', function ($routes) {
    $routes->get(
        'prefixes',
        'NumeroPrefixController::index'
    );
    $routes->post(
        'prefixes/create',
        'NumeroPrefixController::create'
    );
    $routes->post(
        'prefixes/update/(:num)',
        'NumeroPrefixController::update/$1'
    );
    $routes->get(
        'prefixes/delete/(:num)',
        'NumeroPrefixController::delete/$1'
    );
    $routes->get(
        'operations',
        'OperationController::index'
    );
    $routes->post(
        'operations/createTypeMouvement',
        'OperationController::createTypeMouvement'
    );
    $routes->post(
        'operations/createBareme',
        'OperationController::createBareme'
    );
    $routes->post(
        'operations/updateBareme/(:num)',
        'OperationController::updateBareme/$1'
    );
    $routes->get(
        'operations/delete/(:num)',
        'OperationController::delete/$1'
    );
    $routes->get(
        'accounts',
        'CompteController::index'
    );
    $routes->get(
        'revenue',
        'RevenueController::index'
    );

});

$routes->group("/", function ($routes) {
    $routes->get("", 'Accueil::index');
    $routes->post('validate', "Caisse::createSession");
});

$routes->group("/achat", function ($routes) {
    $routes->get('', "Achat::index");
    $routes->post('cloture', "Achat::create");
});