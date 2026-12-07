<?php

namespace app\controllers;

use app\services\ClientService;

class ClientControler
{
	protected ClientService $clientService;

	public function __construct(ClientService $clientService)
	{
		$this->clientService = $clientService;
	}

	public function findAll(): array
	{
		return $this->clientService->findAll();
	}

	public function findById(int $id)
	{
		return $this->clientService->findById($id);
	}

	public function save(array $data)
	{
		return $this->clientService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->clientService->update($id, $data);
	}
}
