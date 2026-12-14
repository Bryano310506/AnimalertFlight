<?php

namespace app\controllers;

use app\services\UtilisateurService;
use Flight;

class UtilisateurControler
{
	protected UtilisateurService $utilisateurService;

	public function __construct(UtilisateurService $utilisateurService)
	{
		$this->utilisateurService = $utilisateurService;
	}

	public function verifyEmail(?string $userId): void
	{
		if ($userId === null) {
			Flight::redirect('/login');
			return;
		}

		$verificationResult = $this->utilisateurService->verifyEmail((int)$userId);

		if ($verificationResult) {
			Flight::redirect('/login?verified=1');
		} else {
			Flight::redirect('/login');
		}
	}

	public function showLogin(): void
	{
		$verificationUserId = isset($_GET['verification_user_id'])
			? (int) $_GET['verification_user_id']
			: null;

		\Flight::render('auth/login', [
			'error' => null,
			'registered' => isset($_GET['registered']) && $_GET['registered'] === '1',
			'verified' => isset($_GET['verified']) && $_GET['verified'] === '1',
			'verificationRequired' => false,
			'verificationEmail' => '',
			'verificationLink' => $verificationUserId !== null && $verificationUserId > 0
				? '/verify-email?user_id=' . urlencode((string) $verificationUserId)
				: null,
		]);
	}

	public function login(array $data): void
	{
		$identifier = isset($data['identifier']) && is_string($data['identifier'])
			? trim($data['identifier'])
			: '';
		$password = isset($data['password']) && is_string($data['password'])
			? $data['password']
			: '';

		$user = $identifier !== '' && $password !== ''
			? $this->utilisateurService->authenticate($identifier, $password)
			: null;

		if ($user === null) {
			\Flight::render('auth/login', [
				'error' => 'Connexion impossible. Vérifiez vos informations et réessayez.',
				'registered' => false,
				'verified' => false,
				'verificationRequired' => false,
				'verificationEmail' => '',
				'verificationLink' => null,
			]);
			return;
		}

		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}
		$_SESSION['auth_user'] = $user;

