<?php

namespace app\services;

use app\models\Produit;
use flight\Engine;
use InvalidArgumentException;

class ProduitService
{
    protected Produit $produitModel;

    public function __construct(Engine $app)
    {
        $this->produitModel = new Produit($app->db());
    }

    public function findAll(): array
    {
        return $this->produitModel->findAll();
    }

    public function findAllWithPagination(
		int $page,
		int $limit,
		?string $search = null,
		?int $categoryId = null
	): array
	{
		return $this->produitModel->findAllWithPagination(
			max(1, $page),
			max(1, $limit),
			$this->normalizeSearch($search),
			$this->normalizeCategory($categoryId)
		);
	}

    public function findAllWithPaginationSorted(
		int $page,
		int $limit,
		string $column,
		string $direction,
		?string $search = null,
		?int $categoryId = null
	): array {
		$columns = [
			'id' => 'p.id',
			'nom' => 'p.nom',
			'categorie' => 'tp.libelle',
			'prix_unitaire' => 'p.prix_unitaire',
		];

		if (!isset($columns[$column])) {
			throw new InvalidArgumentException('Colonne de tri invalide.');
		}

		$direction = strtolower($direction);
		if (!in_array($direction, ['asc', 'desc'], true)) {
			throw new InvalidArgumentException('Sens de tri invalide.');
		}

		return $this->produitModel->findAllWithPaginationSorted(
			max(1, $page),
			max(1, $limit),
			$columns[$column],
			strtoupper($direction),
			$this->normalizeSearch($search),
			$this->normalizeCategory($categoryId)
		);
	}

    public function countAll(?string $search = null, ?int $categoryId = null): int
	{
		return $this->produitModel->countAll(
			$this->normalizeSearch($search),
			$this->normalizeCategory($categoryId)
		);
	}

	private function normalizeSearch(?string $search): ?string
	{
		$search = trim($search ?? '');

		return $search === '' ? null : $search;
	}

	private function normalizeCategory(?int $categoryId): ?int
	{
		if ($categoryId !== null && $categoryId <= 0) {
			throw new InvalidArgumentException('Catégorie invalide.');
		}

		return $categoryId;
	}

    public function findById(int $id)
    {
        return $this->produitModel->findById($id);
    }

    public function save(array $data)
    {
        $data = $this->validateData($data);

        return $this->produitModel->save($data);
    }

    public function update(int $id, array $data): int
    {
        if ($this->produitModel->findById($id) === false) {
            throw new InvalidArgumentException('Produit introuvable.');
        }

        $data = $this->validateData($data);

        return $this->produitModel->update($id, $data);
    }

    public function findAllTypes(): array
    {
        return $this->produitModel->findAllTypes();
    }

    public function getFormData(?int $id = null): array
    {
        $produit = null;

        if ($id !== null) {
            $produit = $this->produitModel->findById($id);

            if ($produit === false) {
                throw new InvalidArgumentException('Produit introuvable.');
            }
        }

        return [
            'produit' => $produit,
            'types'   => $this->produitModel->findAllTypes(),
        ];
    }

    private function validateData(array $data): array
    {
        $nom         = trim($data['nom'] ?? '');
        $code        = trim($data['code'] ?? '');
        $description = trim($data['description'] ?? '');

        $idType = filter_var(
            $data['id_type_produit'] ?? null,
            FILTER_VALIDATE_INT
        );

        $prix = $data['prix_unitaire'] ?? null;

        if ($nom === '') {
            throw new InvalidArgumentException('Le nom du produit est obligatoire.');
        }

        if ($idType === false || $idType === null || $idType <= 0) {
            throw new InvalidArgumentException('Veuillez sélectionner un type de produit valide.');
        }

        if ($prix === null || $prix === '' || !is_numeric($prix) || !is_finite((float) $prix) || (float) $prix < 0) {
            throw new InvalidArgumentException('Le prix doit être un nombre positif ou nul.');
        }

        $types    = $this->produitModel->findAllTypes();
        $idsTypes = array_column($types, 'id');

        if (!in_array($idType, $idsTypes, false)) {
            throw new InvalidArgumentException('Le type de produit sélectionné n’existe pas.');
        }

        return [
            'code'            => $code === '' ? null : $code,
            'nom'             => $nom,
            'id_type_produit' => $idType,
            'description'     => $description === '' ? null : $description,
            'prix_unitaire'   => (float) $prix,
        ];
    }
}