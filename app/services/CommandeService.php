<?php

namespace app\services;

use app\models\Commande;
use app\models\CommandeLigne;
use app\models\HistoriqueStatutCommande;
use InvalidArgumentException;
use RuntimeException;

class CommandeService
{
    protected Commande $commandeModel;
    protected CommandeLigne $ligneModel;
    protected HistoriqueStatutCommande $historiqueModel;
    protected AuditLogService $auditLogService;

    public function __construct(
        Commande $commandeModel,
        CommandeLigne $ligneModel,
        HistoriqueStatutCommande  $historiqueModel
    ) {
        $this->commandeModel = $commandeModel;
        $this->ligneModel = $ligneModel;
        $this->historiqueModel = $historiqueModel;
        $this->auditLogService = new AuditLogService(new \app\models\AuditLog(\Flight::db()), new \app\models\Action(\Flight::db()));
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

            if (
                $idProduit === false || $idProduit === null || $idProduit <= 0 ||
                $quantite === false || $quantite === null || $quantite <= 0
            ) {
                throw new InvalidArgumentException(
                    'Un produit ou une quantité est invalide.'
                );
            }
        }

        $idUtilisateur = $_SESSION['auth_user']['id'] ?? null;

        return $this->commandeModel->transaction(
            function () use ($commande, $lignes, $idUtilisateur): int {

                $idCommande = $this->commandeModel->save($commande);

                foreach ($lignes as $ligne) {
                    $this->ligneModel->ajouter(
                        $idCommande,
                        (int) $ligne['id_produit'],
                        (int) $ligne['quantite']
                    );
                }

                $this->historiqueModel->create(
                    $idCommande,
                    null,
                    (int) $commande['id_statut'],
                    $idUtilisateur !== null ? (int) $idUtilisateur : null
                );

                return $idCommande;
            }
        );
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

            $this->auditLogService->deleteAction('commande', 'Commande soft deleted with ID: ' . $id);
            $this->ligneModel->softDeleteByCommande($id);

            return $this->commandeModel->softDelete($id);
        });
    }

    public function changerStatut(int $id, string $nouveauLibelle): int
    {
        $commande = $this->commandeModel->findById($id);

        if ($commande === false) {
            throw new InvalidArgumentException(
                'Commande introuvable.'
            );
        }

        $idEnAttente = $this->commandeModel
            ->findStatutIdByLibelle('EN_ATTENTE');

        $idEnCours = $this->commandeModel
            ->findStatutIdByLibelle('EN_COURS');

        $idTerminee = $this->commandeModel
            ->findStatutIdByLibelle('TERMINEE');

        $idAnnulee = $this->commandeModel
            ->findStatutIdByLibelle('ANNULEE');

        if (
            $idEnAttente === null ||
            $idEnCours === null ||
            $idTerminee === null ||
            $idAnnulee === null
        ) {
            throw new RuntimeException(
                'Un ou plusieurs statuts sont introuvables.'
            );
        }

        $transitions = [
            $idEnAttente => [$idEnCours, $idAnnulee],
            $idEnCours => [$idTerminee, $idAnnulee]
        ];

        $ancienIdStatut = (int) $commande['id_statut'];

        $nouveauIdStatut = $this->commandeModel
            ->findStatutIdByLibelle($nouveauLibelle);

        if ($nouveauIdStatut === null) {
            throw new InvalidArgumentException(
                'Le nouveau statut est introuvable.'
            );
        }

        if (
            !isset($transitions[$ancienIdStatut]) ||
            !in_array($nouveauIdStatut, $transitions[$ancienIdStatut], true)
        ) {
            throw new InvalidArgumentException(
                'Cette transition de statut n\'est pas autorisée.'
            );
        }

        $idUtilisateur = $_SESSION['auth_user']['id'] ?? null;

        // dans une seule transaction.
        return $this->commandeModel->transaction(
            function () use (
                $id,
                $ancienIdStatut,
                $nouveauIdStatut,
                $idUtilisateur
            ): int {
                $resultat = $this->commandeModel->update($id, [
                    'id_statut' => $nouveauIdStatut
                ]);

                $this->historiqueModel->create(
                    $id,
                    $ancienIdStatut,
                    $nouveauIdStatut,
                    $idUtilisateur !== null ? (int) $idUtilisateur : null
                );

                return $resultat;
            }
        );
    }

  
    public function annuler(int $id): int
    {
        return $this->changerStatut($id, 'ANNULEE');
    }

    public function findStatutIdByLibelle(string $libelle): ?int
    {
        return $this->commandeModel->findStatutIdByLibelle($libelle);
    }

    public function findHistoriqueByCommande(int $idCommande): array
    {
        return $this->historiqueModel->findByCommande($idCommande);
    }

    public function findByProduitAndStatut(int $idProduit, string $statutLibelle = 'TERMINEE'): array
    {
        return $this->commandeModel->findByProduitAndStatut($idProduit, $statutLibelle);
    }

    public function getQuantiteByProduitAndStatut(int $idProduit, string $statutLibelle = 'TERMINEE'): int
    {
        $commandes = $this->findByProduitAndStatut($idProduit, $statutLibelle);

        return (int) array_sum(array_column($commandes, 'quantite'));
    }
}