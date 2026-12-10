<?php

use flight\Engine;
use flight\net\Router;

use app\controllers\ClientControler;
use app\controllers\ProduitControler;
use app\controllers\ProprietaireControler;
use app\controllers\UtilisateurControler;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;

use app\services\ClientService;
use app\services\ProduitService;
use app\services\UtilisateurService;
use app\services\TypeProduitService;
use app\services\ProprietaireService;

use app\models\Utilisateur;
use app\models\Proprietaire;

/**
 * @var Router $router
 * @var Engine $app
 */

// Toutes les routes utilisent SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {
    $Usercontroller = static function () use ($app): UtilisateurControler {
        return new UtilisateurControler(
            new UtilisateurService(new Utilisateur($app->db()))
        );
    };

    $router->get('/', function () {
        Flight::redirect('/login');
    });

    $router->group('/client', function (Router $router) use ($app) {

        $router->get('/create', function () use ($app) {
            $controller = new ClientControler(new ClientService($app));
            $controller->showForm();
        });

        $router->post('/create', function () use ($app) {
            $controller = new ClientControler(new ClientService($app));
            $controller->save($_POST);
        });

        $router->get('/update/@id', function ($id) use ($app) {
            $controller = new ClientControler(new ClientService($app));
            $controller->showForm((int) $id);
        });

        $router->post('/update/@id', function ($id) use ($app) {
            $controller = new ClientControler(new ClientService($app));
            $controller->update((int) $id, $_POST);
        });

        $router->post('/delete/@id', [
            ProprietaireControler::class,
            'desactiverClient',
        ]);

    }, [new RoleMiddleware(['ADMINISTRATEUR', 'GESTIONNAIRE'])]);

    $router->group('/client', function (Router $router) use ($app) {

        $router->get('/', function () use ($app) {
            $controller = new ClientControler(new ClientService($app));

            $page = max(1, (int) ($_GET['page'] ?? 1));

            $controller->showWithPagination($page, 10);
        });

        $router->get('/@id', [
            ProprietaireControler::class,
            'details',
        ]);

    }, [new RoleMiddleware(['ADMINISTRATEUR', 'VETERINAIRE', 'GESTIONNAIRE', 'VISITEUR'])]);

    $router->group('/produit', function (Router $router) use ($app) {

        $router->get('/create', function () use ($app) {
            $controller = new ProduitControler(new ProduitService($app));
            $controller->ajouter();
        });

        $router->post('/create', function () use ($app) {
            $controller = new ProduitControler(new ProduitService($app));
            $controller->enregistrer();
        });

        $router->get('/update/@id', function ($id) use ($app) {
            $controller = new ProduitControler(new ProduitService($app));
            $controller->modifier($id);
        });

        $router->post('/update/@id', function ($id) use ($app) {
            $controller = new ProduitControler(new ProduitService($app));
            $controller->mettreAJour($id);
        });
    }, [new RoleMiddleware(['ADMINISTRATEUR', 'GESTIONNAIRE'])]);

    $router->group('/produit', function (Router $router) use ($app) {

        $router->get('/', function () use ($app) {
            $controller = new ProduitControler(new ProduitService($app));
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $controller->showWithPagination($page, 10);
        });

        $router->get('/@id', function ($id) use ($app) {
            $controller = new ProduitControler(new ProduitService($app));
            $controller->showDetails((int) $id);
        });

    }, [new RoleMiddleware(['ADMINISTRATEUR', 'GESTIONNAIRE', 'VETERINAIRE', 'VISITEUR'])]);

    $router->group('/errors', function (Router $router) {

        $router->get('/acces-refuse', function () {
            Flight::render('errors/forbidden');
        });

    });

    $router->get('/login', static function () use ($Usercontroller): void {
        $Usercontroller()->showLogin();
    });

    $router->post('/login', static function () use ($Usercontroller): void {
        $Usercontroller()->login($_POST);
    });

    $router->post('/logout', static function () use ($Usercontroller): void {
        $Usercontroller()->deconnexion();
    });

    $router->get('/register', static function () use ($Usercontroller): void {
        $Usercontroller()->showRegister();
    });

    $router->post('/register', static function () use ($Usercontroller): void {
        $Usercontroller()->register($_POST);
    });

}, [SecurityHeadersMiddleware::class]);