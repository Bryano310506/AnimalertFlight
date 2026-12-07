<?php

namespace app\services;

use app\models\Espece;

class EspeceService
{
	protected Espece $especeModel;

	public function __construct(Espece $especeModel)
	{
		$this->especeModel = $especeModel;
	}

	public function findAll(): array
	{
		return $this->especeModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->especeModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->especeModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->especeModel->update($id, $data);
	}
}
