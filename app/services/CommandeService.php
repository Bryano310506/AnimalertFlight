<?php

namespace app\services;

use app\models\Commande;

class CommandeService
{
	protected Commande $commandeModel;

	public function __construct(Commande $commandeModel)
	{
		$this->commandeModel = $commandeModel;
	}

	public function findAll(): array
	{
		return $this->commandeModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->commandeModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->commandeModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->commandeModel->update($id, $data);
	}
}
