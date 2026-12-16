<?php

namespace app\controllers;

use app\models\Client;
use app\models\Commande;
use app\models\Produit;

class CorbeilleController
{
    private Client $clientModel;
    private Commande $commandeModel;
    private Produit $produitModel;

    public function __construct(
        Client $clientModel,
        Commande $commandeModel,
        Produit $produitModel
    ) {
        $this->clientModel = $clientModel;
        $this->commandeModel = $commandeModel;
        $this->produitModel = $produitModel;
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
}