<?php

namespace app\services;

use app\models\Animal;

class AnimalService
{
	protected Animal $animalModel;

	public function __construct(Animal $animalModel)
	{
		$this->animalModel = $animalModel;
	}

	public function findAll(): array
	{
		return $this->animalModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->animalModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->animalModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->animalModel->update($id, $data);
	}
}
