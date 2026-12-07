<?php

namespace app\controllers;

use app\services\VeterinaireService;

class VeterinaireControler
{
	protected VeterinaireService $veterinaireService;

	public function __construct(VeterinaireService $veterinaireService)
	{
		$this->veterinaireService = $veterinaireService;
	}

	public function findAll(): array
	{
		return $this->veterinaireService->findAll();
	}

	public function findById(int $id)
	{
		return $this->veterinaireService->findById($id);
	}

	public function save(array $data)
	{
		return $this->veterinaireService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->veterinaireService->update($id, $data);
	}
}
