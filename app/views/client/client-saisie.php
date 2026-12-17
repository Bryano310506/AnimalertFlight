<?php
$errors = $errors ?? [];
$isEdit = $isEdit ?? !empty($client);

$id        = is_array($client ?? null) ? ($client['id'] ?? '')        : ($client->id ?? '');
$nom       = is_array($client ?? null) ? ($client['nom'] ?? '')       : ($client->nom ?? '');
$email     = is_array($client ?? null) ? ($client['email'] ?? '')     : ($client->email ?? '');
$telephone = is_array($client ?? null) ? ($client['telephone'] ?? '') : ($client->telephone ?? '');
$adresse   = is_array($client ?? null) ? ($client['adresse'] ?? '')   : ($client->adresse ?? '');
$e = static fn(?string $value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/clients.css">
    <?php include __DIR__ . '/../partials/network-resilience.php'; ?>
    <title><?= $isEdit ? 'Modifier un client' : 'Nouveau client' ?></title>
</head>
<body>
    <div class="form-container">
        <h1><?= $isEdit ? 'Modifier le client' : 'Ajouter un client' ?></h1>
        <nav aria-label="Fil d'Ariane">
            <ol class="breadcrumb">
                <li><a href="/client">Liste des clients</a></li>
                <li aria-current="page"><?= $isEdit ? 'Modifier le client' : 'Ajouter un client' ?></li>
            </ol>
        </nav>



        <form action="<?= $e($isEdit ? '/client/update/' . rawurlencode((string) $id) : '/client/create') ?>" method="POST" novalidate>
            <input type="hidden" name="form_token" value="<?= $e($form_token ?? '') ?>">

            <div class="form-group">
                <label for="nom">Nom *</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    class="<?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                    required
                    value="<?= $e((string) $nom) ?>"
                >
                <?php if (isset($errors['nom'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['nom']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                    required
                    value="<?= $e((string) $email) ?>"
                >
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input
                    type="tel"
                    id="telephone"
                    name="telephone"
                    class="<?= isset($errors['telephone']) ? 'is-invalid' : '' ?>"
                    value="<?= $e((string) $telephone) ?>"
                >
                <?php if (isset($errors['telephone'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['telephone']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="adresse">Adresse</label>
                <textarea
                    id="adresse"
                    name="adresse"
                    class="<?= isset($errors['adresse']) ? 'is-invalid' : '' ?>"
                ><?= $e((string) $adresse) ?></textarea>
                <?php if (isset($errors['adresse'])): ?>
                    <div class="invalid-feedback"><?= $e($errors['adresse']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <button type="submit"><?= $isEdit ? 'Mettre à jour' : 'Enregistrer' ?></button>
                <a class="btn-cancel" href="/client/">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>