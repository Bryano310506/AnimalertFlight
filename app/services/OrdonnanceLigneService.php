<?php

namespace app\services;

use app\models\OrdonnanceLigne;

class OrdonnanceLigneService
{
	protected OrdonnanceLigne $ordonnanceLigneModel;

	public function __construct(OrdonnanceLigne $ordonnanceLigneModel)
	{
		$this->ordonnanceLigneModel = $ordonnanceLigneModel;
	}

	public function findAll(): array
	{
		return $this->ordonnanceLigneModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->ordonnanceLigneModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->ordonnanceLigneModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->ordonnanceLigneModel->update($id, $data);
	}
}
