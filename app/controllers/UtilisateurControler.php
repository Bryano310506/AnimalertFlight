<?php

namespace app\controllers;

use app\services\UtilisateurService;

class UtilisateurControler
{
	protected UtilisateurService $utilisateurService;

	public function __construct(UtilisateurService $utilisateurService)
	{
		$this->utilisateurService = $utilisateurService;
	}

	public function findAll(): array
	{
		return $this->utilisateurService->findAll();
	}

	public function findById(int $id)
	{
		return $this->utilisateurService->findById($id);
	}

	public function save(array $data)
	{
		return $this->utilisateurService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->utilisateurService->update($id, $data);
	}
}
