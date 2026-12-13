<?php

namespace app\controllers;

use app\services\ProduitService;
use app\services\TypeProduitService;
use Flight;
use InvalidArgumentException;

class ProduitControler
{
	protected ProduitService $produitService;

	public function __construct(ProduitService $produitService)
	{
		$this->produitService = $produitService;
	}

	public function findAll(): array
	{
		return $this->produitService->findAll();
	}

    public function showWithPagination(
        int $page,
        int $limit,
        ?string $sortColumn = null,
        string $sortOrder = 'asc',
        ?string $search = null,
        ?int $categoryId = null
    )
	{
		$limit = max(1, $limit);
		$search = trim($search ?? '');
		$search = $search === '' ? null : $search;

		try {
			$totalProduits = $this->produitService->countAll($search, $categoryId);
			$totalPages = max(1, (int) ceil($totalProduits / $limit));
			$page = min(max(1, $page), $totalPages);
			$produits = $sortColumn === null
				? $this->produitService->findAllWithPagination($page, $limit, $search, $categoryId)
				: $this->produitService->findAllWithPaginationSorted(
					$page,
					$limit,
					$sortColumn,
					$sortOrder,
					$search,
					$categoryId
				);
		} catch (InvalidArgumentException $e) {
			Flight::halt(400, $e->getMessage());
			return;
		}

		$data = [
            'type_produit' => $this->produitService->findAllTypes(),
			'produits' => $produits,
			'pageCourante' => $page,
			'totalPages' => $totalPages,
			'sortColumn' => $sortColumn,
			'sortDirection' => $sortOrder,
			'search' => $search,
			'categoryId' => $categoryId,
			'csp_nonce' => Flight::app()->get('csp_nonce'),
		];

		Flight::render('produit/produit-liste', $data);
	}

	public function findById(int $id)
	{
		return $this->produitService->findById($id);
	}

	public function save(array $data)
	{
		return $this->produitService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->produitService->update($id, $data);
	}

	public function ajouter(): void
    {
        $data = $this->produitService->getFormData();

        Flight::render('produit/form', $data);
    }

    public function modifier(string $id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            Flight::halt(400, 'Identifiant invalide');
            return;
        }

        try {
            $data = $this->produitService->getFormData($id);

            Flight::render('produit/form', $data);
        } catch (InvalidArgumentException $e) {
            Flight::halt(404, $e->getMessage());
        }
    }

    public function enregistrer(): void
    {
        $data   = Flight::request()->data->getData();
        $token = $data['form_token'] ?? null;

        if (!$this->produitService->consumeFormToken(is_string($token) ? $token : null)) {
            Flight::halt(400, 'Jeton de formulaire invalide ou déjà utilisé (double envoi détecté).');
            return;
        }

        $result = $this->produitService->validateForm($data);

        if (!empty($result['errors'])) {
            $viewData = $this->produitService->getFormData(
                null,
                $data,           // <-- conserve ce que l'utilisateur a saisi
                $result['errors']
            );
            Flight::render('produit/form', $viewData);
            return;
        }

        $this->produitService->save($data);
        Flight::redirect('/produits');
    }

    public function mettreAJour(string $id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            Flight::halt(400, 'Identifiant invalide');
            return;
        }

        $data = Flight::request()->data->getData();
        $token = $data['form_token'] ?? null;

        if (!$this->produitService->consumeFormToken(is_string($token) ? $token : null)) {
            Flight::halt(400, 'Jeton de formulaire invalide ou déjà utilisé (double envoi détecté).');
            return;
        }

        try {
            $result = $this->produitService->validateForm($data);

            if (!empty($result['errors'])) {
                $viewData = $this->produitService->getFormData(
                    $id,
                    $data,           // <-- conserve les modifications saisies même si invalides
                    $result['errors']
                );
                Flight::render('produit/form', $viewData);
                return;
            }

            $this->produitService->update($id, $data);
            Flight::redirect('/produits');
        } catch (InvalidArgumentException $e) {
            Flight::halt(404, $e->getMessage());
        }
    }

    public function showDetails(int $id): void
    {
        $produit = $this->produitService->findById($id);

        if ($produit === false) {
            Flight::halt(404, 'Produit introuvable');
            return;
        }

        Flight::render('produit/produit-details', ['type_produit' => $this->produitService->findAllTypes(), 'produit' => $produit]);
    }

    public function supprimer(string $id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            Flight::halt(400, 'Identifiant invalide.');
            return;
        }

        try {
            $this->produitService->softDelete($id);
            Flight::redirect('/produits');
        } catch (InvalidArgumentException $e) {
            Flight::halt(404, $e->getMessage());
        }
    }
}
