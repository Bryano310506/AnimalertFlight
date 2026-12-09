<?php

$isEdit = $produit !== null;

?>

<div class="container mt-4">

    <h2 class="mb-4">
        <?= $isEdit ? 'Modifier un produit' : 'Ajouter un produit' ?>
    </h2>

    <form
        method="POST"
        action="<?= $isEdit ? '/produit/update/' . $produit['id'] : '/produit/create' ?>"
    >

        <div class="mb-3">
            <label for="code" class="form-label">Code du produit</label>

            <input
                type="text"
                class="form-control"
                id="code"
                name="code"
                value="<?= $produit['code'] ?? '' ?>"
                placeholder="Exemple : PROD001"
            >
        </div>

        <div class="mb-3">
            <label for="nom" class="form-label">Nom du produit *</label>

            <input
                type="text"
                class="form-control"
                id="nom"
                name="nom"
                value="<?= $produit['nom'] ?? '' ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label for="id_type_produit" class="form-label">
                Type de produit *
            </label>

            <select
                class="form-select"
                id="id_type_produit"
                name="id_type_produit"
                required
            >
                <option value="">-- Sélectionner un type --</option>

                <?php foreach ($types as $type): ?>

                    <option
                        value="<?= $type['id'] ?>"
                        <?= ($isEdit && $produit['id_type_produit'] == $type['id']) ? 'selected' : '' ?>
                    >
                        <?= $type['libelle'] ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">
                Description
            </label>

            <textarea
                class="form-control"
                id="description"
                name="description"
                rows="3"
            ><?= $produit['description'] ?? '' ?></textarea>
        </div>

        <div class="mb-3">
            <label for="prix_unitaire" class="form-label">
                Prix unitaire *
            </label>

            <input
                type="number"
                class="form-control"
                id="prix_unitaire"
                name="prix_unitaire"
                value="<?= $produit['prix_unitaire'] ?? '' ?>"
                min="0"
                step="0.01"
                required
            >
        </div>

        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-primary">
                <?= $isEdit ? 'Enregistrer les modifications' : 'Ajouter le produit' ?>
            </button>

            <a href="/" class="btn btn-secondary">
                Annuler
            </a>

        </div>

    </form>

</div>