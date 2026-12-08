<?php
declare(strict_types=1);

namespace app\middlewares;

class ClientRoleMiddleware
{
	public function before(array $params): bool
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		$user = $_SESSION['auth_user'] ?? null;
		$role = is_array($user) && is_string($user['role'] ?? null)
			? strtoupper(trim($user['role']))
			: '';

		return in_array($role, ['ADMINISTRATEUR', 'VETERINAIRE'], true);
	}
}