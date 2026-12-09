<?php

namespace app\services;

use app\models\TypeProduit;
use flight\Engine;

class TypeProduitService
{
	protected TypeProduit $typeProduitModel;

	public function __construct(Engine $app)
	{
		$this->typeProduitModel = new TypeProduit($app->db());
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
