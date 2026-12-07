<?php

namespace app\controllers;

use app\services\RolesService;

class RolesControler
{
	protected RolesService $rolesService;

	public function __construct(RolesService $rolesService)
	{
		$this->rolesService = $rolesService;
	}

	public function findAll(): array
	{
		return $this->rolesService->findAll();
	}

	public function findById(int $id)
	{
		return $this->rolesService->findById($id);
	}

	public function save(array $data)
	{
		return $this->rolesService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->rolesService->update($id, $data);
	}
}
