<?php

namespace app\controllers;

use app\services\ClientService;
use Flight;
use flight\Engine;
use InvalidArgumentException;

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

	public function showWithPagination(
		int $page,
		int $limit,
		?string $sortColumn = null,
		string $sortOrder = 'asc',
		?string $search = null
	)
	{
		$limit = max(1, $limit);
		$search = trim($search ?? '');
		$search = $search === '' ? null : $search;
		$totalClients = $this->clientService->countForListing($search);
		$totalPages = max(1, (int) ceil($totalClients / $limit));
		$page = min(max(1, $page), $totalPages);

		try {
			$clients = $sortColumn === null
				? $this->clientService->findAllWithPagination($page, $limit, $search)
				: $this->clientService->findAllWithPaginationSorted(
					$page,
					$limit,
					$sortColumn,
					$sortOrder,
					$search
				);
		} catch (InvalidArgumentException $e) {
			Flight::halt(400, $e->getMessage());
			return;
		}

		$data = [
			'clients' => $clients,
			'pageCourante' => $page,
			'totalPages' => $totalPages,
			'sortColumn' => $sortColumn,
			'sortOrder' => $sortOrder,
			'search' => $search,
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
