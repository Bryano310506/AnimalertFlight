<?php

namespace app\controllers;

use app\services\AnimalService;

class AnimalControler
{
	protected AnimalService $animalService;

	public function __construct(AnimalService $animalService)
	{
		$this->animalService = $animalService;
	}

	public function findAll(): array
	{
		return $this->animalService->findAll();
	}

	public function findById(int $id)
	{
		return $this->animalService->findById($id);
	}

	public function save(array $data)
	{
		return $this->animalService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->animalService->update($id, $data);
	}
}
