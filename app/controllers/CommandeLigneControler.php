<?php

namespace app\controllers;

use app\services\CommandeLigneService;

class CommandeLigneControler
{
	protected CommandeLigneService $commandeLigneService;

	public function __construct(CommandeLigneService $commandeLigneService)
	{
		$this->commandeLigneService = $commandeLigneService;
	}

	public function findAll(): array
	{
		return $this->commandeLigneService->findAll();
	}

	public function findById(int $id)
	{
		return $this->commandeLigneService->findById($id);
	}

	public function save(array $data)
	{
		return $this->commandeLigneService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->commandeLigneService->update($id, $data);
	}
}
