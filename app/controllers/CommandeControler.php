<?php

namespace app\controllers;

use app\services\CommandeService;
use app\services\CommandeLigneService;
use app\services\ClientService;
use app\services\GestionnaireService;
use app\services\ProduitService;

use Flight;
use InvalidArgumentException;
use RuntimeException;

class CommandeControler
{
    protected CommandeService $commandeService;
    protected CommandeLigneService $ligneService;
    protected ClientService $clientService;
    protected GestionnaireService $gestionnaireService;
    protected ProduitService $produitService;

    public function __construct(
        CommandeService $commandeService,
        CommandeLigneService $ligneService,
        ClientService $clientService,
        GestionnaireService $gestionnaireService,
        ProduitService $produitService
    ) {
        $this->commandeService = $commandeService;
        $this->ligneService = $ligneService;
        $this->clientService = $clientService;
        $this->gestionnaireService = $gestionnaireService;
        $this->produitService = $produitService;
    }

    public function show(): void
    {
        $this->renderView('commande/commande-liste', [
            'commandes' => $this->commandeService->findAll()
        ]);
    }

    public function showForm(?int $id = null): void
    {
        $commande = null;

        if ($id !== null) {
            $commande = $this->commandeService->findById($id);

            if ($commande === false) {
                Flight::halt(404, 'Commande introuvable.');
                return;
            }
        }

        $this->renderView('commande/commande-saisie', [
            'commande' => $commande,
            'isEdit' => $id !== null,
            'clients' => $this->clientService->findAll(),
            'gestionnaires' => $this->gestionnaireService->findAll()
        ]);
    }

    public function save(array $data): void
    {
        $this->ensureSessionStarted();

        $this->runAction(function () use ($data): void {
            $_SESSION['commande_brouillon'] = [
                'commande' => $this->commandeService->preparerCreation($data),
                'lignes' => []
            ];

            Flight::redirect('/commande/nouvelle/lignes');
        });
    }

    public function showBrouillonLignes(): void
    {
        $this->ensureSessionStarted();
        $brouillon = $_SESSION['commande_brouillon'] ?? null;

        if ($brouillon === null) {
            Flight::redirect('/commande/create');
            return;
        }

        $produits = $this->produitService->findAll();
        $produitsParId = [];
        foreach ($produits as $produit) {
            $produitsParId[(int) $produit['id']] = $produit;
        }

        $lignes = [];
        $total = 0.0;
        foreach ($brouillon['lignes'] as $idProduit => $quantite) {
            if (!isset($produitsParId[$idProduit])) {
                continue;
            }

            $produit = $produitsParId[$idProduit];
            $sousTotal = (float) $produit['prix_unitaire'] * (int) $quantite;
            $total += $sousTotal;
            $lignes[] = [
                'id_produit' => (int) $idProduit,
                'nom_produit' => $produit['nom'],
                'prix_unitaire' => $produit['prix_unitaire'],
                'quantite' => (int) $quantite,
                'sous_total' => $sousTotal
            ];
        }

        $this->renderView('commande/commande-brouillon-lignes', [
            'commande' => $brouillon['commande'],
            'lignes' => $lignes,
            'produits' => $produits,
            'total' => $total,
            'clients' => $this->clientService->findAll(),
            'gestionnaires' => $this->gestionnaireService->findAll()
        ]);
    }

    public function ajouterLignesBrouillon(array $data): void
    {
        $this->ensureSessionStarted();

        $this->runAction(function () use ($data): void {
            if (!isset($_SESSION['commande_brouillon'])) {
                throw new InvalidArgumentException('Aucun brouillon de commande à modifier.');
            }

            $produits = $data['produits'] ?? [];
            if (!is_array($produits) || $produits === []) {
                throw new InvalidArgumentException('Veuillez sélectionner au moins un produit.');
            }

            foreach ($produits as $ligne) {
                $idProduit = filter_var($ligne['id_produit'] ?? null, FILTER_VALIDATE_INT);
                $quantite = filter_var($ligne['quantite'] ?? null, FILTER_VALIDATE_INT);

                if ($idProduit === false || $idProduit === null || $idProduit <= 0 ||
                    $quantite === false || $quantite === null || $quantite <= 0 ||
                    $this->produitService->findById($idProduit) === false) {
                    throw new InvalidArgumentException('Un produit ou une quantité est invalide.');
                }

                $_SESSION['commande_brouillon']['lignes'][$idProduit] =
                    ($_SESSION['commande_brouillon']['lignes'][$idProduit] ?? 0) + $quantite;
            }

            Flight::redirect('/commande/nouvelle/lignes');
        });
    }

    public function supprimerLigneBrouillon(int $idProduit): void
    {
        $this->ensureSessionStarted();
        unset($_SESSION['commande_brouillon']['lignes'][$idProduit]);
        Flight::redirect('/commande/nouvelle/lignes');
    }

