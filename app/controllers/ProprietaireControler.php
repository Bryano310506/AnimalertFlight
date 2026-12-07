<?php

namespace app\controllers;

use app\services\ProprietaireService;

class ProprietaireControler
{
	protected ProprietaireService $proprietaireService;

	public function __construct(ProprietaireService $proprietaireService)
	{
		$this->proprietaireService = $proprietaireService;
	}

	public function findAll(): array
	{
		return $this->proprietaireService->findAll();
	}

	public function findById(int $id)
	{
		return $this->proprietaireService->findById($id);
	}

	public function save(array $data)
	{
		return $this->proprietaireService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->proprietaireService->update($id, $data);
	}
}
