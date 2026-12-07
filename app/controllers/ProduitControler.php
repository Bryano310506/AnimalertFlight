<?php

namespace app\controllers;

use app\services\ProduitService;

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
}
