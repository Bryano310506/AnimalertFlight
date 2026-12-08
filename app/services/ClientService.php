<?php

namespace app\services;

use app\models\Client;
use flight\Engine;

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
