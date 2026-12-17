<?php

namespace app\services;

use app\models\AuditLog;
use app\models\Action;
use DateTime;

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

    public function normalizeFilters(array $input): array
    {
        $filters = [];

        $actionId = filter_var($input['action'] ?? null, FILTER_VALIDATE_INT);
        if ($actionId !== false) {
            $filters['action_id'] = $actionId;
        }

        $user = (string) ($input['user'] ?? '');
        if ($user === 'none') {
            $filters['user'] = 'none';
        } else {
            $userId = filter_var($user, FILTER_VALIDATE_INT);
            if ($userId !== false) {
                $filters['user'] = $userId;
            }
        }

        $debut = $this->validDate($input['date_debut'] ?? null);
        $fin = $this->validDate($input['date_fin'] ?? null);

        // Si les bornes sont inversées, on les remet dans l'ordre
        if ($debut !== null && $fin !== null && $debut > $fin) {
            [$debut, $fin] = [$fin, $debut];
        }
        if ($debut !== null) {
            $filters['date_debut'] = $debut;
        }
        if ($fin !== null) {
            $filters['date_fin'] = $fin;
        }

        return $filters;
    }

    public function findAllWithPagination(int $page, int $limit, array $filters = []): array
	{
		return $this->auditLogModel->findAllWithPagination(
			max(1, $page),
			max(1, $limit),
			$filters
		);
	}

    public function countAll(array $filters = []): int
    {
        return $this->auditLogModel->countAll($filters);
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

    public function restoreAction(?string $table, ?string $description): bool
    {
        $action = $this->actionModel->findByCode('RESTORE');

        if (!$action) {
            return false;
        }

        $data = [
            'table_name' => $table,
            'action_id' => $action['id'],
            'old_values' => null,
            'new_values' => null,
            'description' => $description ?? 'Record restored',
            'changed_by' => $_SESSION['auth_user']['id'] ?? null,
            'changed_at' => date('Y-m-d H:i:s'),
        ];

        return (bool)$this->auditLogModel->save($data);
    }

    public function forceDeleteAction(?string $table, ?string $description): bool
    {
        $action = $this->actionModel->findByCode('FORCE_DELETE');

        if (!$action) {
            return false;
        }

        $data = [
            'table_name' => $table,
            'action_id' => $action['id'],
            'old_values' => null,
            'new_values' => null,
            'description' => $description ?? 'Record permanently deleted',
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

    private function validDate(mixed $value): ?string
    {
        if (!is_string($value) || $value === '') {
            return null;
        }

        $date = DateTime::createFromFormat('Y-m-d', $value);

        return ($date !== false && $date->format('Y-m-d') === $value) ? $value : null;
    }
}