<?php

use flight\Engine;
use flight\net\Router;

use app\controllers\ClientControler;
use app\controllers\ProduitControler;
use app\controllers\ProprietaireControler;
use app\controllers\UtilisateurControler;
use app\controllers\CommandeControler;
use app\controllers\DashboardController;
use app\controllers\AuditLogController;
use app\controllers\CorbeilleController;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;

use app\services\ClientService;
use app\services\ProduitService;
use app\services\UtilisateurService;
use app\services\TypeProduitService;
use app\services\ProprietaireService;
use app\services\CommandeService;
use app\services\GestionnaireService;
use app\services\DashboardService;
use app\models\HistoriqueStatutCommande;


use app\models\Utilisateur;
use app\models\Proprietaire;
use app\models\Commande;
use app\models\CommandeLigne;
use app\services\CommandeLigneService;

use app\controllers\PasswordResetController;
use app\models\PasswordResetToken;
use app\services\PasswordResetService;

use app\controllers\UserPreferenceController;
use app\models\UserPreference;
use app\services\UserPreferenceService;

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

    $PreferenceController = static function () use ($app): UserPreferenceController {
        $preferenceModel = new UserPreference($app->db());

        $preferenceService = new UserPreferenceService($preferenceModel);

        return new UserPreferenceController($preferenceService);
    };

    $PasswordResetController = static function () use ($app): \app\controllers\PasswordResetController {

        $db = $app->db();

        $utilisateurModel = new \app\models\Utilisateur($db);
        $tokenModel = new \app\models\PasswordResetToken($db);

        $passwordResetService = new \app\services\PasswordResetService(
            $utilisateurModel,
            $tokenModel
        );

        return new \app\controllers\PasswordResetController(
            $passwordResetService
        );
    };

