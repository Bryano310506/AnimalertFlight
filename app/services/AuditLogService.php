<?php

namespace app\services;

use app\models\AuditLog;
use app\models\Action;

class AuditLogService
{
	protected AuditLog $auditLogModel;
    protected Action $actionModel;

	public function __construct(AuditLog $auditLogModel, Action $actionModel)
	{
		$this->auditLogModel = $auditLogModel;
		$this->actionModel = $actionModel;
	}

    public function findAll(): array
    {
        return $this->auditLogModel->findAll();
    }

    public function findAllWithPagination(int $page, int $limit, int $action_id): array
	{
		return $this->auditLogModel->findAllWithPagination(
			max(1, $page),
			max(1, $limit),
			$action_id
		);
	}

	public function writeConnection(?string $description): bool
    {
        $action = $this->actionModel->findByCode('CONNECT');
        if (!$action) {
            return false;
        }

        $data = [
            'table_name' => 'utilisateur',
            'action_id' => $action['id'],
            'old_values' => null,
            'new_values' => null,
            'description' => $description ?? 'User connected',
            'changed_by' => null,
            'changed_at' => date('Y-m-d H:i:s'),
        ];

        return (bool)$this->auditLogModel->save($data);
    }

    public function deleteAction(?string $table, ?string $description): bool
    {
        $action = $this->actionModel->findByCode('DELETE');
        if (!$action) {
            return false;
        }

        $data = [
            'table_name' => $table,
            'action_id' => $action['id'],
            'old_values' => null,
            'new_values' => null,
            'description' => $description ?? 'Record deleted',
            'changed_by' => $_SESSION['auth_user']['id'] ?? null,
            'changed_at' => date('Y-m-d H:i:s'),
        ];

        return (bool)$this->auditLogModel->save($data);
    }

    public function updateAction(?array $data): bool
    {
        $action = $this->actionModel->findByCode('UPDATE');
        if (!$action) {
            return false;
        }

        $data = [
            'table_name' => $data['table'],
            'action_id' => $action['id'],
            'old_values' => $data['old_values'],
            'new_values' => $data['new_values'],
            'description' => $data['description'] ?? 'Record updated',
            'changed_by' => $_SESSION['auth_user']['id'] ?? null,
            'changed_at' => date('Y-m-d H:i:s'),
        ];

        return (bool)$this->auditLogModel->save($data);
    }

    public function createAction(?array $data): bool
    {
        $action = $this->actionModel->findByCode('CREATE');
        if (!$action) {
            return false;
        }

        $data = [
            'table_name' => $data['table'],
            'action_id' => $action['id'],
            'old_values' => null,
            'new_values' => $data['new_values'],
            'description' => $data['description'] ?? 'Record created',
            'changed_by' => $_SESSION['auth_user']['id'] ?? null,
            'changed_at' => date('Y-m-d H:i:s'),
        ];

        return (bool)$this->auditLogModel->save($data);
    }

}
