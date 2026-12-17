<?php

namespace app\services;

use app\models\Produit;
use app\models\AuditLog;
use app\models\Action;
use flight\Engine;
use InvalidArgumentException;

class ProduitService
{
    private const FORM_TOKENS_KEY = 'produit_form_tokens';
    protected Produit $produitModel;
    protected AuditLogService $auditLogService;
    
    public function __construct(Engine $app)
    {
        $this->produitModel = new Produit($app->db());
        $this->auditLogService = new AuditLogService(new AuditLog($app->db()), new Action($app->db()));
    }

    public function generateFormToken(): string
    {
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
        if (!is_string($token) || $token === '') {
            return false;
        }

        $tokens = $_SESSION[self::FORM_TOKENS_KEY] ?? [];

        if (!isset($tokens[$token])) {
            return false;
        }

        unset($_SESSION[self::FORM_TOKENS_KEY][$token]);

        return true;
    }

    public function findAll(): array
    {
        return $this->produitModel->findAll();
    }

    public function findAllWithPagination(
		int $page,
		int $limit,
		?string $search = null,
		?int $categoryId = null
	): array
	{
		return $this->produitModel->findAllWithPagination(
			max(1, $page),
			max(1, $limit),
			$this->normalizeSearch($search),
			$this->normalizeCategory($categoryId)
		);
	}

    public function findAllWithPaginationSorted(
		int $page,
		int $limit,
		string $column,
		string $direction,
		?string $search = null,
		?int $categoryId = null
	): array {
		$columns = [
			'id' => 'p.id',
			'nom' => 'p.nom',
			'categorie' => 'tp.libelle',
			'prix_unitaire' => 'p.prix_unitaire',
		];

		if (!isset($columns[$column])) {
			throw new InvalidArgumentException('Colonne de tri invalide.');
		}

		$direction = strtolower($direction);
		if (!in_array($direction, ['asc', 'desc'], true)) {
			throw new InvalidArgumentException('Sens de tri invalide.');
		}

		return $this->produitModel->findAllWithPaginationSorted(
			max(1, $page),
			max(1, $limit),
			$columns[$column],
			strtoupper($direction),
			$this->normalizeSearch($search),
			$this->normalizeCategory($categoryId)
		);
	}

    public function countAll(?string $search = null, ?int $categoryId = null): int
	{
		return $this->produitModel->countAll(
			$this->normalizeSearch($search),
			$this->normalizeCategory($categoryId)
		);
	}

	private function normalizeSearch(?string $search): ?string
	{
		$search = trim($search ?? '');

		return $search === '' ? null : $search;
	}

	private function normalizeCategory(?int $categoryId): ?int
	{
		if ($categoryId !== null && $categoryId <= 0) {
			throw new InvalidArgumentException('Catégorie invalide.');
		}

		return $categoryId;
	}

    public function findById(int $id)
    {
        return $this->produitModel->findById($id);
    }

    public function save(array $data)
    {
        $result = $this->validateForm($data);

        if (!empty($result['errors'])) {
            throw new InvalidArgumentException(implode(' ', $result['errors']));
        }

        return $this->produitModel->save($result['data']);
    }

    public function update(int $id, array $data): int
    {
        if ($this->produitModel->findById($id) === false) {
            throw new InvalidArgumentException('Produit introuvable.');
        }

        $result = $this->validateForm($data);

        if (!empty($result['errors'])) {
            throw new InvalidArgumentException(implode(' ', $result['errors']));
        }

        return $this->produitModel->update($id, $result['data']);
    }

    public function softDelete(int $id): void
    {
        if ($this->produitModel->findById($id) === false) {
            throw new InvalidArgumentException('Produit introuvable.');
        }

        $this->auditLogService->deleteAction('produit', 'Produit soft deleted with ID: ' . $id);
        $this->produitModel->softDelete($id);
    }

    public function findAllTypes(): array
    {
        return $this->produitModel->findAllTypes();
    }

    public function getFormData(?int $id = null, array $oldInput = [], array $errors = []): array
    {
        $produit = null;

        if ($id !== null) {
            $produit = $this->produitModel->findById($id);

            if ($produit === false) {
                throw new InvalidArgumentException('Produit introuvable.');
            }
        }

        if (!empty($oldInput)) {
            // On garde l'id d'origine en modification si besoin
            $idActuel = $produit['id'] ?? $id;
            $produit  = array_merge($produit ?? [], $oldInput);

            if ($idActuel !== null) {
                $produit['id'] = $idActuel;
            }
        }

        return [
            'produit' => $produit,
            'types'   => $this->produitModel->findAllTypes(),
            'errors'  => $errors,
            'form_token' => $this->generateFormToken(),
        ];
    }

    public function validateForm(array $data): array
    {
        $nom         = trim((string) ($data['nom'] ?? ''));
        $code        = trim((string) ($data['code'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));

        $idTypeRaw = $data['id_type_produit'] ?? null;
        $idType    = ($idTypeRaw === '' || $idTypeRaw === null)
            ? false
            : filter_var($idTypeRaw, FILTER_VALIDATE_INT);

        $prixRaw = $data['prix_unitaire'] ?? null;
        $errors  = [];

        if ($nom === '') {
            $errors['nom'] = 'Le nom du produit est obligatoire.';
        } elseif (mb_strlen($nom) > 255) {
            $errors['nom'] = 'Le nom ne doit pas dépasser 255 caractères.';
        }

        if ($code !== '' && mb_strlen($code) > 50) {
            $errors['code'] = 'Le code ne doit pas dépasser 50 caractères.';
        }

        if ($idType === false || $idType === null || $idType <= 0) {
            $errors['id_type_produit'] = 'Veuillez sélectionner un type de produit valide.';
        } else {
            $types    = $this->produitModel->findAllTypes();
            $idsTypes = array_column($types, 'id');

            if (!in_array($idType, $idsTypes, false)) {
                $errors['id_type_produit'] = 'Le type de produit sélectionné n’existe pas.';
            }
        }

        if ($prixRaw === null || $prixRaw === '' || !is_numeric($prixRaw) || !is_finite((float) $prixRaw)) {
            $errors['prix_unitaire'] = 'Le prix unitaire doit être un nombre valide.';
        } elseif ((float) $prixRaw < 0) {
            $errors['prix_unitaire'] = 'Le prix unitaire ne peut pas être négatif.';
        }

        $seuilRaw = $data['seuil_alerte'] ?? null;
        if ($seuilRaw === null || trim((string) $seuilRaw) === '') {
            $seuilAlerte = 0;
        } else {
            $seuilAlerte = filter_var($seuilRaw, FILTER_VALIDATE_INT);
            if ($seuilAlerte === false || $seuilAlerte < 0) {
                $errors['seuil_alerte'] = 'Le seuil d’alerte doit être un entier positif ou nul.';
                $seuilAlerte = null;
            }
        }

        $cleanData = [
            'code'            => $code === '' ? null : $code,
            'nom'             => $nom,
            'id_type_produit' => ($idType !== false && $idType !== null) ? $idType : null,
            'description'     => $description === '' ? null : $description,
            'prix_unitaire'   => (is_numeric($prixRaw) && is_finite((float) $prixRaw)) ? (float) $prixRaw : null,
            'seuil_alerte'    => $seuilAlerte,
        ];

        return [
            'data'   => $cleanData,
            'errors' => $errors,
        ];
    }
}