<?php

use app\controllers\CandidatController;
use app\controllers\EtatController;
use app\controllers\VoixController;
use app\middlewares\SecurityHeadersMiddleware;
use app\services\VoixService;
use flight\Engine;
use flight\net\Router;

use app\controllers\ProprietaireControler;
/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() {
		Flight::redirect('/index');
	});

	$router->get('/client/@id', [
		ProprietaireControler::class,
		'details'
	]);

	$router->post('/client/@id/supprimer', [
		ProprietaireControler::class,
		'desactiverClient'
	]);
	
}, [ SecurityHeadersMiddleware::class ]);