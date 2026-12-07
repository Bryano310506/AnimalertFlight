<?php

namespace app\controllers;

use app\services\CommandeService;

class CommandeControler
{
	protected CommandeService $commandeService;

	public function __construct(CommandeService $commandeService)
	{
		$this->commandeService = $commandeService;
	}

	public function findAll(): array
	{
		return $this->commandeService->findAll();
	}

	public function findById(int $id)
	{
		return $this->commandeService->findById($id);
	}

	public function save(array $data)
	{
		return $this->commandeService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->commandeService->update($id, $data);
	}
}
