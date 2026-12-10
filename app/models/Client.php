<?php

namespace app\models;

use InvalidArgumentException;
use PDO;

class Client
{
	protected const TABLE_NAME = 'client';
	protected const COLUMNS = ['nom', 'email', 'telephone', 'adresse', 'created_at'];
	protected PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	public function findAll(int $statut = 1): array
	{
		$statement = $this->db->prepare('SELECT * FROM ' . self::TABLE_NAME . " WHERE id_statut = ?");
		$statement->bindValue(1, $statut, PDO::PARAM_STR);
		$statement->execute();

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findAllWithPagination(int $page, int $limit, int $statut = 1): array
	{
		$offset = ($page - 1) * $limit;
		$statement = $this->db->prepare('SELECT * FROM ' . self::TABLE_NAME . " WHERE id_statut = ? LIMIT ? OFFSET ?");
		$statement->bindValue(1, $statut, PDO::PARAM_STR);
		$statement->bindValue(2, $limit, PDO::PARAM_INT);
		$statement->bindValue(3, $offset, PDO::PARAM_INT);
		$statement->execute();

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findAllWithPaginationSorted(
		int $page,
		int $limit,
		int $statut,
		string $column,
		string $direction
	): array {
		$offset = ($page - 1) * $limit;
		$sql = 'SELECT c.* FROM ' . self::TABLE_NAME . ' c
			WHERE c.id_statut = ?
			ORDER BY ' . $column . ' ' . $direction . ', c.id ASC
			LIMIT ? OFFSET ?';
		$statement = $this->db->prepare($sql);
		$statement->bindValue(1, $statut, PDO::PARAM_INT);
		$statement->bindValue(2, $limit, PDO::PARAM_INT);
		$statement->bindValue(3, $offset, PDO::PARAM_INT);
		$statement->execute();

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function countAll(): int
	{
		$statement = $this->db->query('SELECT COUNT(*) FROM ' . self::TABLE_NAME);
		return (int) $statement->fetchColumn();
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

		foreach ($data as $column => $value) {
			if(is_null($value) || $value === '') {
				throw new InvalidArgumentException('The value for column ' . $column . ' cannot be empty.');
			}
		}

		return $data;
	}
}
