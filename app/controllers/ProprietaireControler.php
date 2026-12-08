<?php

namespace app\controllers;

use app\services\ProprietaireService;
use app\models\Proprietaire;
use flight\Engine;
use Flight;

class ProprietaireControler
{
	protected ProprietaireService $proprietaireService;

	public function __construct(Engine $app)
	{
		$this->proprietaireService = new ProprietaireService(new Proprietaire($app->db()));
	}

	public function findAll(): array
	{
		return $this->proprietaireService->findAll();
	}

	public function findById(int $id)
	{
		return $this->proprietaireService->findById($id);
	}

	public function save(array $data)
	{
		return $this->proprietaireService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->proprietaireService->update($id, $data);
	}

	public function details(string $id): void
	{
		$id = filter_var($id, FILTER_VALIDATE_INT);

		if($id === false || $id === null || $id <= 0){
			Flight::halt(404 , 'Identifiant inexistant');
			return;
		}

		$proprietaire = $this->proprietaireService->getDetails($id);

		if($proprietaire === null){
			Flight::halt(404,'Proprietaire introuvable');
			return;
		}

		Flight::render('client/details', [
			'proprietaire' => $proprietaire
		]);

	}

	public function desactiverClient(string $id): void
	{
		$id = filter_var($id, FILTER_VALIDATE_INT);

		if ($id === false || $id === null || $id <= 0) {
			Flight::halt(400, 'Identifiant invalide');
			return;
		}

		$desactive = $this->proprietaireService->desactiverClient($id);

		if (!$desactive) {
			Flight::halt(404, 'Client introuvable ou statut NON_ACTIF manquant');
			return;
		}

		Flight::redirect('/client/' . $id);
	}
}
