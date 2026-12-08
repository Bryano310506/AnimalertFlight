<?php

use app\controllers\CandidatController;
use app\controllers\EtatController;
use app\controllers\VoixController;
use app\middlewares\SecurityHeadersMiddleware;
use app\services\VoixService;
use flight\Engine;
use flight\net\Router;

use app\controllers\ClientControler;
use app\services\ClientService;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->group('/client', function(Router $router) use ($app) {
		$router->get('/', function() use ($app) {
			$controller = new ClientControler(new ClientService($app));
			$controller->show();
		});	
	});

	$router->get('/test-direct', function() {
		echo 'Route OK';
	});

}, [ SecurityHeadersMiddleware::class ]);