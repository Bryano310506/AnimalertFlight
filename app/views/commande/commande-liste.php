<?php

$commandes = $commandes ?? [];

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$canDelete = isset($_SESSION['auth_user']['role'])
    && in_array(
        $_SESSION['auth_user']['role'],
        ['ADMINISTRATEUR', 'GESTIONNAIRE'],
        true
    )
    && ($_SESSION['auth_user']['email_verified_at'] ?? null) !== null;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des commandes</title>
    <?php include __DIR__ . '/../partials/network-resilience.php'; ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            background-color: #f8f9fa;
            color: #212529;
        }
        .page-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
        }
        .page-header h1,
        .page-header h2 {
            margin: 0;
        }
        .title-block {
            flex: 1;
        }
        .breadcrumb {
            margin: 6px 0 0;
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
        .btn-add {
            display: inline-block;
            padding: 9px 16px;
            background-color: #0d6efd;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
        }
        .btn-add:hover {
            background-color: #0b5ed7;
        }
        .btn-edit {
            display: inline-block;
            padding: 6px 12px;
            background-color: #0d6efd;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }
        .btn-edit:hover {
            background-color: #0b5ed7;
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
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            background-color: #6c757d;
            color: #ffffff;
            font-size: 12px;
            font-weight: bold;
        }
        .empty {
            padding: 16px;
            background: #ffffff;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
    <div class="page-header">
        <div class="title-block">
            <h1>Liste des commandes</h1>
            <nav aria-label="Fil d'Ariane">
                <ol class="breadcrumb">
                    <li aria-current="page">Liste des commandes</li>
                </ol>
            </nav>
        </div>

        <a href="/commande/create" class="btn-add">
            Nouvelle commande
        </a>
    </div>

    <?php if (empty($commandes)): ?>

        <p class="empty">
            Aucune commande enregistrée pour le moment.
        </p>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Gestionnaire</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($commandes as $commande): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars((string) ($commande['reference'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string) ($commande['nom_client'] ?? 'Non renseigné'), ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string) ($commande['nom_gestionnaire'] ?? 'Non renseigné'), ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <span class="badge">
                                <?= htmlspecialchars((string) ($commande['statut'] ?? 'Non défini'), ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>

                        <td>
                            <?= htmlspecialchars((string) ($commande['date_commande'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <a
                                href="/commande/<?= (int) $commande['id'] ?>"
                                class="btn-edit"
                            >
                                Détails
                            </a>

                                <?php if ($canDelete): ?>

                                    <form
                                        method="POST"
                                        action="/commande/<?= (int) $commande['id'] ?>/delete"
                                        style="display: inline;"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette commande ?');"
                                    >
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Supprimer
                                        </button>
                                    </form>

                                <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    <?php endif; ?>
</body>
</html>