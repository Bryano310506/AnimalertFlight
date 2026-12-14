<?php

namespace app\models;

use InvalidArgumentException;
use PDO;
use RuntimeException;

class Utilisateur
{
	protected const TABLE_NAME = 'utilisateur';
	protected const COLUMNS = ['username', 'email', 'password', 'date_creation', 'email_verified_at', 'old_email', 'id_role'];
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

	public function findForAuthentication(string $identifier): ?array
	{
		$statement = $this->db->prepare(
			'SELECT u.id, u.username, u.email, u.password, u.email_verified_at, u.id_role, r.libelle AS role '
			. 'FROM ' . self::TABLE_NAME . ' u '
			. 'INNER JOIN roles r ON r.id = u.id_role '
			. 'WHERE u.username = ? OR u.email = ? LIMIT 1'
		);
		$statement->execute([$identifier, $identifier]);
		$user = $statement->fetch(PDO::FETCH_ASSOC);

		return $user === false ? null : $user;
	}

	public function accountExists(string $username, string $email): bool
	{
		$statement = $this->db->prepare(
			'SELECT 1 FROM ' . self::TABLE_NAME . ' WHERE username = ? OR email = ? LIMIT 1'
		);
		$statement->execute([$username, $email]);

		return $statement->fetchColumn() !== false;
	}

	public function createAccount(string $username, string $email, string $password, string $role = 'VISITEUR'): int
	{
		$statement = $this->db->prepare("SELECT id FROM roles WHERE UPPER(libelle) = ? LIMIT 1");
		$statement->execute([$role]);
		$roleId = $statement->fetchColumn();

		if ($roleId === false) {
			throw new RuntimeException('The ' . $role . ' role is not configured.');
		}

		return (int) $this->save([
			'username' => $username,
			'email' => $email,
			'password' => $password,
			'id_role' => (int) $roleId,
		]);
	}

	public function save(array $data)
	{
		$data = $this->validateData($data);
		$data = $this->hashPassword($data);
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
		$data = $this->hashPassword($data);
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

	private function hashPassword(array $data): array
	{
		if (array_key_exists('password', $data)) {
			if (!is_string($data['password']) || $data['password'] === '') {
				throw new InvalidArgumentException('A non-empty password is required.');
			}

			$data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
			if ($data['password'] === false) {
				throw new RuntimeException('The password could not be hashed.');
			}
		}

		return $data;
	}

	public function findProfileById(int $id): ?array
	{
		$sql = 'SELECT
					u.id,
					u.username,
					u.email,
					u.date_creation,
					r.libelle AS role
				FROM utilisateur u
				INNER JOIN roles r ON r.id = u.id_role
				WHERE u.id = ?
				AND u.deleted_at IS NULL';

		$statement = $this->db->prepare($sql);
		$statement->execute([$id]);

		$user = $statement->fetch(PDO::FETCH_ASSOC);

		return $user === false ? null : $user;
	}

	public function updateProfile(int $id, string $username, string $email): int
	{
		$sql = 'UPDATE utilisateur
				SET username = ?, email = ?
				WHERE id = ?
				AND deleted_at IS NULL';

		$statement = $this->db->prepare($sql);
		$statement->execute([$username, $email, $id]);

		return $statement->rowCount();
	}

	public function findPasswordById(int $id): ?string
	{
		$sql = 'SELECT password
				FROM utilisateur
				WHERE id = ?
				AND deleted_at IS NULL';

		$statement = $this->db->prepare($sql);
		$statement->execute([$id]);

		$password = $statement->fetchColumn();

		return $password === false ? null : $password;
	}

	public function updatePassword(int $id, string $nouveauMotDePasseHache): int
	{
		$sql = 'UPDATE utilisateur
				SET password = ?
				WHERE id = ?
				AND deleted_at IS NULL';

		$statement = $this->db->prepare($sql);
		$statement->execute([$nouveauMotDePasseHache, $id]);

		return $statement->rowCount();
	}

	public function findByEmail(string $email): ?array
	{
		$sql = 'SELECT id, username, email, email_verified_at
				FROM utilisateur
				WHERE email = ?
				AND deleted_at IS NULL
				LIMIT 1';

		$statement = $this->db->prepare($sql);
		$statement->execute([$email]);

		$user = $statement->fetch(PDO::FETCH_ASSOC);

		return $user === false ? null : $user;
	}

	public function getConnection(): PDO
	{
		return $this->db;
	}
}
