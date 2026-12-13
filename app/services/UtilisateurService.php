<?php

namespace app\services;

use app\models\Utilisateur;

class UtilisateurService
{
	protected Utilisateur $utilisateurModel;

	public function __construct(Utilisateur $utilisateurModel)
	{
		$this->utilisateurModel = $utilisateurModel;
	}

	public function findAll(): array
	{
		return $this->utilisateurModel->findAll();
	}

	public function findById(int $id)
	{
		return $this->utilisateurModel->findById($id);
	}

	public function authenticate(string $identifier, string $password): ?array
	{
		$user = $this->utilisateurModel->findForAuthentication($identifier);
		if ($user === null || !password_verify($password, $user['password'])) {
			return null;
		}

		unset($user['password']);

		return $user;
	}

	public function register(string $username, string $email, string $password): bool
	{
		if ($this->utilisateurModel->accountExists($username, $email)) {
			return false;
		}

		$this->utilisateurModel->createAccount($username, $email, $password);

		return true;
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
