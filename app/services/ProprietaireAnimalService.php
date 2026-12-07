<?php

namespace app\services;

use app\models\ProprietaireAnimal;

class ProprietaireAnimalService
{
	protected ProprietaireAnimal $proprietaireAnimalModel;

	public function __construct(ProprietaireAnimal $proprietaireAnimalModel)
	{
		$this->proprietaireAnimalModel = $proprietaireAnimalModel;
	}

	public function findAll(): array
	{
		return $this->proprietaireAnimalModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->proprietaireAnimalModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->proprietaireAnimalModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->proprietaireAnimalModel->update($id, $data);
	}
}
