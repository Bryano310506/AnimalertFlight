<?php

namespace app\controllers;

use app\services\ProduitService;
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
        $data = Flight::request()->data->getData();

        try {
            $this->produitService->save($data);

            Flight::redirect('/produits');
        } catch (InvalidArgumentException $e) {
            Flight::halt(400, $e->getMessage());
        }
    }

    public function mettreAJour(string $id): void
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id <= 0) {
            Flight::halt(400, 'Identifiant invalide');
            return;
        }

        $data = Flight::request()->data->getData();

        try {
            $this->produitService->update($id, $data);

            Flight::redirect('/produits');
        } catch (InvalidArgumentException $e) {
            Flight::halt(400, $e->getMessage());
        }
    }
}
