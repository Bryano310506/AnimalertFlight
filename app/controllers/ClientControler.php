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
			'clients' => $this->clientService->findAll(),
			'csp_nonce' => Flight::app()->get('csp_nonce'),
		];

		Flight::render('client/client-liste', $data);
	}

	public function showWithPagination(int $page, int $limit)
	{
		$limit = max(1, $limit);
		$totalClients = $this->clientService->countAll();
		$totalPages = max(1, (int) ceil($totalClients / $limit));
		$page = min(max(1, $page), $totalPages);

		$data = [
			'clients' => $this->clientService->findAllWithPagination($page, $limit),
			'pageCourante' => $page,
			'totalPages' => $totalPages,
			'csp_nonce' => Flight::app()->get('csp_nonce'),
		];

		Flight::render('client/client-liste', $data);
	}

	public function showForm(?int $id = null)
	{
		$clientData = null;
		if ($id !== null) {
			$clientData = $this->clientService->findById($id);
		}

		$data = [
			'client' => $clientData,
			'isEdit' => $id !== null,
			'csp_nonce' => Flight::app()->get('csp_nonce'),
		];

		Flight::render('client/client-saisie', $data);
	}

	public function findById(int $id)
	{
		return $this->clientService->findById($id);
	}

	public function save(array $data)
	{
		$this->clientService->save($data);

		Flight::redirect('/client');
	}

	public function update(int $id, array $data)
	{
		$this->clientService->update($id, $data);

		Flight::redirect('/client');
	}
}
