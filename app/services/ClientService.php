<?php

namespace app\services;

use app\models\Client;
use flight\Engine;
use InvalidArgumentException;

class ClientService
{
	protected Client $clientModel;

	public function __construct(Engine $app)
	{
		$this->clientModel = new Client($app->db());
	}

	public function findAll(): array
	{
		return $this->clientModel->findAll();
	}

	public function findAllWithPagination(int $page, int $limit): array
	{
		return $this->clientModel->findAllWithPagination($page, $limit);
	}

	public function findAllWithPaginationSorted(
		int $page,
		int $limit,
		string $column,
		string $order
	): array {
		$columns = [
			'id' => 'c.id',
			'nom' => 'c.nom',
			'email' => 'c.email',
			'telephone' => 'c.telephone',
			'adresse' => 'c.adresse',
		];

		if (!isset($columns[$column])) {
			throw new InvalidArgumentException('Colonne de tri invalide.');
		}

		$order = strtolower($order);
		if (!in_array($order, ['asc', 'desc'], true)) {
			throw new InvalidArgumentException('Sens de tri invalide.');
		}

		return $this->clientModel->findAllWithPaginationSorted(
			max(1, $page),
			max(1, $limit),
			1,
			$columns[$column],
			strtoupper($order)
		);
	}

	public function countAll(): int
	{
		return $this->clientModel->countAll();
	}

	public function findById(int $id)
	{
		return $this->clientModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->clientModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->clientModel->update($id, $data);
	}
}
