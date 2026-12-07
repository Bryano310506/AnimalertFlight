<?php

namespace app\services;

use app\models\CommandeLigne;

class CommandeLigneService
{
	protected CommandeLigne $commandeLigneModel;

	public function __construct(CommandeLigne $commandeLigneModel)
	{
		$this->commandeLigneModel = $commandeLigneModel;
	}

	public function findAll(): array
	{
		return $this->commandeLigneModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->commandeLigneModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->commandeLigneModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->commandeLigneModel->update($id, $data);
	}
}
