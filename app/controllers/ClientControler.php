<?php

namespace app\controllers;

use app\services\ClientService;
use Flight;
use flight\Engine;

class ClientControler
{
	protected ClientService $clientService;

	public function __construct(ClientService $clientService)
	{
		$this->clientService = $clientService;
	}

	public function show()
	{
		$data = [
			'clients' => $this->clientService->findAll()
		];

		Flight::render('client/client-liste', $data);
	}

	public function showWithPagination(int $page, int $limit): array
	{
		return $this->clientService->findAllWithPagination($page, $limit);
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
