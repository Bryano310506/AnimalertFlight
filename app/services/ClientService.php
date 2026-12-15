<?php

namespace app\services;

use app\models\Client;
use app\models\AuditLog;
use app\models\Action;
use flight\Engine;
use InvalidArgumentException;

class ClientService
{
	private const FORM_TOKENS_KEY = 'client_form_tokens';
	protected Client $clientModel;
	protected AuditLogService $auditLogService;

	public function __construct(Engine $app)
	{
		$this->clientModel = new Client($app->db());
		$this->auditLogService = new AuditLogService(new AuditLog($app->db()), new Action($app->db()));
	}

	public function generateFormToken(): string
	{
		$this->ensureSession();
		$token = bin2hex(random_bytes(32));
		$_SESSION[self::FORM_TOKENS_KEY] = $_SESSION[self::FORM_TOKENS_KEY] ?? [];
		$_SESSION[self::FORM_TOKENS_KEY][$token] = time();

		if (count($_SESSION[self::FORM_TOKENS_KEY]) > 10) {
			$_SESSION[self::FORM_TOKENS_KEY] = array_slice(
				$_SESSION[self::FORM_TOKENS_KEY],
				-10,
				null,
				true
			);
		}

		return $token;
	}

	public function consumeFormToken(?string $token): bool
	{
		$this->ensureSession();
		if (!is_string($token) || $token === '') {
			return false;
		}

		if (!isset($_SESSION[self::FORM_TOKENS_KEY][$token])) {
			return false;
		}

		unset($_SESSION[self::FORM_TOKENS_KEY][$token]);
		return true;
	}

	private function ensureSession(): void
	{
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}
	}

	public function findAll(): array
	{
		return $this->clientModel->findAll();
	}

	public function findAllWithPagination(int $page, int $limit, ?string $search = null): array
	{
		return $this->clientModel->findAllWithPagination(
			max(1, $page),
			max(1, $limit),
			1,
			$this->normalizeSearch($search)
		);
	}

	public function findAllWithPaginationSorted(
		int $page,
		int $limit,
		string $column,
		string $order,
		?string $search = null
	): array {
		$columns = [
			'id' => 'c.id',
			'nom' => 'c.nom',
			'email' => 'c.email',
			'telephone' => 'c.telephone',
			'adresse' => 'c.adresse',
		];

		if (!isset($columns[$column])) {
			throw new InvalidArgumentException('Colonne de tri invalide.');
		}

		$order = strtolower($order);
		if (!in_array($order, ['asc', 'desc'], true)) {
			throw new InvalidArgumentException('Sens de tri invalide.');
		}

		return $this->clientModel->findAllWithPaginationSorted(
			max(1, $page),
			max(1, $limit),
			1,
			$columns[$column],
			strtoupper($order),
			$this->normalizeSearch($search)
		);
	}

	public function countForListing(?string $search = null): int
	{
		return $this->clientModel->countForListing($this->normalizeSearch($search));
	}

	private function normalizeSearch(?string $search): ?string
	{
		$search = trim($search ?? '');

		return $search === '' ? null : $search;
	}

	public function findById(int $id)
	{
		return $this->clientModel->findById($id);
	}

	public function save(array $data)
	{
		$result = $this->validateForm($data);
		if ($result['errors'] !== []) {
			throw new InvalidArgumentException(implode(' ', $result['errors']));
		}

		return $this->clientModel->save($result['data']);
	}

	public function update(int $id, array $data): int
	{
		if ($this->clientModel->findById($id) === false) {
			throw new InvalidArgumentException('Client introuvable.');
		}

		$result = $this->validateForm($data);
		if ($result['errors'] !== []) {
			throw new InvalidArgumentException(implode(' ', $result['errors']));
		}

		return $this->clientModel->update($id, $result['data']);
	}

	public function softDelete(int $id): void
	{
		if ($this->clientModel->findById($id) === false) {
			throw new InvalidArgumentException('Client introuvable.');
		}

		$this->auditLogService->deleteAction('client', 'Client soft deleted with ID: ' . $id);
		$this->clientModel->softDelete($id);
	}

	public function getFormData(?int $id = null, array $oldInput = [], array $errors = []): array
	{
		$client = null;
		if ($id !== null) {
			$client = $this->clientModel->findById($id);
			if ($client === false) {
				throw new InvalidArgumentException('Client introuvable.');
			}
		}

		if ($oldInput !== []) {
			$client = array_merge($client ?? [], array_intersect_key(
				$oldInput,
				array_flip(['nom', 'email', 'telephone', 'adresse'])
			));
			if ($id !== null) {
				$client['id'] = $id;
			}
		}

		return [
			'client' => $client,
			'errors' => $errors,
			'isEdit' => $id !== null,
			'form_token' => $this->generateFormToken(),
		];
	}

	public function validateForm(array $data): array
	{
		$nom = trim((string) ($data['nom'] ?? ''));
		$email = trim((string) ($data['email'] ?? ''));
		$telephone = trim((string) ($data['telephone'] ?? ''));
		$adresse = trim((string) ($data['adresse'] ?? ''));
		$errors = [];

		if ($nom === '') {
			$errors['nom'] = 'Le nom du client est obligatoire.';
		} elseif (mb_strlen($nom) > 255) {
			$errors['nom'] = 'Le nom ne doit pas dépasser 255 caractères.';
		}

		if ($email === '') {
			$errors['email'] = 'L’adresse email est obligatoire.';
		} elseif (mb_strlen($email) > 255 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
			$errors['email'] = 'Veuillez saisir une adresse email valide.';
		}

		return [
			'data' => [
				'nom' => $nom,
				'email' => $email,
				'telephone' => $telephone === '' ? null : $telephone,
				'adresse' => $adresse === '' ? null : $adresse,
			],
			'errors' => $errors,
		];
	}
}
