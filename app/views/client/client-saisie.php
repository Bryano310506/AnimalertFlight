<?php
$isEdit = !empty($client);

$id        = is_array($client ?? null) ? ($client['id'] ?? '')        : ($client->id ?? '');
$nom       = is_array($client ?? null) ? ($client['nom'] ?? '')       : ($client->nom ?? '');
$email     = is_array($client ?? null) ? ($client['email'] ?? '')     : ($client->email ?? '');
$telephone = is_array($client ?? null) ? ($client['telephone'] ?? '') : ($client->telephone ?? '');
$adresse   = is_array($client ?? null) ? ($client['adresse'] ?? '')   : ($client->adresse ?? '');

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
            margin-bottom: 20px;
            font-size: 22px;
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



        <form action="<?= htmlspecialchars($isEdit ? '/client/' . rawurlencode((string) $id) . '/update' : '/client/create', ENT_QUOTES, 'UTF-8') ?>" method="POST">
            <?php if (!empty($id)): ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="nom">Nom *</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    required
                    value="<?= htmlspecialchars((string) $nom, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    value="<?= htmlspecialchars((string) $email, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input
                    type="tel"
                    id="telephone"
                    name="telephone"
                    value="<?= htmlspecialchars((string) $telephone, ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div class="form-group">
                <label for="adresse">Adresse</label>
                <textarea
                    id="adresse"
                    name="adresse"
                ><?= htmlspecialchars((string) $adresse, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit"><?= $isEdit ? 'Mettre à jour' : 'Enregistrer' ?></button>
                <a class="btn-cancel" href="/client/">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>