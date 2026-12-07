<?php

namespace app\controllers;

use app\services\GestionnaireService;

class GestionnaireControler
{
	protected GestionnaireService $gestionnaireService;

	public function __construct(GestionnaireService $gestionnaireService)
	{
		$this->gestionnaireService = $gestionnaireService;
	}

	public function findAll(): array
	{
		return $this->gestionnaireService->findAll();
	}

	public function findById(int $id)
	{
		return $this->gestionnaireService->findById($id);
	}

	public function save(array $data)
	{
		return $this->gestionnaireService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->gestionnaireService->update($id, $data);
	}
}
