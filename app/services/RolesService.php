<?php

namespace app\services;

use app\models\Roles;

class RolesService
{
	protected Roles $rolesModel;

	public function __construct(Roles $rolesModel)
	{
		$this->rolesModel = $rolesModel;
	}

	public function findAll(): array
	{
		return $this->rolesModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->rolesModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->rolesModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->rolesModel->update($id, $data);
	}
}
