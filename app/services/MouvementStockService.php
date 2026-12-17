<?php

namespace app\services;

use app\models\MouvementStock;

class MouvementStockService
{
	protected MouvementStock $mouvementStockModel;

	public function __construct(MouvementStock $mouvementStockModel)
	{
		$this->mouvementStockModel = $mouvementStockModel;
	}

	public function findAll(): array
	{
		return $this->mouvementStockModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->mouvementStockModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->mouvementStockModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->mouvementStockModel->update($id, $data);
	}

	public function delete(int $id): int
	{
		return $this->mouvementStockModel->delete($id);
	}
}
