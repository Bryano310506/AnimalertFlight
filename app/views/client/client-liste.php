<?php
$listeClients = $clients ?? [];
$pageCourante = max(1, (int) ($pageCourante ?? ($_GET['page'] ?? 1)));
$totalPages   = max(1, (int) ($totalPages ?? 1));
$addClientUrl = $addClientUrl ?? '/client/create';
$sortColumn   = $sortColumn ?? null;
$sortOrder    = $sortOrder ?? 'asc';
$search       = $search ?? '';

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
$canDelete = $canWrite
    && ($_SESSION['auth_user']['email_verified_at'] ?? null) !== null;
$paginationUrl = static function (int $page) use ($sortColumn, $sortOrder, $search): string {
    $query = ['page' => $page];
    if ($sortColumn !== null) {
        $query['sort'] = $sortColumn;
        $query['order'] = $sortOrder;
    }
    if ($search !== '') {
        $query['q'] = $search;
    }

    return '?' . http_build_query($query);
};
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
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
        }
        .page-header h1 {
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
        .search-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .search-control label {
            font-weight: bold;
        }
        .search-control input {
            min-width: 220px;
            padding: 8px 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font: inherit;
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
        th.sortable {
            cursor: pointer;
            user-select: none;
        }
        th.sortable:hover {
            background-color: #dde2e6;
        }
        th.sortable::after {
            content: " ⇅";
            font-size: 0.8em;
            color: #6c757d;
        }
        th.sortable.asc::after {
            content: " ▲";
            color: #212529;
        }
        th.sortable.desc::after {
            content: " ▼";
            color: #212529;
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
        <div class="title-block">
            <h1>Liste des clients</h1>
            <nav aria-label="Fil d'Ariane">
                <ol class="breadcrumb">
                    <li aria-current="page">Liste des clients</li>
                </ol>
            </nav>
        </div>
        <div class="search-control">
            <label for="client-search">Recherche</label>
            <input id="client-search" type="search" value="<?= htmlspecialchars((string) $search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher un client">
        </div>
        <?php if ($canWrite): ?>
            <a class="btn-add" href="<?= htmlspecialchars((string) $addClientUrl, ENT_QUOTES, 'UTF-8') ?>">
                + Ajouter client
            </a>
        <?php endif; ?>

    </div>

    <main
        id="client-list"
        aria-live="polite"
        data-sort-column="<?= htmlspecialchars((string) ($sortColumn ?? ''), ENT_QUOTES, 'UTF-8') ?>"
        data-sort-order="<?= htmlspecialchars((string) $sortOrder, ENT_QUOTES, 'UTF-8') ?>"
    >
    <?php if (!empty($listeClients)): ?>
        <table>
            <thead>
                <tr>
                    <th class="sortable<?= $sortColumn === 'id' ? ' ' . htmlspecialchars($sortOrder, ENT_QUOTES, 'UTF-8') : '' ?>" scope="col" tabindex="0" role="button" data-sort-column="id">ID</th>
                    <th class="sortable<?= $sortColumn === 'nom' ? ' ' . htmlspecialchars($sortOrder, ENT_QUOTES, 'UTF-8') : '' ?>" scope="col" tabindex="0" role="button" data-sort-column="nom">Nom</th>
                    <th class="sortable<?= $sortColumn === 'email' ? ' ' . htmlspecialchars($sortOrder, ENT_QUOTES, 'UTF-8') : '' ?>" scope="col" tabindex="0" role="button" data-sort-column="email">Email</th>
                    <th class="sortable<?= $sortColumn === 'telephone' ? ' ' . htmlspecialchars($sortOrder, ENT_QUOTES, 'UTF-8') : '' ?>" scope="col" tabindex="0" role="button" data-sort-column="telephone">Téléphone</th>
                    <th class="sortable<?= $sortColumn === 'adresse' ? ' ' . htmlspecialchars($sortOrder, ENT_QUOTES, 'UTF-8') : '' ?>" scope="col" tabindex="0" role="button" data-sort-column="adresse">Adresse</th>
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

                                    <?php if ($canDelete): ?>
                                        <form class="delete-form" method="post"
                                            action="<?= htmlspecialchars($deleteUrl, ENT_QUOTES, 'UTF-8') ?>">

                                            <button class="btn-delete" type="submit">
                                                Supprimer
                                            </button>

                                        </form>
                                    <?php endif; ?>

                                <?php endif; ?>

                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <nav class="pagination" aria-label="Pagination des clients">
            <?php if ($pageCourante > 1): ?>
                <a href="<?= htmlspecialchars($paginationUrl($pagePrecedente), ENT_QUOTES, 'UTF-8') ?>">Précédent</a>
            <?php else: ?>
                <span class="disabled">Précédent</span>
            <?php endif; ?>

            <span class="page-info">Page <?= $pageCourante ?> / <?= $totalPages ?></span>

            <?php if ($pageCourante < $totalPages): ?>
                <a href="<?= htmlspecialchars($paginationUrl($pageSuivante), ENT_QUOTES, 'UTF-8') ?>">Suivant</a>
            <?php else: ?>
                <span class="disabled">Suivant</span>
            <?php endif; ?>
        </nav>
    <?php else: ?>
        <p class="empty"><?= $search !== '' ? 'Aucun client ne correspond à la recherche.' : 'Aucun client enregistré pour le moment.' ?></p>
    <?php endif; ?>
    </main>

    <form class="logout-form" method="post" action="/logout">
        <button class="btn-logout" type="submit">Déconnexion</button>
    </form>

    <script nonce="<?= htmlspecialchars((string) ($csp_nonce ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        (() => {
            const clientList = document.getElementById('client-list');
            const searchInput = document.getElementById('client-search');
            let sortColumn = clientList.dataset.sortColumn || '';
            let sortOrder = clientList.dataset.sortOrder || 'asc';
            let searchTimer;
            let activeRequest = 0;

            const loadPage = async (url, updateHistory = true) => {
                window.clearTimeout(searchTimer);
                const requestId = ++activeRequest;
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

                    if (requestId !== activeRequest) {
                        return;
                    }

                    clientList.innerHTML = nextClientList.innerHTML;
                    clientList.dataset.sortColumn = nextClientList.dataset.sortColumn || '';
                    clientList.dataset.sortOrder = nextClientList.dataset.sortOrder || 'asc';
                    sortColumn = clientList.dataset.sortColumn;
                    sortOrder = clientList.dataset.sortOrder;
                    searchInput.value = nextPage.getElementById('client-search')?.value || '';
                    if (updateHistory) {
                        history.pushState({}, '', url);
                    }
                } catch (error) {
                    if (requestId === activeRequest) {
                        window.location.assign(url);
                    }
                } finally {
                    if (requestId === activeRequest) {
                        clientList.removeAttribute('aria-busy');
                    }
                }
            };

            document.addEventListener('click', (event) => {
                const header = event.target.closest('#client-list [data-sort-column]');
                if (!header) {
                    return;
                }

                const column = header.dataset.sortColumn;
                const order = column === sortColumn && sortOrder === 'asc' ? 'desc' : 'asc';
                const currentUrl = new URL(window.location.href);
                const search = searchInput.value.trim();
                const page = search !== (currentUrl.searchParams.get('q') || '')
                    ? '1'
                    : (currentUrl.searchParams.get('page') || '1');
                const url = new URL('/client/', window.location.origin);
                url.searchParams.set('sort', column);
                url.searchParams.set('order', order);
                url.searchParams.set('page', page);
                if (search) {
                    url.searchParams.set('q', search);
                }
                loadPage(url);
            });

            searchInput.addEventListener('input', () => {
                window.clearTimeout(searchTimer);
                searchTimer = window.setTimeout(() => {
                    const url = new URL('/client/', window.location.origin);
                    const search = searchInput.value.trim();
                    if (search) {
                        url.searchParams.set('q', search);
                    }
                    if (sortColumn) {
                        url.searchParams.set('sort', sortColumn);
                        url.searchParams.set('order', sortOrder);
                    }
                    url.searchParams.set('page', '1');
                    loadPage(url);
                }, 1000);
            });

            document.addEventListener('keydown', (event) => {
                const header = event.target.closest('#client-list [data-sort-column]');
                if (header && (event.key === 'Enter' || event.key === ' ')) {
                    event.preventDefault();
                    header.click();
                }
            });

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