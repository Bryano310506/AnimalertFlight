<?php

namespace app\services;

use app\models\StatutCommande;

class StatutCommandeService
{
	protected StatutCommande $statutCommandeModel;

	public function __construct(StatutCommande $statutCommandeModel)
	{
		$this->statutCommandeModel = $statutCommandeModel;
	}

	public function findAll(): array
	{
		return $this->statutCommandeModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->statutCommandeModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->statutCommandeModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->statutCommandeModel->update($id, $data);
	}
}
