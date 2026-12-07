<?php

namespace app\controllers;

use app\services\OrdonnanceLigneService;

class OrdonnanceLigneControler
{
	protected OrdonnanceLigneService $ordonnanceLigneService;

	public function __construct(OrdonnanceLigneService $ordonnanceLigneService)
	{
		$this->ordonnanceLigneService = $ordonnanceLigneService;
	}

	public function findAll(): array
	{
		return $this->ordonnanceLigneService->findAll();
	}

	public function findById(int $id)
	{
		return $this->ordonnanceLigneService->findById($id);
	}

	public function save(array $data)
	{
		return $this->ordonnanceLigneService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->ordonnanceLigneService->update($id, $data);
	}
}
