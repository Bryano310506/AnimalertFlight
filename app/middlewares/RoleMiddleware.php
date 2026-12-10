<?php
declare(strict_types=1);

namespace app\middlewares;
use Flight;

class RoleMiddleware
{

	public function __construct(
        private array $requiredRoles,
        private string $redirectTo = '/errors/acces-refuse'
    ) {}

    public function before(array $params): void
    {
		if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $user = $_SESSION['auth_user'] ?? null;

        if (!is_array($user)) {
            Flight::redirect('/login', 401);
            exit;
        }

        $role = $user['role'] ?? null;

        // Redirige si le rôle n'est PAS dans la liste des rôles autorisés
        if (!is_string($role) || !in_array($role, $this->requiredRoles, true)) {
            Flight::redirect($this->redirectTo);
            exit;
        }
    }
	
}