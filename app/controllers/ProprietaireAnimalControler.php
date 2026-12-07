<?php

namespace app\controllers;

use app\services\ProprietaireAnimalService;

class ProprietaireAnimalControler
{
	protected ProprietaireAnimalService $proprietaireAnimalService;

	public function __construct(ProprietaireAnimalService $proprietaireAnimalService)
	{
		$this->proprietaireAnimalService = $proprietaireAnimalService;
	}

	public function findAll(): array
	{
		return $this->proprietaireAnimalService->findAll();
	}

	public function findById(int $id)
	{
		return $this->proprietaireAnimalService->findById($id);
	}

	public function save(array $data)
	{
		return $this->proprietaireAnimalService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->proprietaireAnimalService->update($id, $data);
	}
}
