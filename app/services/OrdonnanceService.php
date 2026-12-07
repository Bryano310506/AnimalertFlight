<?php

namespace app\services;

use app\models\Ordonnance;

class OrdonnanceService
{
	protected Ordonnance $ordonnanceModel;

	public function __construct(Ordonnance $ordonnanceModel)
	{
		$this->ordonnanceModel = $ordonnanceModel;
	}

	public function findAll(): array
	{
		return $this->ordonnanceModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->ordonnanceModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->ordonnanceModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->ordonnanceModel->update($id, $data);
	}
}
