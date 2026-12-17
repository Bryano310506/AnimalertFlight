<?php

namespace app\models;

use InvalidArgumentException;
use PDO;

class Produit
{
	protected const TABLE_NAME = 'produit';
	protected const COLUMNS = ['code', 'nom', 'id_type_produit', 'description', 'prix_unitaire', 'seuil_alerte'];
	protected PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	public function findAll(): array
	{
		$statement = $this->db->prepare(
			'SELECT * FROM ' . self::TABLE_NAME . ' WHERE deleted_at IS NULL'
		);
		$statement->execute();

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}
	public function findAllWithPagination(
		int $page,
		int $limit,
		?string $search = null,
		?int $categoryId = null
	): array
	{
		$offset = ($page - 1) * $limit;
		$sql = 'SELECT p.*, tp.libelle AS type_libelle
			FROM ' . self::TABLE_NAME . ' p
			LEFT JOIN type_produit tp ON tp.id = p.id_type_produit';
		$statement = $this->db->prepare(
			$sql . $this->filterCondition($search, $categoryId) . ' LIMIT ? OFFSET ?'
		);
		$position = $this->bindFilters($statement, 1, $search, $categoryId);
		$statement->bindValue($position++, $limit, PDO::PARAM_INT);
		$statement->bindValue($position, $offset, PDO::PARAM_INT);
		$statement->execute();

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findAllWithPaginationSorted(
		int $page,
		int $limit,
		string $column,
		string $direction,
		?string $search = null,
		?int $categoryId = null
	): array
	{
		$offset = ($page - 1) * $limit;
		$sql = 'SELECT p.*, tp.libelle AS type_libelle
			FROM ' . self::TABLE_NAME . ' p
			LEFT JOIN type_produit tp ON tp.id = p.id_type_produit';
		$sql .= $this->filterCondition($search, $categoryId);
		$sql .= ' ORDER BY ' . $column . ' ' . $direction . ', p.id ASC LIMIT ? OFFSET ?';
		$statement = $this->db->prepare($sql);
		$position = $this->bindFilters($statement, 1, $search, $categoryId);
		$statement->bindValue($position++, $limit, PDO::PARAM_INT);
		$statement->bindValue($position, $offset, PDO::PARAM_INT);
		$statement->execute();

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function countAll(?string $search = null, ?int $categoryId = null): int
	{
		$sql = 'SELECT COUNT(*) FROM ' . self::TABLE_NAME . ' p
			LEFT JOIN type_produit tp ON tp.id = p.id_type_produit';
		$statement = $this->db->prepare($sql . $this->filterCondition($search, $categoryId));
		$this->bindFilters($statement, 1, $search, $categoryId);
		$statement->execute();

		return (int) $statement->fetchColumn();
	}

	private function filterCondition(?string $search, ?int $categoryId): string
	{
		$conditions = ['p.deleted_at IS NULL'];

		if ($search !== null && $search !== '') {
			$conditions[] = '(CAST(p.id AS TEXT) LIKE ?
				OR p.nom LIKE ?
				OR tp.libelle LIKE ?
				OR CAST(p.prix_unitaire AS TEXT) LIKE ?)';
		}

		if ($categoryId !== null) {
			$conditions[] = 'p.id_type_produit = ?';
		}

		return ' WHERE ' . implode(' AND ', $conditions);
	}
	private function bindFilters(
		\PDOStatement $statement,
		int $position,
		?string $search,
		?int $categoryId
	): int
	{
		if ($search !== null && $search !== '') {
			$term = '%' . $search . '%';
			for ($index = 0; $index < 4; $index++) {
				$statement->bindValue($position++, $term, PDO::PARAM_STR);
			}
		}

		if ($categoryId !== null) {
			$statement->bindValue($position++, $categoryId, PDO::PARAM_INT);
		}

		return $position;
	}

	public function findById(int $id)
	{
		$statement = $this->db->prepare(
			'SELECT * FROM ' . self::TABLE_NAME . '
			WHERE id = ? AND deleted_at IS NULL'
		);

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
		$sql = 'UPDATE ' . self::TABLE_NAME . '
        SET ' . implode(', ', $assignments) . '
        WHERE id = ? AND deleted_at IS NULL';
		$statement = $this->db->prepare($sql);
		$statement->execute($values);

		return $statement->rowCount();
	}

	public function softDelete(int $id): int
	{
		$sql = 'UPDATE ' . self::TABLE_NAME . '
				SET deleted_at = CURRENT_TIMESTAMP
				WHERE id = ? AND deleted_at IS NULL';

		$statement = $this->db->prepare($sql);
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

	public function findAllTypes(): array
	{
		$sql = "SELECT * FROM type_produit ORDER BY libelle";

		$statement = $this->db->prepare($sql);
		$statement->execute();

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findDeleted(): array
	{
		$sql = 'SELECT *
				FROM ' . self::TABLE_NAME . '
				WHERE deleted_at IS NOT NULL
				ORDER BY deleted_at DESC';

		$statement = $this->db->prepare($sql);
		$statement->execute();

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function restore(int $id): int
	{
		$sql = 'UPDATE ' . self::TABLE_NAME . '
				SET deleted_at = NULL
				WHERE id = ?
				AND deleted_at IS NOT NULL';

		$statement = $this->db->prepare($sql);
		$statement->execute([$id]);

		return $statement->rowCount();
	}

	public function forceDelete(int $id): int
	{
		$sql = 'SELECT COUNT(*) FROM commande_ligne WHERE id_produit = ?';
		$statement = $this->db->prepare($sql);
		$statement->execute([$id]);

		if ((int) $statement->fetchColumn() > 0) {
			throw new \RuntimeException(
				'Impossible de supprimer définitivement ce produit : il est utilisé dans des commandes.'
			);
		}

		$sql = 'DELETE FROM produit
				WHERE id = ?
				AND deleted_at IS NOT NULL';

		$statement = $this->db->prepare($sql);
		$statement->execute([$id]);

		return $statement->rowCount();
	}
}
