<?php

namespace app\services;

use app\models\Gestionnaire;

class GestionnaireService
{
	protected Gestionnaire $gestionnaireModel;

	public function __construct(Gestionnaire $gestionnaireModel)
	{
		$this->gestionnaireModel = $gestionnaireModel;
	}

	public function findAll(): array
	{
		return $this->gestionnaireModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->gestionnaireModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->gestionnaireModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->gestionnaireModel->update($id, $data);
	}
}
