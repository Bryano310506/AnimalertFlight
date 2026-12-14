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
    <title><?= $isEdit ? 'Modifier un client' : 'Nouveau client' ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            background-color: #f8f9fa;
            color: #212529;
        }
        .form-container {
            max-width: 520px;
            background: #ffffff;
            padding: 24px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
        }
        h1 {
            margin-top: 0;
            margin-bottom: 6px;
            font-size: 22px;
        }
        .breadcrumb {
            margin: 0 0 20px;
            padding: 0;
            color: #6c757d;
            font-size: 14px;
            list-style: none;
        }
        .breadcrumb li {
            display: inline;
        }
        .breadcrumb li + li::before {
            content: ' / ';
        }
        .breadcrumb a {
            color: #0d6efd;
        }
        .form-group {
            margin-bottom: 14px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 9px 12px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
        }
        .is-invalid {
            border-color: #dc3545 !important;
        }
        .invalid-feedback {
            display: block;
            margin-top: 5px;
            color: #dc3545;
            font-size: 13px;
        }
        textarea {
            min-height: 80px;
            resize: vertical;
        }
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }
        button {
            padding: 10px 18px;
            background-color: #0d6efd;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background-color: #0b5ed7;
        }
        .btn-cancel {
            display: inline-flex;
            align-items: center;
            padding: 10px 16px;
            background-color: #e9ecef;
            color: #212529;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-cancel:hover {
            background-color: #dee2e6;
        }
    </style>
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