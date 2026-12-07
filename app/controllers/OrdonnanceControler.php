<?php

namespace app\controllers;

use app\services\OrdonnanceService;

class OrdonnanceControler
{
	protected OrdonnanceService $ordonnanceService;

	public function __construct(OrdonnanceService $ordonnanceService)
	{
		$this->ordonnanceService = $ordonnanceService;
	}

	public function findAll(): array
	{
		return $this->ordonnanceService->findAll();
	}

	public function findById(int $id)
	{
		return $this->ordonnanceService->findById($id);
	}

	public function save(array $data)
	{
		return $this->ordonnanceService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->ordonnanceService->update($id, $data);
	}
}
