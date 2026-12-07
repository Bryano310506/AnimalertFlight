<?php

namespace app\services;

use app\models\Produit;

class ProduitService
{
	protected Produit $produitModel;

	public function __construct(Produit $produitModel)
	{
		$this->produitModel = $produitModel;
	}

	public function findAll(): array
	{
		return $this->produitModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->produitModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->produitModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->produitModel->update($id, $data);
	}
}
