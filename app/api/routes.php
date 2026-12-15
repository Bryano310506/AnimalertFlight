<?php

use flight\net\Router;
use app\api\v1\CommandeControllerV1;
use app\models\Commande;

/**
 * @var Router $router
 * @var \flight\Engine $app
 */

$router->group('/api/v1', function (Router $router) use ($app){
    $commandeController = new CommandeControllerV1(
        new Commande($app->db())
    );

    $router->get('/commandes', [$commandeController, 'lister']);
});

?>