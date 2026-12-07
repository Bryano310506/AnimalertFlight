<?php

namespace app\services;

use app\models\Race;

class RaceService
{
	protected Race $raceModel;

	public function __construct(Race $raceModel)
	{
		$this->raceModel = $raceModel;
	}

	public function findAll(): array
	{
		return $this->raceModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->raceModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->raceModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->raceModel->update($id, $data);
	}
}
