<?php

namespace app\services;

use app\models\Utilisateur;

class UtilisateurService
{
	protected Utilisateur $utilisateurModel;

	public function __construct(Utilisateur $utilisateurModel)
	{
		$this->utilisateurModel = $utilisateurModel;
	}

	public function findAll(): array
	{
		return $this->utilisateurModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->utilisateurModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->utilisateurModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->utilisateurModel->update($id, $data);
	}
}
