<?php

namespace app\services;

use app\models\Proprietaire;

class ProprietaireService
{
	protected Proprietaire $proprietaireModel;

	public function __construct(Proprietaire $proprietaireModel)
	{
		$this->proprietaireModel = $proprietaireModel;
	}

	public function findAll(): array
	{
		return $this->proprietaireModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->proprietaireModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->proprietaireModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->proprietaireModel->update($id, $data);
	}

	public function getDetails(int $id): ?array
	{
		return $this->proprietaireModel->findDetailsById($id);
	}
}