		\Flight::redirect('/client');
	}

	public function deconnexion(): void
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		session_destroy();

		\Flight::redirect('/login');
	}

	public function showRegister(): void
	{
		\Flight::render('auth/register', [
			'error' => null,
			'old' => [],
		]);
	}

	public function register(array $data): void
	{
		$username = isset($data['username']) && is_string($data['username'])
			? trim($data['username'])
			: '';
		$email = isset($data['email']) && is_string($data['email'])
			? trim($data['email'])
			: '';
		$password = isset($data['password']) && is_string($data['password'])
			? $data['password']
			: '';
		$passwordConfirmation = isset($data['password_confirmation']) && is_string($data['password_confirmation'])
			? $data['password_confirmation']
			: '';

		$isValid = $username !== ''
			&& strlen($username) <= 100
			&& filter_var($email, FILTER_VALIDATE_EMAIL) !== false
			&& strlen($email) <= 254
			&& strlen($password) >= 8
			&& strlen($password) <= 4096
			&& hash_equals($password, $passwordConfirmation);

		$userId = $isValid
			? $this->utilisateurService->register($username, $email, $password)
			: null;

		if (!$isValid || $userId === null) {
			\Flight::render('auth/register', [
				'error' => 'Impossible de créer le compte avec ces informations.',
				'old' => [
					'username' => $username,
					'email' => $email,
				],
			]);
			return;
		}

		\Flight::redirect('/login?registered=1&verification_sent=1&verification_user_id='
			. urlencode((string) $userId));
	}

	public function resendEmailVerification(array $data): void
	{
		$email = isset($data['email']) && is_string($data['email'])
			? trim($data['email'])
			: '';

		$userId = $this->utilisateurService->resendEmailVerification($email);

		\Flight::render('auth/login', [
			'error' => null,
			'registered' => false,
			'verified' => false,
			'verificationRequired' => true,
			'verificationEmail' => $email,
			'verificationLink' => $userId !== null
				? '/verify-email?user_id=' . urlencode((string) $userId)
				: null,
		]);
	}

	public function findAll(): array
	{
		return $this->utilisateurService->findAll();
	}

	public function findById(int $id)
	{
		return $this->utilisateurService->findById($id);
	}

	public function save(array $data)
	{
		return $this->utilisateurService->save($data);
	}

	public function update(int $id, array $data): int
	{
		return $this->utilisateurService->update($id, $data);
	}

	public function showProfile(): void
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		if (!isset($_SESSION['auth_user']['id'])) {
			\Flight::redirect('/login');
			return;
		}

		$id = (int) $_SESSION['auth_user']['id'];

		$user = $this->utilisateurService->findProfileById($id);

		if ($user === null) {
			\Flight::redirect('/login');
			return;
		}

		\Flight::render('auth/profil', [
			'user' => $user
		]);
	}

	public function updateProfile(array $data): void
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		if (!isset($_SESSION['auth_user']['id'])) {
			\Flight::redirect('/login');
			return;
		}

		$id = (int) $_SESSION['auth_user']['id'];

		$username = isset($data['username']) && is_string($data['username'])
			? trim($data['username'])
			: '';

		$email = isset($data['email']) && is_string($data['email'])
			? trim($data['email'])
			: '';

		try {
			$this->utilisateurService->updateProfile($id, $username, $email);

			$_SESSION['auth_user']['username'] = $username;
			$_SESSION['auth_user']['email'] = $email;

			\Flight::redirect('/profil?updated=1');
		} catch (\InvalidArgumentException $e) {
			$user = $this->utilisateurService->findProfileById($id);

			\Flight::render('auth/profil', [
				'user' => $user,
				'error' => $e->getMessage()
			]);
		} catch (\PDOException $e) {
			$user = $this->utilisateurService->findProfileById($id);

			\Flight::render('auth/profil', [
				'user' => $user,
				'error' => 'Ce nom d’utilisateur ou cette adresse e-mail est déjà utilisé.'
			]);
		}
	}

	public function showEditProfile(): void
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		if (!isset($_SESSION['auth_user']['id'])) {
			\Flight::redirect('/login');
			return;
		}

		$id = (int) $_SESSION['auth_user']['id'];

		$user = $this->utilisateurService->findProfileById($id);

		if ($user === null) {
			\Flight::redirect('/login');
			return;
		}

		\Flight::render('auth/profil-modifier', [
			'user' => $user
		]);
	}

	public function changePassword(array $data): void
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		if (!isset($_SESSION['auth_user']['id'])) {
			\Flight::redirect('/login');
			return;
		}

		$id = (int) $_SESSION['auth_user']['id'];

		$ancienMotDePasse = isset($data['ancien_mot_de_passe'])
			&& is_string($data['ancien_mot_de_passe'])
			? $data['ancien_mot_de_passe']
			: '';

		$nouveauMotDePasse = isset($data['nouveau_mot_de_passe'])
			&& is_string($data['nouveau_mot_de_passe'])
			? $data['nouveau_mot_de_passe']
			: '';

		$confirmation = isset($data['confirmation'])
			&& is_string($data['confirmation'])
			? $data['confirmation']
			: '';

		try {
			if ($nouveauMotDePasse !== $confirmation) {
				throw new \InvalidArgumentException(
					'La confirmation du nouveau mot de passe ne correspond pas.'
				);
			}

			$this->utilisateurService->changePassword(
				$id,
				$ancienMotDePasse,
				$nouveauMotDePasse
			);

			\Flight::redirect('/profil?password_updated=1');

		} catch (\InvalidArgumentException $e) {
			$user = $this->utilisateurService->findProfileById($id);

			\Flight::render('auth/profil-mot-de-passe', [
				'user' => $user,
				'error' => $e->getMessage()
			]);
		}
	}

	public function showChangePassword(): void
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		if (!isset($_SESSION['auth_user']['id'])) {
			\Flight::redirect('/login');
			return;
		}

		$id = (int) $_SESSION['auth_user']['id'];

		$user = $this->utilisateurService->findProfileById($id);

		if ($user === null) {
			\Flight::redirect('/login');
			return;
		}

		\Flight::render('auth/profil-mot-de-passe', [
			'user' => $user
		]);
	}
}
