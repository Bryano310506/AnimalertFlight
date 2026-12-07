<?php

namespace app\controllers;

use app\services\EspeceService;

class EspeceControler
{
	protected EspeceService $especeService;

	public function __construct(EspeceService $especeService)
	{
		$this->especeService = $especeService;
	}

	public function findAll(): array
	{
		return $this->especeService->findAll();
	}

	public function findById(int $id)
	{
		return $this->especeService->findById($id);
	}

	public function save(array $data)
	{
		return $this->especeService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->especeService->update($id, $data);
	}
}
