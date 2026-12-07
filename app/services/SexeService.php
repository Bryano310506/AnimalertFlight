<?php

namespace app\services;

use app\models\Sexe;

class SexeService
{
	protected Sexe $sexeModel;

	public function __construct(Sexe $sexeModel)
	{
		$this->sexeModel = $sexeModel;
	}

	public function findAll(): array
	{
		return $this->sexeModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->sexeModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->sexeModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->sexeModel->update($id, $data);
	}
}
