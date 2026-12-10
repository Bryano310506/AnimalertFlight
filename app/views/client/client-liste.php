<?php
$listeClients = $clients ?? [];
$pageCourante = max(1, (int) ($pageCourante ?? ($_GET['page'] ?? 1)));
$totalPages   = max(1, (int) ($totalPages ?? 1));
$addClientUrl = $addClientUrl ?? '/client/create';

$pagePrecedente = max(1, $pageCourante - 1);
$pageSuivante   = min($totalPages, $pageCourante + 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['auth_user']['role'] ?? null;

$canWrite = in_array(
    $role,
    ['ADMINISTRATEUR', 'GESTIONNAIRE'],
    true
);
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
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
        }
        .page-header h1 {
            margin: 0;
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
        .delete-form {
            display: inline;
            margin: 0;
        }
        .btn-delete {
            display: inline-block;
            padding: 6px 12px;
            border: 0;
            background-color: #dc3545;
            color: #ffffff;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
            cursor: pointer;
        }
        .btn-delete:hover {
            background-color: #bb2d3b;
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
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            margin-top: 20px;
        }
        .pagination a,
        .pagination span.disabled {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            text-decoration: none;
            background-color: #ffffff;
            color: #212529;
        }
        .pagination a:hover {
            background-color: #e9ecef;
        }
        .pagination span.disabled {
            color: #adb5bd;
            background-color: #f1f3f5;
            pointer-events: none;
        }
        .pagination .page-info {
            font-size: 14px;
            color: #495057;
        }
        .logout-form {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }
        .btn-logout {
            padding: 9px 16px;
            border: 0;
            border-radius: 4px;
            background-color: #dc3545;
            color: #ffffff;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-logout:hover {
            background-color: #bb2d3b;
        }
    </style>
</head>
<body>
    <div class="page-header">
        <h1>Liste des clients</h1>
        <?php if ($canWrite): ?>
            <a class="btn-add" href="<?= htmlspecialchars((string) $addClientUrl, ENT_QUOTES, 'UTF-8') ?>">
                + Ajouter client
            </a>
        <?php endif; ?>
    </div>

    <main id="client-list" aria-live="polite">
    <?php if (!empty($listeClients)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>Action</th>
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
                    $editUrl      = '/client/update/' . rawurlencode((string) $id);
                    $deleteUrl    = '/client/delete/' . rawurlencode((string) $id);
                    $detailUrl    = '/client/' . rawurlencode((string) $id);
                    ?>
                    <tr>
                        <td><a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?></a></td>
                        <td><?= htmlspecialchars((string) $nom, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $email, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $telephone, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $adresse, ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <?php if ($id !== ''): ?>

                                <?php if ($canWrite): ?>

                                    <a class="btn-edit" href="<?= htmlspecialchars($editUrl, ENT_QUOTES, 'UTF-8') ?>">
                                        Modifier
                                    </a>

                                    <form class="delete-form" method="post"
                                        action="<?= htmlspecialchars($deleteUrl, ENT_QUOTES, 'UTF-8') ?>">

                                        <button class="btn-delete" type="submit">
                                            Supprimer
                                        </button>

                                    </form>

                                <?php endif; ?>

                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <nav class="pagination" aria-label="Pagination des clients">
            <?php if ($pageCourante > 1): ?>
                <a href="?page=<?= $pagePrecedente ?>">Précédent</a>
            <?php else: ?>
                <span class="disabled">Précédent</span>
            <?php endif; ?>

            <span class="page-info">Page <?= $pageCourante ?> / <?= $totalPages ?></span>

            <?php if ($pageCourante < $totalPages): ?>
                <a href="?page=<?= $pageSuivante ?>">Suivant</a>
            <?php else: ?>
                <span class="disabled">Suivant</span>
            <?php endif; ?>
        </nav>
    <?php else: ?>
        <p class="empty">Aucun client enregistré pour le moment.</p>
    <?php endif; ?>
    </main>

    <form class="logout-form" method="post" action="/logout">
        <button class="btn-logout" type="submit">Déconnexion</button>
    </form>

    <script nonce="<?= htmlspecialchars((string) ($csp_nonce ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        (() => {
            const clientList = document.getElementById('client-list');

            const loadPage = async (url, updateHistory = true) => {
                clientList.setAttribute('aria-busy', 'true');

                try {
                    const response = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });

                    if (!response.ok) {
                        throw new Error(`Request failed: ${response.status}`);
                    }

                    const pageHtml = await response.text();
                    const nextPage = new DOMParser().parseFromString(pageHtml, 'text/html');
                    const nextClientList = nextPage.getElementById('client-list');

                    if (!nextClientList) {
                        throw new Error('Client list was not found in the response.');
                    }

                    clientList.innerHTML = nextClientList.innerHTML;
                    if (updateHistory) {
                        history.pushState({}, '', url);
                    }
                } catch (error) {
                    window.location.assign(url);
                } finally {
                    clientList.removeAttribute('aria-busy');
                }
            };

            document.addEventListener('click', (event) => {
                const link = event.target.closest('#client-list .pagination a');
                if (!link || link.origin !== window.location.origin) {
                    return;
                }

                event.preventDefault();
                loadPage(link.href);
            });

            document.addEventListener('submit', (event) => {
                if (event.target.matches('.delete-form') && !window.confirm('Confirmer la suppression de ce client ?')) {
                    event.preventDefault();
                }
            });

            window.addEventListener('popstate', () => {
                loadPage(window.location.href, false);
            });
        })();
    </script>
</body>
</html>