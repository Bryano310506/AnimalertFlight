<?php

use app\controllers\UtilisateurControler;
use app\middlewares\SecurityHeadersMiddleware;
use app\models\Utilisateur;
use app\services\UtilisateurService;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {
	$controller = static function () use ($app): UtilisateurControler {
		return new UtilisateurControler(
			new UtilisateurService(new Utilisateur($app->db()))
		);
	};

	$router->get('/', function () {
		Flight::redirect('/index');
	});

	$router->get('/login', static function () use ($controller): void {
		$controller()->showLogin();
	});

	$router->post('/login', static function () use ($controller): void {
		$controller()->login($_POST);
	});

	$router->get('/register', static function () use ($controller): void {
		$controller()->showRegister();
	});

	$router->post('/register', static function () use ($controller): void {
		$controller()->register($_POST);
	});
}, [SecurityHeadersMiddleware::class]);