<?php

namespace app\services;

use app\models\CommandeLigne;
use app\models\Commande;

use InvalidArgumentException;

class CommandeLigneService
{
    protected CommandeLigne $ligneModel;
    protected Commande $commandeModel;

    public function __construct(
        CommandeLigne $ligneModel,
        Commande $commandeModel
    ) {
        $this->ligneModel = $ligneModel;
        $this->commandeModel = $commandeModel;
    }

    public function findByCommande(int $idCommande): array
    {
        $this->verifierCommande($idCommande);

        return $this->ligneModel->findByCommande($idCommande);
    }

    public function ajouter(
        int $idCommande,
        int $idProduit,
        int $quantite
    ): int {

        $this->verifierCommande($idCommande);

        if ($idProduit <= 0) {
            throw new InvalidArgumentException(
                'Veuillez sélectionner un produit valide.'
            );
        }

        return $this->ligneModel->ajouter(
            $idCommande,
            $idProduit,
            $quantite
        );
    }

    public function modifier(
        int $idCommande,
        int $idLigne,
        int $quantite
    ): int {

        $this->verifierCommande($idCommande);

        $resultat = $this->ligneModel->modifier(
            $idCommande,
            $idLigne,
            $quantite
        );

        if ($resultat === 0) {
            throw new InvalidArgumentException(
                'Ligne de commande introuvable ou quantité inchangée.'
            );
        }

        return $resultat;
    }

    public function supprimer(
        int $idCommande,
        int $idLigne
    ): int {

        $this->verifierCommande($idCommande);

        $resultat = $this->ligneModel->supprimer(
            $idCommande,
            $idLigne
        );

        if ($resultat === 0) {
            throw new InvalidArgumentException(
                'Ligne de commande introuvable.'
            );
        }

        return $resultat;
    }

    public function calculerTotal(int $idCommande): float
    {
        $this->verifierCommande($idCommande);

        return $this->ligneModel->calculerTotal($idCommande);
    }

    private function verifierCommande(int $idCommande): void
    {
        if ($idCommande <= 0 ||
            $this->commandeModel->findById($idCommande) === false) {

            throw new InvalidArgumentException(
                'Commande introuvable.'
            );
        }
    }
}