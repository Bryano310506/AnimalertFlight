<?php

namespace app\controllers;

use app\services\ConsultationService;

class ConsultationControler
{
	protected ConsultationService $consultationService;

	public function __construct(ConsultationService $consultationService)
	{
		$this->consultationService = $consultationService;
	}

	public function findAll(): array
	{
		return $this->consultationService->findAll();
	}

	public function findById(int $id)
	{
		return $this->consultationService->findById($id);
	}

	public function save(array $data)
	{
		return $this->consultationService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->consultationService->update($id, $data);
	}
}
