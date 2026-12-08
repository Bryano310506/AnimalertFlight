<?php

namespace app\services;

use app\models\Proprietaire;

class ProprietaireService
{
	protected Proprietaire $proprietaireModel;

	public function __construct(Proprietaire $proprietaireModel)
	{
		$this->proprietaireModel = $proprietaireModel;
	}

	public function findAll(): array
	{
		return $this->proprietaireModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->proprietaireModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->proprietaireModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->proprietaireModel->update($id, $data);
	}

	// 	public function getDetails(int $id): ?array
	// {
	// 	return $this->proprietaireModel->findDetailsById($id);
	// }

	public function getDetails(int $id): ?array
	{
		$proprietaire = $this->proprietaireModel->findDetailsById($id);
		if ($proprietaire === null) {
			return null;
		}

		$statutClient = $proprietaire['statut_client'] ?? 'Non défini';
		$nom = $proprietaire['nom'];
		$proprietaire['nom'] = $this->escape($nom);
		$proprietaire['email'] = $this->escape($proprietaire['email']);
		$proprietaire['telephone'] = $this->escape($proprietaire['telephone'] ?? 'Non renseigné');
		$proprietaire['adresse'] = $this->escape($proprietaire['adresse'] ?? 'Non renseignée');
		$proprietaire['date_creation'] = $this->escape($proprietaire['date_creation']);
		$proprietaire['statut_client'] = $this->escape($statutClient);
		$proprietaire['animaux_resume'] = $this->escape($nom) . ' a '
			. count($proprietaire['animaux']) . ' animal(aux)';
		$proprietaire['lignes_animaux'] = $this->buildAnimalRows($proprietaire['animaux']);
		$proprietaire['action_suppression'] = $statutClient === 'NON_ACTIF'
			? '<span class="badge bg-secondary">Client désactivé</span>'
			: '<form method="post" action="/client/' . (int) $proprietaire['id'] . '/supprimer">'
				. '<button type="submit" class="btn btn-danger">Supprimer le client</button>'
				. '</form>';

		return $proprietaire;
	}

	public function desactiverClient(int $id): bool
	{
		return $this->proprietaireModel->desactiverClient($id);
	}

	private function buildAnimalRows(array $animaux): string
	{
		if ($animaux === []) {
			return '<tr><td colspan="8" class="text-center">Ce propriétaire ne possède aucun animal actuellement.</td></tr>';
		}

		$rows = '';
		foreach ($animaux as $animal) {
			$rows .= '<tr>'
				. '<td>' . $this->escape($animal['id']) . '</td>'
				. '<td class="fw-bold">' . $this->escape($animal['nom']) . '</td>'
				. '<td>' . $this->escape($animal['espece'] ?? '-') . '</td>'
				. '<td>' . $this->escape($animal['race'] ?? '-') . '</td>'
				. '<td>' . $this->escape($animal['sexe'] ?? '-') . '</td>'
				. '<td>' . $this->escape($animal['couleur'] ?? '-') . '</td>'
				. '<td>' . $this->escape($animal['date_naissance'] ?? '-') . '</td>'
				. '<td>' . $this->escape($animal['poids_actuel'] ?? '-') . '</td>'
				. '</tr>';
		}

		return $rows;
	}

	private function escape(mixed $value): string
	{
		return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	}
}
