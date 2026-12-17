<?php

namespace app\services;

use app\models\TypeMvt;

class TypeMvtService
{
	protected TypeMvt $typeMvtModel;

	public function __construct(TypeMvt $typeMvtModel)
	{
		$this->typeMvtModel = $typeMvtModel;
	}

	public function findAll(): array
	{
		return $this->typeMvtModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->typeMvtModel->findById($id);
	}

	public function findByLibelle(string $libelle)
	{
		return $this->typeMvtModel->findByLibelle($libelle);
	}
}
