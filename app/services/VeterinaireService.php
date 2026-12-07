<?php

namespace app\services;

use app\models\Veterinaire;

class VeterinaireService
{
	protected Veterinaire $veterinaireModel;

	public function __construct(Veterinaire $veterinaireModel)
	{
		$this->veterinaireModel = $veterinaireModel;
	}

	public function findAll(): array
	{
		return $this->veterinaireModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->veterinaireModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->veterinaireModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->veterinaireModel->update($id, $data);
	}
}