$CommandeController = static function () use ($app): CommandeControler {

    $commandeModel = new Commande($app->db());
    $ligneModel = new CommandeLigne($app->db());
    $historiqueModel = new HistoriqueStatutCommande($app->db());

    $commandeService = new CommandeService(
        $commandeModel,
        $ligneModel,
        $historiqueModel
    );

    $ligneService = new CommandeLigneService(
        $ligneModel,
        $commandeModel
    );

    $clientService = new ClientService($app);
    $produitService = new ProduitService($app);

    return new CommandeControler(
        $commandeService,
        $ligneService,
        $clientService,
        new GestionnaireService(new \app\models\Gestionnaire($app->db())),
        $produitService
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

        // $router->post('/delete/@id', function ($id) use ($app) {
        //     $controller = new ClientControler(new ClientService($app));
        //     $controller->supprimer((int) $id);
        // });

    }, [new RoleMiddleware(['ADMINISTRATEUR', 'GESTIONNAIRE'])]);

    $router->group('/client', function (Router $router) use ($app) {
      
        $router->get('/', function () use ($app) {
            $controller = new ClientControler(new ClientService($app));

            $page = max(1, (int) ($_GET['page'] ?? 1));
            $sortColumn = isset($_GET['sort']) ? (string) $_GET['sort'] : null;
            $sortOrder = (string) ($_GET['order'] ?? 'asc');
            $search = isset($_GET['q']) ? (string) $_GET['q'] : null;

            $controller->showWithPagination($page, 10, $sortColumn, $sortOrder, $search);
        });

        $router->get('/@id', [
            ProprietaireControler::class,
            'details',
        ]);

    }, [new RoleMiddleware(['ADMINISTRATEUR', 'VETERINAIRE', 'GESTIONNAIRE', 'VISITEUR'])]);

    $router->group('/produits', function (Router $router) use ($app) {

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

        $router->get('/', function () use ($app) {
            $controller = new ProduitControler(new ProduitService($app));
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $sortColumn = isset($_GET['sort']) ? (string) $_GET['sort'] : null;
            $sortOrder = (string) ($_GET['order'] ?? 'asc');
            $search = isset($_GET['q']) ? (string) $_GET['q'] : null;
            $categoryValue = $_GET['categorie'] ?? null;
            $categoryId = null;
            if ($categoryValue !== null && $categoryValue !== '') {
                $categoryId = is_scalar($categoryValue)
                    ? filter_var((string) $categoryValue, FILTER_VALIDATE_INT)
                    : false;
                $categoryId = $categoryId === false ? 0 : $categoryId;
            }
            $controller->showWithPagination($page, 10, $sortColumn, $sortOrder, $search, $categoryId);
        });

        $router->get('/@id', function ($id) use ($app) {
            $controller = new ProduitControler(new ProduitService($app));
            $controller->showDetails((int) $id);
        });

        $router->post('/delete/@id', function ($id) use ($app) {
            $controller = new ProduitControler(new ProduitService($app));
            $controller->supprimer($id);
        });

    }, [new RoleMiddleware(['ADMINISTRATEUR', 'GESTIONNAIRE'])]);

    $router->group('/commande', function (Router $router) use ($CommandeController) {
        $router->get('/create', function () use ($CommandeController) {
            $controller = $CommandeController();
            $controller->showForm();
        });

        $router->post('/create', function () use ($CommandeController) {
            $controller = $CommandeController();
            $controller->save(Flight::request()->data->getData());
        });

        $router->get('/nouvelle/lignes', function () use ($CommandeController) {
            $CommandeController()->showBrouillonLignes();
        });

        $router->post('/nouvelle/lignes/ajouter', function () use ($CommandeController) {
            $CommandeController()->ajouterLignesBrouillon(
                Flight::request()->data->getData()
            );
        });

        $router->post('/nouvelle/lignes/@idProduit/delete', function ($idProduit) use ($CommandeController) {
            $CommandeController()->supprimerLigneBrouillon((int) $idProduit);
        });

        $router->post('/nouvelle/valider', function () use ($CommandeController) {
            $CommandeController()->finaliserBrouillon();
        });

        $router->post('/nouvelle/annuler', function () use ($CommandeController) {
            $CommandeController()->annulerBrouillon();
        });

        $router->get('/update/@id', function ($id) use ($CommandeController) {
            $controller = $CommandeController();
            $controller->showForm((int) $id);
        });

        $router->post('/update/@id', function ($id) use ($CommandeController) {
            $controller = $CommandeController();
            $controller->update(
                (int) $id,
                Flight::request()->data->getData()
            );
        });

        $router->post('/@id/annuler', function ($id) use ($CommandeController) {
            $controller = $CommandeController();
            $controller->annuler((int) $id);
        });

        $router->post('/@id/delete', function ($id) use ($CommandeController) {
            $controller = $CommandeController();
            $controller->supprimer((int) $id);
        });

        $router->get('/@id/lignes', function ($id) use ($CommandeController) {
            $controller = $CommandeController();
            $controller->showLignes((int) $id);
        });

        $router->post('/@id/ligne/create', function ($id) use ($CommandeController) {
            $controller = $CommandeController();
            $controller->ajouterLigne(
                (int) $id,
                Flight::request()->data->getData()
            );
        });

        $router->post('/@id/ligne/@idLigne/update', function ($id, $idLigne) use ($CommandeController) {
            $controller = $CommandeController();

            $data = Flight::request()->data->getData();

            $controller->modifierLigne(
                (int) $id,
                (int) $idLigne,
                (int) $data['quantite']
            );
        });

        $router->post('/@id/ligne/@idLigne/delete', function ($id, $idLigne) use ($CommandeController) {
            $controller = $CommandeController();
            $controller->supprimerLigne(
                (int) $id,
                (int) $idLigne
            );
        });

        $router->post('/@id/lignes/create', function ($id) use ($CommandeController) {

        $controller = $CommandeController();

        $controller->ajouterPlusieursLignes(
            (int) $id,
            Flight::request()->data->getData()
        );

    });

    }, [new RoleMiddleware(['GESTIONNAIRE', 'ADMINISTRATEUR'])]);

    $router->group('/commande', function (Router $router) use ($CommandeController) {

        $router->get('/', function () use ($CommandeController) {
            $controller = $CommandeController();
            $controller->show();
        });

        $router->get('/@id', function ($id) use ($CommandeController) {
            $controller = $CommandeController();
            $controller->showDetails((int) $id);
        });

    }, [new RoleMiddleware([
        'ADMINISTRATEUR',
        'GESTIONNAIRE',
        'VETERINAIRE',
        'VISITEUR'
    ])]);

    $router->group('/corbeille', function (Router $router) use ($app) {

        $router->get('/', function () use ($app) {

            $db = $app->db();

            $controller = new CorbeilleController(
                new \app\models\Client($db),
                new \app\models\Commande($db),
                new \app\models\Produit($db),
                new \app\models\CommandeLigne($db),
                new \app\services\AuditLogService(
                    new \app\models\AuditLog($db),
                    new \app\models\Action($db)
                )
            );

            $controller->index();
        });

        $router->post('/restaurer/@type/@id', function ($type, $id) use ($app) {

            $db = $app->db();

            $controller = new CorbeilleController(
                new \app\models\Client($db),
                new \app\models\Commande($db),
                new \app\models\Produit($db),
                new \app\models\CommandeLigne($db),
                new \app\services\AuditLogService(
                    new \app\models\AuditLog($db),
                    new \app\models\Action($db)
                )
            );

            $controller->restaurer($type, (int) $id);

        });

        $router->group('/supprimer-definitivement', function (Router $router) use ($app) {

            $router->post('/@type/@id', function ($type, $id) use ($app) {

                $db = $app->db();

                $controller = new CorbeilleController(
                    new \app\models\Client($db),
                    new \app\models\Commande($db),
                    new \app\models\Produit($db),
                    new \app\models\CommandeLigne($db),
                    new \app\services\AuditLogService(
                        new \app\models\AuditLog($db),
                        new \app\models\Action($db)
                    )
                );

                $controller->supprimerDefinitivement($type, (int) $id);
            });

        }, [new RoleMiddleware(['ADMINISTRATEUR'])]);

    }, [new RoleMiddleware(['ADMINISTRATEUR', 'GESTIONNAIRE'])]);

    $router->group('/dashboard', function (Router $router) use ($app) {

        $router->get('/', function () use ($app) {
            $controller = new DashboardController(
                new DashboardService(new Commande($app->db()))
            );
            $controller->index();
        });

    }, [new RoleMiddleware(['ADMINISTRATEUR', 'GESTIONNAIRE'])]);

    $router->group('/admin', function (Router $router) {

        $router->get('/journal', function () {
            $controller = new AuditLogController();
            $controller->index();
        });

    }, [new RoleMiddleware(['ADMINISTRATEUR'])]);

    $router->get('/verify-email', function() use ($Usercontroller) {
        $userId = $_GET['user_id'] ?? null;

        $Usercontroller()->verifyEmail($userId);

    });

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

	$router->post('/resend-verification', static function () use ($Usercontroller): void {
		$Usercontroller()->resendEmailVerification($_POST);
	});

    $router->get('/password-reset', static function () use ($PasswordResetController): void {
        $PasswordResetController()->showRequestForm();
    });

    $router->post('/password-reset', static function () use ($PasswordResetController): void {
        $PasswordResetController()->requestReset($_POST);
    });

    $router->get('/reset-password', static function () use ($PasswordResetController): void {
        $PasswordResetController()->showResetForm();
    });

    $router->post('/reset-password', static function () use ($PasswordResetController): void {
        $PasswordResetController()->resetPassword($_POST);
    });

    $router->group('/profil', function (Router $router) use ($Usercontroller) {

    $router->get('/', static function () use ($Usercontroller): void {
        $Usercontroller()->showProfile();
    });

    $router->post('/modifier', static function () use ($Usercontroller): void {
        $Usercontroller()->updateProfile($_POST);
    });

    $router->get('/modifier', static function () use ($Usercontroller): void {
        $Usercontroller()->showEditProfile();
    });

    $router->get('/mot-de-passe', static function () use ($Usercontroller): void {
    $Usercontroller()->showChangePassword();
    });

    $router->post('/mot-de-passe', static function () use ($Usercontroller): void {
        $Usercontroller()->changePassword($_POST);
    });

    }, [new RoleMiddleware([
        'ADMINISTRATEUR',
        'GESTIONNAIRE',
        'VETERINAIRE',
        'VISITEUR'
    ])]);


    $router->group('/preferences', function (Router $router) use ($PreferenceController) {

        $router->get('/', function () use ($PreferenceController) {
            $PreferenceController()->show();
        });

        $router->post('/', function () use ($PreferenceController) {
            $PreferenceController()->update($_POST);
        });

    }, [new RoleMiddleware([
        'ADMINISTRATEUR',
        'GESTIONNAIRE',
        'VETERINAIRE',
        'VISITEUR'
    ])]);
    
}, [SecurityHeadersMiddleware::class]);