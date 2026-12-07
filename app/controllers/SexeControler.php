<?php

namespace app\controllers;

use app\services\SexeService;

class SexeControler
{
	protected SexeService $sexeService;

	public function __construct(SexeService $sexeService)
	{
		$this->sexeService = $sexeService;
	}

	public function findAll(): array
	{
		return $this->sexeService->findAll();
	}

	public function findById(int $id)
	{
		return $this->sexeService->findById($id);
	}

	public function save(array $data)
	{
		return $this->sexeService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->sexeService->update($id, $data);
	}
}
