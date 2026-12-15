<?php

namespace app\services;

use app\models\Action;

class ActionService
{
	protected Action $actionModel;

	public function __construct(Action $actionModel)
	{
		$this->actionModel = $actionModel;
	}

    public function findAll(): array
    {
        return $this->actionModel->findAll();
    }
}
