<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('/', function($routes){
    $routes->get(
        '',
        'Login::index'
    );
    $routes->post(
        'login',
        'Compte::login'
    );
    $routes->get(
        'prefix/list',
        'Prefix::list'
    );
    $routes->get(
        'prefix/list-own',
        'Prefix::listOwn'
    );

});
$routes->group('client', function($routes){
    $routes->get(
        '',
        'Compte::index'
    );
    $routes->get(
        'logout',
        'Compte::logout'
    );
    $routes->get(
        'historique',
        'Transaction::index'
    );
    $routes->get(
        'depot',
        'Depot::index'
    );
    $routes->post(
        'depot',
        'Depot::depose'
    );
    $routes->get(
        'retrait',
        'Retrait::index'
    );
    $routes->post(
        'retrait/api-frais',
        'Retrait::frais'
    );
    $routes->post(
        'retrait',
        'Retrait::retrait'
    );
    $routes->get(
        'transfert',
        'Transfert::index'
    );
    $routes->post(
        'transfert/api-frais',
        'Transfert::frais'
    );
    $routes->post(
        'transfert',
        'Transfert::transfert'
    );

});

$routes->group('operator', function($routes){
    $routes->get('prefixes', 'Prefix::index');
    $routes->post('prefixes/create', 'Prefix::create');
    $routes->post('prefixes/update/(:num)', 'Prefix::update/$1');
    $routes->get('prefixes/delete/(:num)', 'Prefix::delete/$1');

    $routes->get('operations', 'Operation::index');
    $routes->post('operations/createTypeMouvement', 'Operation::createTypeMouvement');
    $routes->post('operations/createBareme', 'Operation::createBareme');
    $routes->post('operations/updateBareme/(:num)', 'Operation::updateBareme/$1');
    $routes->get('operations/delete/(:num)', 'Operation::delete/$1');

    $routes->get('operateurs', 'Operateur::index');
    $routes->post('operateurs/create', 'Operateur::create');
    $routes->post('operateurs/update/(:num)', 'Operateur::update/$1');
    $routes->get('operateurs/delete/(:num)', 'Operateur::delete/$1');

    $routes->get('accounts', 'Compte::accounts');
    $routes->get('revenue', 'Revenue::index');
    $routes->get('dashboard', 'Dashboard::index');
});