    public function finaliserBrouillon(): void
    {
        $this->ensureSessionStarted();

        $this->runAction(function (): void {
            $brouillon = $_SESSION['commande_brouillon'] ?? null;
            if ($brouillon === null) {
                throw new InvalidArgumentException('Aucun brouillon de commande à valider.');
            }

            $lignes = [];
            foreach ($brouillon['lignes'] as $idProduit => $quantite) {
                $lignes[] = [
                    'id_produit' => (int) $idProduit,
                    'quantite' => (int) $quantite
                ];
            }

            $idCommande = $this->commandeService->finaliserCreation(
                $brouillon['commande'],
                $lignes
            );
            unset($_SESSION['commande_brouillon']);

            Flight::redirect('/commande/' . $idCommande);
        });
    }

    public function annulerBrouillon(): void
    {
        $this->ensureSessionStarted();
        unset($_SESSION['commande_brouillon']);
        Flight::redirect('/commande');
    }

    public function update(int $id, array $data): void
    {
        $this->runAction(function () use ($id, $data): void {

            $this->commandeService->update($id, $data);

            Flight::redirect('/commande/' . $id);
        });
    }

    public function supprimer(int $id): void
    {
        $this->runAction(function () use ($id): void {

            $this->commandeService->supprimer($id);

            Flight::redirect('/commande');
        });
    }

    public function annuler(int $id): void
    {
        $this->runAction(function () use ($id): void {

            $this->commandeService->annuler($id);

            Flight::redirect('/commande/' . $id);
        });
    }

    public function showLignes(int $idCommande): void
    {
        $this->runAction(function () use ($idCommande): void {

            $commande = $this->commandeService->findDetailsById(
                $idCommande
            );

            if ($commande === null) {
                Flight::halt(404, 'Commande introuvable.');
                return;
            }

            $this->renderView('commande/commande-lignes', [
                'commande' => $commande,
                'lignes' => $this->ligneService->findByCommande($idCommande),
                'produits' => $this->produitService->findAll(),
                'total' => $this->ligneService->calculerTotal($idCommande)
            ]);
        });
    }

    public function ajouterLigne(int $idCommande, array $data): void
    {
        $this->runAction(function () use ($idCommande, $data): void {

            $idProduit = (int) ($data['id_produit'] ?? 0);
            $quantite = (int) ($data['quantite'] ?? 0);

            $this->ligneService->ajouter(
                $idCommande,
                $idProduit,
                $quantite
            );

            Flight::redirect('/commande/' . $idCommande . '/lignes');
        });
    }

    public function modifierLigne(
        int $idCommande,
        int $idLigne,
        int $quantite
    ): void {

        $this->runAction(function () use (
            $idCommande,
            $idLigne,
            $quantite
        ): void {

            $this->ligneService->modifier(
                $idCommande,
                $idLigne,
                $quantite
            );

            Flight::redirect('/commande/' . $idCommande . '/lignes');
        });
    }

    public function supprimerLigne(
        int $idCommande,
        int $idLigne
    ): void {

        $this->runAction(function () use (
            $idCommande,
            $idLigne
        ): void {

            $this->ligneService->supprimer(
                $idCommande,
                $idLigne
            );

            Flight::redirect('/commande/' . $idCommande . '/lignes');
        });
    }

	public function ajouterPlusieursLignes(
    int $idCommande,
    array $data
	): void {

		$this->runAction(function () use (
			$idCommande,
			$data
		): void {

			if (
				!isset($data['produits']) ||
				!is_array($data['produits']) ||
				empty($data['produits'])
			) {
				throw new InvalidArgumentException(
					'Veuillez sélectionner au moins un produit.'
				);
			}

			foreach ($data['produits'] as $produit) {

				$idProduit = (int) ($produit['id_produit'] ?? 0);
				$quantite = (int) ($produit['quantite'] ?? 0);

				if ($idProduit <= 0 || $quantite <= 0) {
					throw new InvalidArgumentException(
						'Un produit ou une quantité est invalide.'
					);
				}

				$this->ligneService->ajouter(
					$idCommande,
					$idProduit,
					$quantite
				);
			}

			Flight::redirect('/commande/' . $idCommande . '/lignes');
		});
	}

    public function showDetails(int $id): void
    {
        $commande = $this->commandeService->findDetailsById($id);

        if ($commande === null) {
            Flight::halt(404, 'Commande introuvable.');
            return;
        }

        $historique = $this->commandeService
            ->findHistoriqueByCommande($id);

        $this->renderView('commande/commande-details', [
            'commande' => $commande,
            'lignes' => $this->ligneService->findByCommande($id),
            'total' => $this->ligneService->calculerTotal($id),
            'historique' => $historique
        ]);
    }

    private function renderView(string $template, array $data = []): void
    {
        $data['csp_nonce'] ??= Flight::app()->get('csp_nonce');

        Flight::render($template, $data);
    }

    private function runAction(callable $action): void
    {
        try {
            $action();
        } catch (InvalidArgumentException | RuntimeException $e) {
            Flight::halt(400, $e->getMessage());
        }
    }

    private function ensureSessionStarted(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}