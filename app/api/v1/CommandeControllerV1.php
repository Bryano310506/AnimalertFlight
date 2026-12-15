<?php

namespace app\api\v1;

use app\models\Commande;

Class CommandeControllerV1{

    private Commande $commandeModel;

    public function __construct(Commande $commandeModel)
    {
        $this->commandeModel = $commandeModel;
    }

    public function lister()
    {
        $commandes = $this->commandeModel->findAll();

        \Flight::json($commandes);
    }
}

?>