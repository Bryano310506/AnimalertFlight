<?php

namespace app\controllers;

use app\services\TypeProduitService;

class TypeProduitControler
{
	protected TypeProduitService $typeProduitService;

	public function __construct(TypeProduitService $typeProduitService)
	{
		$this->typeProduitService = $typeProduitService;
	}

	public function findAll(): array
	{
		return $this->typeProduitService->findAll();
	}

	public function findById(int $id)
	{
		return $this->typeProduitService->findById($id);
	}

	public function save(array $data)
	{
		return $this->typeProduitService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->typeProduitService->update($id, $data);
	}
}
