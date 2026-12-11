<?php

namespace app\services;

use app\models\Commande;
use InvalidArgumentException;
use RuntimeException;

class CommandeService
{
    protected Commande $commandeModel;

    public function __construct(Commande $commandeModel)
    {
        $this->commandeModel = $commandeModel;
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

    public function creerCommande(int $idUtilisateur, array $data): int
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

        // Récupérer le gestionnaire connecté
        $idGestionnaire = $this->commandeModel
            ->findGestionnaireIdByUtilisateurId($idUtilisateur);

        if ($idGestionnaire === null) {
            throw new InvalidArgumentException(
                'Aucun gestionnaire associé à cet utilisateur.'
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

        // Préparer les données à enregistrer
        $commande = [
            'reference' => $reference,
            'id_client' => $idClient,
            'id_gestionnaire' => $idGestionnaire,
            'id_statut' => $idStatut,
            'remarques' => trim($data['remarques'] ?? ''),
            'date_commande' => $data['date_commande'] ?? date('Y-m-d')
        ];

        return $this->commandeModel->save($commande);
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

        return $this->commandeModel->delete($id);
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