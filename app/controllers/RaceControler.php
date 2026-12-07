<?php

namespace app\controllers;

use app\services\RaceService;

class RaceControler
{
	protected RaceService $raceService;

	public function __construct(RaceService $raceService)
	{
		$this->raceService = $raceService;
	}

	public function findAll(): array
	{
		return $this->raceService->findAll();
	}

	public function findById(int $id)
	{
		return $this->raceService->findById($id);
	}

	public function save(array $data)
	{
		return $this->raceService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->raceService->update($id, $data);
	}
}
