<?php

namespace app\models;

use InvalidArgumentException;
use PDO;
use PDOStatement;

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
        $sql = 'SELECT * FROM ' . self::TABLE_NAME . '
                WHERE id_statut = ?
                AND deleted_at IS NULL';

        $statement = $this->db->prepare($sql);
        $statement->bindValue(1, $statut, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllWithPagination(
        int $page,
        int $limit,
        int $statut = 1,
        ?string $search = null
    ): array {
        $offset = ($page - 1) * $limit;

        $sql = 'SELECT * FROM ' . self::TABLE_NAME . '
                WHERE id_statut = ?
                AND deleted_at IS NULL';

        if ($search !== null && $search !== '') {
            $sql .= ' AND (' . self::SEARCH_COLUMNS . ')';
        }

        $sql .= ' LIMIT ? OFFSET ?';

        $statement = $this->db->prepare($sql);
        $statement->bindValue(1, $statut, PDO::PARAM_INT);

        $position = 2;

        if ($search !== null && $search !== '') {
            $this->bindSearchTerm($statement, $position, $search);
            $position += 5;
        }

        $statement->bindValue($position++, $limit, PDO::PARAM_INT);
        $statement->bindValue($position, $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllWithPaginationSorted(
        int $page,
        int $limit,
        int $statut,
        string $column,
        string $direction,
        ?string $search = null
    ): array {
        $offset = ($page - 1) * $limit;

        $sql = 'SELECT c.* FROM ' . self::TABLE_NAME . ' c
                WHERE c.id_statut = ?
                AND c.deleted_at IS NULL';

        if ($search !== null && $search !== '') {
            $sql .= ' AND (' . self::SEARCH_COLUMNS . ')';
        }

        $sql .= ' ORDER BY ' . $column . ' ' . $direction . ',
                  c.id ASC LIMIT ? OFFSET ?';

        $statement = $this->db->prepare($sql);
        $statement->bindValue(1, $statut, PDO::PARAM_INT);

        $position = 2;

        if ($search !== null && $search !== '') {
            $this->bindSearchTerm($statement, $position, $search);
            $position += 5;
        }

        $statement->bindValue($position++, $limit, PDO::PARAM_INT);
        $statement->bindValue($position, $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countForListing(?string $search = null, int $statut = 1): int
    {
        $sql = 'SELECT COUNT(*) FROM ' . self::TABLE_NAME . '
                WHERE id_statut = ?
                AND deleted_at IS NULL';

        if ($search !== null && $search !== '') {
            $sql .= ' AND (' . self::SEARCH_COLUMNS . ')';
        }

        $statement = $this->db->prepare($sql);
        $statement->bindValue(1, $statut, PDO::PARAM_INT);

        if ($search !== null && $search !== '') {
            $this->bindSearchTerm($statement, 2, $search);
        }

        $statement->execute();

        return (int) $statement->fetchColumn();
    }

    private const SEARCH_COLUMNS = 'CAST(id AS TEXT) LIKE ?
        OR nom LIKE ?
        OR email LIKE ?
        OR telephone LIKE ?
        OR adresse LIKE ?';

    private function bindSearchTerm(
        PDOStatement $statement,
        int $position,
        string $search
    ): void {
        $term = '%' . $search . '%';

        for ($index = 0; $index < 5; $index++) {
            $statement->bindValue(
                $position + $index,
                $term,
                PDO::PARAM_STR
            );
        }
    }

    public function findById(int $id)
    {
        $sql = 'SELECT * FROM ' . self::TABLE_NAME . '
                WHERE id = ?
                AND deleted_at IS NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute([$id]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function save(array $data)
    {
        $data = $this->validateData($data);

        $columns = array_keys($data);
        $placeholders = implode(', ', array_fill(0, count($columns), '?'));

        $sql = 'INSERT INTO ' . self::TABLE_NAME . '
                (' . implode(', ', $columns) . ')
                VALUES (' . $placeholders . ')';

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
                WHERE id = ?
                AND deleted_at IS NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute($values);

        return $statement->rowCount();
    }

    /**
     * Suppression logique d'un client.
     */
    public function softDelete(int $id): int
    {
        $sql = 'UPDATE ' . self::TABLE_NAME . '
                SET deleted_at = CURRENT_TIMESTAMP
                WHERE id = ?
                AND deleted_at IS NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute([$id]);

        return $statement->rowCount();
    }

    private function validateData(array $data): array
    {
        $invalidColumns = array_diff(array_keys($data), self::COLUMNS);

        if ($invalidColumns !== []) {
            throw new InvalidArgumentException(
                'Unknown column(s) for ' . self::TABLE_NAME . ': '
                . implode(', ', $invalidColumns)
            );
        }

        if ($data === []) {
            throw new InvalidArgumentException(
                'At least one column value is required.'
            );
        }

        foreach ($data as $column => $value) {
            if (
                in_array($column, ['nom', 'email'], true)
                && ($value === null || $value === '')
            ) {
                throw new InvalidArgumentException(
                    'The value for column ' . $column . ' cannot be empty.'
                );
            }
        }

        return $data;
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
        $sql = 'SELECT COUNT(*) FROM commande WHERE id_client = ?';
        $statement = $this->db->prepare($sql);
        $statement->execute([$id]);

        if ((int) $statement->fetchColumn() > 0) {
            throw new \RuntimeException(
                'Impossible de supprimer définitivement ce client : des commandes lui sont associées.'
            );
        }

        $sql = 'DELETE FROM client
                WHERE id = ?
                AND deleted_at IS NOT NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute([$id]);

        return $statement->rowCount();
    }

}