<?php

    $listeClients = $clients ?? [];
    
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des clients</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            background-color: #f8f9fa;
            color: #212529;
        }
        h1 {
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
        }
        th, td {
            padding: 10px 12px;
            border: 1px solid #dee2e6;
            text-align: left;
        }
        th {
            background-color: #e9ecef;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .empty {
            padding: 16px;
            background: #ffffff;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <h1>Liste des clients</h1>

    <?php if (!empty($listeClients)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>Date de création</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listeClients as $client): ?>
                    <?php
                    // Compatible avec un tableau associatif (PDO::FETCH_ASSOC) ou un objet (PDO::FETCH_OBJ / entité)
                    $id           = is_array($client) ? ($client['id'] ?? '') : ($client->id ?? '');
                    $nom          = is_array($client) ? ($client['nom'] ?? '') : ($client->nom ?? '');
                    $email        = is_array($client) ? ($client['email'] ?? '') : ($client->email ?? '');
                    $telephone    = is_array($client) ? ($client['telephone'] ?? '') : ($client->telephone ?? '');
                    $adresse      = is_array($client) ? ($client['adresse'] ?? '') : ($client->adresse ?? '');
                    $dateCreation = is_array($client) ? ($client['date_creation'] ?? '') : ($client->date_creation ?? '');
                    ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $nom, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $email, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $telephone, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $adresse, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $dateCreation, ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="empty">Aucun client enregistré pour le moment.</p>
    <?php endif; ?>
</body>
</html>