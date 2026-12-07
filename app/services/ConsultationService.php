<?php

namespace app\services;

use app\models\Consultation;

class ConsultationService
{
	protected Consultation $consultationModel;

	public function __construct(Consultation $consultationModel)
	{
		$this->consultationModel = $consultationModel;
	}

	public function findAll(): array
	{
		return $this->consultationModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->consultationModel->findById($id);
	}

	public function save(array $data)
	{
		return $this->consultationModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->consultationModel->update($id, $data);
	}
}
