<?php

namespace app\services;

use app\models\Commande;
use app\models\CommandeLigne;
use InvalidArgumentException;
use RuntimeException;

class CommandeService
{
    protected Commande $commandeModel;
    protected CommandeLigne $ligneModel;

    public function __construct(
        Commande $commandeModel,
        CommandeLigne $ligneModel
    ) {
        $this->commandeModel = $commandeModel;
        $this->ligneModel = $ligneModel;
    }

    public function findAll(): array
    {
        return $this->commandeModel->findAll();
    }

    public function findById(int $id): array|false
    {
        return $this->commandeModel->findById($id);
    }

    public function findDetailsById(int $id): ?array
    {
        return $this->commandeModel->findDetailsById($id);
    }

    public function preparerCreation(array $data): array
    {
        // Vérifier le client
        $idClient = filter_var(
            $data['id_client'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($idClient === false || $idClient === null || $idClient <= 0) {
            throw new InvalidArgumentException(
                'Veuillez sélectionner un client valide.'
            );
        }

        if (!$this->commandeModel->existeClient($idClient)) {
            throw new InvalidArgumentException(
                'Le client sélectionné est introuvable.'
            );
        }

        // Vérifier la référence
        $reference = trim($data['reference'] ?? '');

        if ($reference === '') {
            throw new InvalidArgumentException(
                'La référence de la commande est obligatoire.'
            );
        }

        if ($this->commandeModel->existeReference($reference)) {
            throw new InvalidArgumentException(
                'Cette référence de commande existe déjà.'
            );
        }

        $idGestionnaire = filter_var(
            $data['id_gestionnaire'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($idGestionnaire === false || $idGestionnaire === null || $idGestionnaire <= 0) {
            throw new InvalidArgumentException(
                'Veuillez sélectionner un gestionnaire valide.'
            );
        }

        if (!$this->commandeModel->existeGestionnaire($idGestionnaire)) {
            throw new InvalidArgumentException(
                'Le gestionnaire sélectionné est introuvable.'
            );
        }

        // Récupérer le statut initial
        $idStatut = $this->commandeModel
            ->findStatutIdByLibelle('EN_ATTENTE');

        if ($idStatut === null) {
            throw new RuntimeException(
                'Le statut EN_ATTENTE est introuvable.'
            );
        }

        return [
            'reference' => $reference,
            'id_client' => $idClient,
            'id_gestionnaire' => $idGestionnaire,
            'id_statut' => $idStatut,
            'remarques' => trim($data['remarques'] ?? ''),
            'date_commande' => $data['date_commande'] ?? date('Y-m-d')
        ];
    }

    public function finaliserCreation(array $commande, array $lignes): int
    {
        if ($lignes === []) {
            throw new InvalidArgumentException(
                'Ajoutez au moins un produit avant de valider la commande.'
            );
        }

        foreach ($lignes as $ligne) {
            $idProduit = filter_var(
                $ligne['id_produit'] ?? null,
                FILTER_VALIDATE_INT
            );
            $quantite = filter_var(
                $ligne['quantite'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($idProduit === false || $idProduit === null || $idProduit <= 0 ||
                $quantite === false || $quantite === null || $quantite <= 0) {
                throw new InvalidArgumentException(
                    'Un produit ou une quantité est invalide.'
                );
            }
        }

        return $this->commandeModel->transaction(function () use ($commande, $lignes): int {
            $idCommande = $this->commandeModel->save($commande);

            foreach ($lignes as $ligne) {
                $this->ligneModel->ajouter(
                    $idCommande,
                    (int) $ligne['id_produit'],
                    (int) $ligne['quantite']
                );
            }

            return $idCommande;
        });
    }

    public function update(int $id, array $data): int
    {
        if ($this->commandeModel->findById($id) === false) {
            throw new InvalidArgumentException(
                'Commande introuvable.'
            );
        }

        $idClient = filter_var(
            $data['id_client'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($idClient === false || $idClient === null || $idClient <= 0) {
            throw new InvalidArgumentException(
                'Veuillez sélectionner un client valide.'
            );
        }

        if (!$this->commandeModel->existeClient($idClient)) {
            throw new InvalidArgumentException(
                'Le client sélectionné est introuvable.'
            );
        }

        $idGestionnaire = filter_var(
            $data['id_gestionnaire'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($idGestionnaire === false || $idGestionnaire === null || $idGestionnaire <= 0 ||
            !$this->commandeModel->existeGestionnaire($idGestionnaire)) {
            throw new InvalidArgumentException(
                'Veuillez sélectionner un gestionnaire valide.'
            );
        }

        $reference = trim($data['reference'] ?? '');

        if ($reference === '') {
            throw new InvalidArgumentException(
                'La référence est obligatoire.'
            );
        }

        $commandeActuelle = $this->commandeModel->findById($id);

        if ($commandeActuelle['reference'] !== $reference &&
            $this->commandeModel->existeReference($reference)) {

            throw new InvalidArgumentException(
                'Cette référence existe déjà.'
            );
        }

        return $this->commandeModel->update($id, [
            'reference' => $reference,
            'id_client' => $idClient,
            'id_gestionnaire' => $idGestionnaire,
            'remarques' => trim($data['remarques'] ?? ''),
            'date_commande' => $data['date_commande'] ?? date('Y-m-d')
        ]);
    }

    public function supprimer(int $id): int
    {
        if ($this->commandeModel->findById($id) === false) {
            throw new InvalidArgumentException(
                'Commande introuvable.'
            );
        }

        return $this->commandeModel->transaction(function () use ($id): int {

            $this->ligneModel->softDeleteByCommande($id);

            return $this->commandeModel->softDelete($id);
        });
    }

    public function annuler(int $id): int
    {
        if ($this->commandeModel->findById($id) === false) {
            throw new InvalidArgumentException(
                'Commande introuvable.'
            );
        }

        $idStatut = $this->commandeModel
            ->findStatutIdByLibelle('ANNULEE');

        if ($idStatut === null) {
            throw new RuntimeException(
                'Le statut ANNULEE est introuvable.'
            );
        }

        return $this->commandeModel->update($id, [
            'id_statut' => $idStatut
        ]);
    }

    public function findStatutIdByLibelle(string $libelle): ?int
    {
        return $this->commandeModel->findStatutIdByLibelle($libelle);
    }
}