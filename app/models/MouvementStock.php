<?php

namespace app\models;

use InvalidArgumentException;
use PDO;

class MouvementStock
{
	protected const TABLE_NAME = 'mouvement_stock';
	protected const COLUMNS = ['id_produit', 'id_type_mvt', 'quantite', 'date_mouvement', 'description'];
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

	public function findEntreesByProduit(int $idProduit): array
	{
		return $this->findByProduitAndTypeLibelle($idProduit, 'ENTREE');
	}

	public function findSortiesByProduit(int $idProduit): array
	{
		return $this->findByProduitAndTypeLibelle($idProduit, 'SORTIE');
	}

	private function findByProduitAndTypeLibelle(int $idProduit, string $typeLibelle): array
	{
		$sql = 'SELECT ms.*, tm.libelle AS type_libelle
				FROM ' . self::TABLE_NAME . ' ms
				INNER JOIN type_mvt tm ON tm.id = ms.id_type_mvt
				WHERE ms.id_produit = ? AND UPPER(tm.libelle) = UPPER(?)
				ORDER BY ms.date_mouvement DESC, ms.id DESC';

		$statement = $this->db->prepare($sql);
		$statement->execute([$idProduit, $typeLibelle]);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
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

	public function delete(int $id): int
	{
		$statement = $this->db->prepare('DELETE FROM ' . self::TABLE_NAME . ' WHERE id = ?');
		$statement->execute([$id]);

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
}
