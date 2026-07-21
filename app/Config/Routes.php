<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group('/',function($routes){
    $routes->get("", "Login::index");
    $routes->post("/login", "Compte::login");
    $routes->get("/suffix/list", "Prefix::list");
});

$routes->group("/client/", function($routes){
    $routes->get("", "Compte::index");
    $routes->get("logout", "Compte::logout");
    $routes->get("historique", "Historique::index");
    $routes->get("depot", "Depot::index");
    $routes->post("depot", "Depot::depose");
    $routes->get("retrait", "Retrait::index");
    $routes->post("retrait/api-frais", "Retrait::frais");
    $routes->post("retrait", "Retrait::retrait");
    $routes->get("transfert", "Transfert::index");
    $routes->post("transfert/api-frais", "Transfert::frais");
    $routes->post("transfert", "Transfert::transfert");
    $routes->get("epargne", "EpargneController::index");
    $routes->post("epargne/create", "EpargneController::create");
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
    $routes->get(
        'dashboard',
        'DashboardController::index'
    );

});