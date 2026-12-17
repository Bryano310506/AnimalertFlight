<?php

namespace app\controllers;

use app\models\Client;
use app\models\Commande;
use app\models\Produit;

use app\models\CommandeLigne;
use app\models\AuditLog;
use app\models\Action;
use app\services\AuditLogService;

class CorbeilleController
{
    private Client $clientModel;
    private Commande $commandeModel;
    private Produit $produitModel;
    private CommandeLigne $ligneModel;
    private AuditLogService $auditLogService;

    public function __construct(
        Client $clientModel,
        Commande $commandeModel,
        Produit $produitModel,
        CommandeLigne $ligneModel,
        AuditLogService $auditLogService
    ) {
        $this->clientModel = $clientModel;
        $this->commandeModel = $commandeModel;
        $this->produitModel = $produitModel;
        $this->ligneModel = $ligneModel;
        $this->auditLogService = $auditLogService;
    }

    public function index()
    {
        $clients = $this->clientModel->findDeleted();
        $commandes = $this->commandeModel->findDeleted();
        $produits = $this->produitModel->findDeleted();

        \Flight::render('corbeille/corbeille-liste', [
            'clients' => $clients,
            'commandes' => $commandes,
            'produits' => $produits
        ]);
    }

    public function restaurer(string $type, int $id): void
    {
        $restaure = 0;
        $table = '';

        if ($type === 'client') {
            $restaure = $this->clientModel->restore($id);
            $table = 'client';
        } elseif ($type === 'commande') {
            $restaure = $this->commandeModel->restore($id);

            if ($restaure > 0) {
                $this->ligneModel->restoreByCommande($id);
            }

            $table = 'commande';
        } elseif ($type === 'produit') {
            $restaure = $this->produitModel->restore($id);
            $table = 'produit';
        } else {
            \Flight::halt(400, 'Type de suppression invalide.');
            return;
        }

        if ($restaure === 0) {
            \Flight::halt(404, 'Élément introuvable dans la corbeille.');
            return;
        }

        $this->auditLogService->restoreAction(
            $table,
            ucfirst($type) . ' restored with ID: ' . $id
        );

        \Flight::redirect('/corbeille');
    }

    public function supprimerDefinitivement(string $type, int $id): void
    {
        $supprime = 0;
        $table = '';

        try {
            if ($type === 'client') {
                $supprime = $this->clientModel->forceDelete($id);
                $table = 'client';

            } elseif ($type === 'commande') {
                $supprime = $this->commandeModel->forceDelete($id);
                $table = 'commande';

            } elseif ($type === 'produit') {
                $supprime = $this->produitModel->forceDelete($id);
                $table = 'produit';

            } else {
                \Flight::halt(400, 'Type de suppression invalide.');
                return;
            }

            if ($supprime === 0) {
                \Flight::halt(404, 'Élément introuvable dans la corbeille.');
                return;
            }

            $this->auditLogService->forceDeleteAction(
                $table,
                ucfirst($type) . ' permanently deleted with ID: ' . $id
            );

            \Flight::redirect('/corbeille');

        } catch (\RuntimeException $e) {
            \Flight::halt(409, $e->getMessage());
        }
    }
}