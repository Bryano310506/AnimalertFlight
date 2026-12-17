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

	public function findEntreesByProduit(int $idProduit): array
	{
		return $this->mouvementStockModel->findEntreesByProduit($idProduit);
	}

	public function findSortiesByProduit(int $idProduit): array
	{
		return $this->mouvementStockModel->findSortiesByProduit($idProduit);
	}

	public function getQuantiteStockRestant(int $idProduit): int
	{
		$entrees = $this->mouvementStockModel->findEntreesByProduit($idProduit);
		$sorties = $this->mouvementStockModel->findSortiesByProduit($idProduit);

		return $this->sommerQuantites($entrees) - $this->sommerQuantites($sorties);
	}

	private function sommerQuantites(array $mouvements): int
	{
		return (int) array_sum(array_column($mouvements, 'quantite'));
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
