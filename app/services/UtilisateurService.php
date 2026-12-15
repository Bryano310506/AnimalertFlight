<?php

namespace app\services;

use app\models\Utilisateur;
use RuntimeException;

class UtilisateurService
{
	protected Utilisateur $utilisateurModel;
	protected AuditLogService $auditLogService;

	public function __construct(Utilisateur $utilisateurModel)
	{
		$this->utilisateurModel = $utilisateurModel;
		$this->auditLogService = new AuditLogService(new \app\models\AuditLog(\Flight::db()), new \app\models\Action(\Flight::db()));
	}

	public function findAll(): array
	{
		return $this->utilisateurModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->utilisateurModel->findById($id);
	}

	public function updateEmail(int $id_user, string $email): int|bool
	{
		$email = trim($email);

		$user = $this->utilisateurModel->findById($id_user);

		if (!$user) {
			return false;
		}

		if (!$this->updateVerificationOldEmail($id_user, $email)) {
			return false;
		}

		$data = [
			'table_name' => 'utilisateur',
			'old_values' => $user['email'],
			'new_values' => $email,
			'description' => 'Email updated',
			'changed_by' => $_SESSION['auth_user']['id'] ?? null,
		];

		$this->auditLogService->updateAction($data);
		return $this->utilisateurModel->update($id_user, ['email' => $email, 'email_verified_at' => null, 'old_email' => $user['email']]);
	}

	public function updateVerificationOldEmail(int $id_user, string $email): bool
	{
		$user = $this->utilisateurModel->findById($id_user);

		if (!$user) {
			return false;
		}

		if($user['old_email'] !== null && $user['old_email'] !== $email) {
			return false;
		}

		return true;
	}

	public function verifyEmail(int $userId): bool
	{
		$user = $this->utilisateurModel->findById($userId);

		if ($user === false) {
			return false;
		}

		if ($user['email_verified_at'] !== null) {
			return true;
		}

		return $this->utilisateurModel->update($userId, ['email_verified_at' => date('Y-m-d H:i:s')]) > 0;
	}

	public function authenticate(string $identifier, string $password): ?array
	{
		$user = $this->utilisateurModel->findForAuthentication($identifier);
		if ($user === null || !password_verify($password, $user['password'])) {
			$this->auditLogService->writeConnection('Failed login attempt');
			return null;
		}

		unset($user['password']);

		return $user;
	}

	public function resendEmailVerification(string $email): ?int
	{
		$email = trim($email);

		if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
			return null;
		}

		$user = $this->utilisateurModel->findByEmail($email);

		if ($user === null || $user['email_verified_at'] !== null) {
			return null;
		}

		$userId = (int) $user['id'];
		$this->writeEmailVerificationLink($email, $userId);

		return $userId;
	}

	public function register(string $username, string $email, string $password): ?int
	{
		if ($this->utilisateurModel->accountExists($username, $email)) {
			return null;
		}

		$userId = $this->utilisateurModel->createAccount($username, $email, $password);
		$this->writeEmailVerificationLink($email, $userId);

		return $userId;
	}

	private function writeEmailVerificationLink(string $email, int $userId): void
	{
		$directory = dirname(__DIR__, 2) . '/logs';

		if (!is_dir($directory)) {
			mkdir($directory, 0775, true);
		}

		$link = 'http://localhost:8000/verify-email?user_id=' . urlencode((string) $userId);

		$content = date('Y-m-d H:i:s')
			. ' | ' . $email
			. ' | ' . $link
			. PHP_EOL;

		$result = file_put_contents(
			$directory . '/email_verification.log',
			$content,
			FILE_APPEND | LOCK_EX
		);

		if ($result === false) {
			throw new RuntimeException(
				'Impossible d’enregistrer le lien de vérification de l’e-mail.'
			);
		}
	}

	public function save(array $data)
	{
		return $this->utilisateurModel->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->utilisateurModel->update($id, $data);
	}

	public function findProfileById(int $id): ?array
	{
		return $this->utilisateurModel->findProfileById($id);
	}

	public function updateProfile(int $id, string $username, string $email): int
	{
		$username = trim($username);
		$email = trim($email);

		if ($username === '') {
			throw new \InvalidArgumentException('Le nom d’utilisateur est obligatoire.');
		}

		if (strlen($username) > 100) {
			throw new \InvalidArgumentException('Le nom d’utilisateur est trop long.');
		}

		if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
			throw new \InvalidArgumentException('Adresse e-mail invalide.');
		}

		if (strlen($email) > 254) {
			throw new \InvalidArgumentException('L’adresse e-mail est trop longue.');
		}

		return $this->utilisateurModel->updateProfile($id, $username, $email);
	}

	public function changePassword(
    int $id,
    string $ancienMotDePasse,
    string $nouveauMotDePasse
	): void {
		$motDePasseHache = $this->utilisateurModel->findPasswordById($id);

		if ($motDePasseHache === null) {
			throw new \RuntimeException('Utilisateur introuvable.');
		}

		if (!password_verify($ancienMotDePasse, $motDePasseHache)) {
			throw new \InvalidArgumentException('Ancien mot de passe incorrect.');
		}

		if (strlen($nouveauMotDePasse) < 8) {
			throw new \InvalidArgumentException(
				'Le nouveau mot de passe doit contenir au moins 8 caractères.'
			);
		}

		$nouveauMotDePasseHache = password_hash(
			$nouveauMotDePasse,
			PASSWORD_DEFAULT
		);

		$this->utilisateurModel->updatePassword($id, $nouveauMotDePasseHache);
	}
}
