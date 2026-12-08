<?php

namespace app\models;

use InvalidArgumentException;
use PDO;

class Proprietaire
{
	protected const TABLE_NAME = 'proprietaire';
	protected const COLUMNS = ['id_client'];
	protected PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	public function findAll(): array
	{
		$statement = $this->db->prepare('SELECT * FROM ' . self::TABLE_NAME);
		$statement->execute();

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findById(int $id)
	{
		$statement = $this->db->prepare('SELECT * FROM ' . self::TABLE_NAME . ' WHERE id = ?');
		$statement->execute([$id]);

		return $statement->fetch(PDO::FETCH_ASSOC);
	}

	public function save(array $data)
	{
		$data = $this->validateData($data);
		$columns = array_keys($data);
		$placeholders = implode(', ', array_fill(0, count($columns), '?'));
		$sql = 'INSERT INTO ' . self::TABLE_NAME . ' (' . implode(', ', $columns) . ') VALUES (' . $placeholders . ')';
		$statement = $this->db->prepare($sql);
		$statement->execute(array_values($data));

		return $this->db->lastInsertId();
	}

	public function update(int $id, array $data): int
	{
		$data = $this->validateData($data);
		$assignments = [];
		foreach (array_keys($data) as $column) {
			$assignments[] = $column . ' = ?';
		}

		$values = array_values($data);
		$values[] = $id;
		$sql = 'UPDATE ' . self::TABLE_NAME . ' SET ' . implode(', ', $assignments) . ' WHERE id = ?';
		$statement = $this->db->prepare($sql);
		$statement->execute($values);

		return $statement->rowCount();
	}

	private function validateData(array $data): array
	{
		$invalidColumns = array_diff(array_keys($data), self::COLUMNS);
		if ($invalidColumns !== []) {
			throw new InvalidArgumentException(
				'Unknown column(s) for ' . self::TABLE_NAME . ': ' . implode(', ', $invalidColumns)
			);
		}

		if ($data === []) {
			throw new InvalidArgumentException('At least one column value is required.');
		}

		return $data;
	}

	public function findDetailsById(int $id): ?array
	{
		$sql = "SELECT c.id AS id_client, c.nom, c.email, c.telephone, c.date_creation,
				c.adresse,
				sc.libelle AS statut_client,
				p.id AS id_proprietaire,
				a.id AS id_animal, a.nom AS nom_animal, a.couleur, a.date_naissance, a.poids_actuel, a.description,
				s.libelle AS sexe,
				r.nom AS race,
				e.libelle AS espece 
				FROM proprietaire p
				INNER JOIN client c ON c.id = p.id_client
				LEFT JOIN proprietaire_animal pa ON pa.id_proprietaire = p.id AND pa.est_actuel = 1
				LEFT JOIN animal a ON a.id = pa.id_animal
				LEFT JOIN race r ON r.id = a.id_race
				LEFT JOIN espece e ON e.id = r.id_espece
				LEFT JOIN sexe s ON s.id = a.id_sexe
				LEFT JOIN statut_client sc ON sc.id = c.id_statut
				WHERE p.id = ?
				";

		$statement = $this->db->prepare($sql);
		$statement->execute([$id]);

		$results = $statement->fetchAll(PDO::FETCH_ASSOC);

		if (empty($results)) {
			return null;
		}

		$proprietaire = [
			'id' => $results[0]['id_proprietaire'],
			'id_client' => $results[0]['id_client'],
			'nom' => $results[0]['nom'],
			'email' => $results[0]['email'],
			'telephone' => $results[0]['telephone'],
			'adresse' => $results[0]['adresse'],
			'date_creation' => $results[0]['date_creation'],
			'statut_client' => $results[0]['statut_client'],
			'animaux' => []
		];

		foreach ($results as $row) {

			if ($row['id_animal'] !== null) {
				$proprietaire['animaux'][] = [
					'id' => $row['id_animal'],
					'nom' => $row['nom_animal'],
					'couleur' => $row['couleur'],
					'date_naissance' => $row['date_naissance'],
					'poids_actuel' => $row['poids_actuel'],
					'description' => $row['description'],
					'sexe' => $row['sexe'],
					'race' => $row['race'],
					'espece' => $row['espece'],
				];	
			}
		}

		return $proprietaire;
	}

	public function desactiverClient(int $id): bool
	{
		$sql = "SELECT c.id AS id_client, c.id_statut, sc.id AS id_statut_inactif
				FROM proprietaire p
				INNER JOIN client c ON c.id = p.id_client
				LEFT JOIN statut_client sc ON sc.libelle = 'NON_ACTIF'
				WHERE p.id = ?";
		$statement = $this->db->prepare($sql);
		$statement->execute([$id]);
		$client = $statement->fetch(PDO::FETCH_ASSOC);

		if ($client === false || $client['id_statut_inactif'] === null) {
			return false;
		}

		$statement = $this->db->prepare('UPDATE client SET id_statut = ? WHERE id = ?');
		$statement->execute([$client['id_statut_inactif'], $client['id_client']]);

		return $statement->rowCount() > 0 || (int) $client['id_statut'] === (int) $client['id_statut_inactif'];
	}
}
