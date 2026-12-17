<?php

namespace app\models;

use PDO;

class TypeMvt
{
	protected const TABLE_NAME = 'type_mvt';
	protected const COLUMNS = ['libelle'];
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

	public function findByLibelle(string $libelle)
	{
		$statement = $this->db->prepare('SELECT * FROM ' . self::TABLE_NAME . ' WHERE libelle = ?');
		$statement->execute([$libelle]);

		return $statement->fetch(PDO::FETCH_ASSOC);
	}
}
