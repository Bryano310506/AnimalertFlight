<?php

namespace app\controllers;

use app\services\StatutCommandeService;

class StatutCommandeControler
{
	protected StatutCommandeService $statutCommandeService;

	public function __construct(StatutCommandeService $statutCommandeService)
	{
		$this->statutCommandeService = $statutCommandeService;
	}

	public function findAll(): array
	{
		return $this->statutCommandeService->findAll();
	}

	public function findById(int $id)
	{
		return $this->statutCommandeService->findById($id);
	}

	public function save(array $data)
	{
		return $this->statutCommandeService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->statutCommandeService->update($id, $data);
	}
}
