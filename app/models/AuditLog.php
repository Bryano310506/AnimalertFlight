<?php

namespace app\models;

use InvalidArgumentException;
use PDO;

class AuditLog
{
	protected const TABLE_NAME = 'audit_log';
	protected const COLUMNS = ['table_name', 'action_id', 'old_values', 'new_values', 'description', 'changed_by', 'changed_at'];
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

	public function findAllWithPagination(int $page, int $limit, array $filters = []): array
	{
		$offset = (max(1, $page) - 1) * $limit;
		[$where, $params] = $this->buildFilters($filters);

		$sql = 'SELECT a.*,
					ac.code AS action_code,
					ac.libelle AS action_libelle,
					u.username AS username
				FROM ' . self::TABLE_NAME . ' a
				INNER JOIN action ac ON ac.id = a.action_id
				LEFT JOIN utilisateur u ON u.id = a.changed_by'
				. $where . '
				ORDER BY a.changed_at DESC, a.id DESC
				LIMIT ? OFFSET ?';

		$statement = $this->db->prepare($sql);
		$index = 1;
		foreach ($params as $value) {
			$statement->bindValue($index++, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
		}
		$statement->bindValue($index++, $limit, PDO::PARAM_INT);
		$statement->bindValue($index, $offset, PDO::PARAM_INT);
		$statement->execute();

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function countAll(array $filters = []): int
	{
		[$where, $params] = $this->buildFilters($filters);

		$statement = $this->db->prepare('SELECT COUNT(*) FROM ' . self::TABLE_NAME . ' a' . $where);
		$index = 1;
		foreach ($params as $value) {
			$statement->bindValue($index++, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
		}
		$statement->execute();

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

	private function buildFilters(array $filters): array
	{
		$conditions = [];
		$params = [];

		if (isset($filters['action_id'])) {
			$conditions[] = 'a.action_id = ?';
			$params[] = (int) $filters['action_id'];
		}

		if (($filters['user'] ?? null) === 'none') {
			$conditions[] = 'a.changed_by IS NULL';
		} elseif (isset($filters['user'])) {
			$conditions[] = 'a.changed_by = ?';
			$params[] = (int) $filters['user'];
		}

		if (!empty($filters['date_debut'])) {
			$conditions[] = 'a.changed_at >= ?';
			$params[] = $filters['date_debut'] . ' 00:00:00';
		}

		if (!empty($filters['date_fin'])) {
			$conditions[] = 'a.changed_at <= ?';
			$params[] = $filters['date_fin'] . ' 23:59:59';
		}

		$where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

		return [$where, $params];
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