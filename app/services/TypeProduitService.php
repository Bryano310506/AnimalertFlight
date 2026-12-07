<?php

namespace app\services;

use app\models\TypeProduit;

class TypeProduitService
{
	protected TypeProduit $typeProduitModel;

	public function __construct(TypeProduit $typeProduitModel)
	{
		$this->typeProduitModel = $typeProduitModel;
	}

	public function findAll(): array
	{
		return $this->typeProduitModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->typeProduitModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->typeProduitModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->typeProduitModel->update($id, $data);
	}
}
