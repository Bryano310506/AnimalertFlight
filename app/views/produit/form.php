<?php

$isEdit = isset($produit['id']) && $produit['id'] !== null;
$errors = $errors ?? [];
$produit = $produit ?? [];
$types = $types ?? [];

$e = static fn(?string $value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

?>

<link rel="stylesheet" href="/assets/clients.css">
<link rel="stylesheet" href="/assets/produits.css">
<?php include __DIR__ . '/../partials/network-resilience.php'; ?>

<div class="container mt-4">

    <h2 class="mb-4">
        <?= $isEdit ? 'Modifier un produit' : 'Ajouter un produit' ?>
    </h2>

    <nav aria-label="Fil d’Ariane" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/produits">Liste des produits</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                <?= $isEdit ? 'Modifier un produit' : 'Ajouter un produit' ?>
            </li>
        </ol>
    </nav>

    <form
        method="POST"
        action="<?= $isEdit ? '/produits/update/' . $e((string) $produit['id']) : '/produits/create' ?>"
        novalidate
    >
        <input
            type="hidden"
            name="form_token"
            value="<?= $e($form_token ?? '') ?>"
        >

        <div class="mb-3">
            <label for="code" class="form-label">Code du produit</label>

            <input
                type="text"
                class="form-control <?= isset($errors['code']) ? 'is-invalid' : '' ?>"
                id="code"
                name="code"
                value="<?= $e($produit['code'] ?? '') ?>"
                placeholder="Exemple : PROD001"
            >

            <?php if (isset($errors['code'])): ?>
                <div class="invalid-feedback">
                    <?= $e($errors['code']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="nom" class="form-label">Nom du produit *</label>

            <input
                type="text"
                class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                id="nom"
                name="nom"
                value="<?= $e($produit['nom'] ?? '') ?>"
                required
            >

            <?php if (isset($errors['nom'])): ?>
                <div class="invalid-feedback">
                    <?= $e($errors['nom']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="id_type_produit" class="form-label">
                Type de produit *
            </label>

            <select
                class="form-select <?= isset($errors['id_type_produit']) ? 'is-invalid' : '' ?>"
                id="id_type_produit"
                name="id_type_produit"
                required
            >
                <option value="">-- Sélectionner un type --</option>

                <?php foreach ($types as $type): ?>
                    <option
                        value="<?= $e((string) $type['id']) ?>"
                        <?= ((string) ($produit['id_type_produit'] ?? '') === (string) $type['id']) ? 'selected' : '' ?>
                    >
                        <?= $e($type['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <?php if (isset($errors['id_type_produit'])): ?>
                <div class="invalid-feedback">
                    <?= $e($errors['id_type_produit']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">
                Description
            </label>

            <textarea
                class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                id="description"
                name="description"
                rows="3"
            ><?= $e($produit['description'] ?? '') ?></textarea>

            <?php if (isset($errors['description'])): ?>
                <div class="invalid-feedback">
                    <?= $e($errors['description']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="prix_unitaire" class="form-label">
                Prix unitaire *
            </label>

            <input
                type="text"
                inputmode="decimal"
                class="form-control <?= isset($errors['prix_unitaire']) ? 'is-invalid' : '' ?>"
                id="prix_unitaire"
                name="prix_unitaire"
                value="<?= $e(isset($produit['prix_unitaire']) && $produit['prix_unitaire'] !== null ? (string) $produit['prix_unitaire'] : '') ?>"
                placeholder="Exemple : 19.99"
            >

            <?php if (isset($errors['prix_unitaire'])): ?>
                <div class="invalid-feedback">
                    <?= $e($errors['prix_unitaire']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="seuil_alerte" class="form-label">
                Seuil d'alerte
            </label>

            <input
                type="number"
                min="0"
                step="1"
                class="form-control <?= isset($errors['seuil_alerte']) ? 'is-invalid' : '' ?>"
                id="seuil_alerte"
                name="seuil_alerte"
                value="<?= $e(array_key_exists('seuil_alerte', $produit) && $produit['seuil_alerte'] !== null ? (string) $produit['seuil_alerte'] : '0') ?>"
                placeholder="Exemple : 5"
            >

            <?php if (isset($errors['seuil_alerte'])): ?>
                <div class="invalid-feedback">
                    <?= $e($errors['seuil_alerte']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-primary">
                <?= $isEdit ? 'Enregistrer les modifications' : 'Ajouter le produit' ?>
            </button>

            <a href="/produits" class="btn btn-secondary">
                Annuler
            </a>

        </div>

    </form>

</div>