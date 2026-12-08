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

use app\controllers\ProprietaireControler;
/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->group('/client', function(Router $router) use ($app) {
		$router->get('/', function() use ($app) {
			$controller = new ClientControler(new ClientService($app));
			$page = max(1, (int) ($_GET['page'] ?? 1));
			$controller->showWithPagination($page, 10);
		});	
		$router->get('/create', function() use ($app) {
			$controller = new ClientControler(new ClientService($app));
			$controller->showForm();
		});
		$router->post('/create', function() use ($app) {
			$controller = new ClientControler(new ClientService($app));
			$controller->save($_POST);
		});
		$router->get('/update/@id', function($id) use ($app) {
			$controller = new ClientControler(new ClientService($app));
			$controller->showForm((int) $id);
		});
		$router->post('/update/@id', function($id) use ($app) {
			$controller = new ClientControler(new ClientService($app));
			$controller->update((int) $id, $_POST);
		});
    $router->get('/@id', [
      ProprietaireControler::class,
      'details'
    ]);
    $router->post('/@id/supprimer', [
      ProprietaireControler::class,
      'desactiverClient'
    ]);
	});

	$router->get('/test-direct', function() {
		echo 'Route OK';
	});
	
}, [ SecurityHeadersMiddleware::class ]);