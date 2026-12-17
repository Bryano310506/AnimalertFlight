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
    <link rel="stylesheet" href="/assets/clients.css">
    <?php include __DIR__ . '/../partials/network-resilience.php'; ?>
    <title>Liste des clients</title>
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
                    window.AnimalertNetwork?.clearNetworkError();
                } catch (error) {
                    if (requestId === activeRequest) {
                        if (window.AnimalertNetwork && window.AnimalertNetwork.isNetworkError(error)) {
                            window.AnimalertNetwork.showNetworkError(
                                'Impossible de charger la liste des clients : la connexion réseau a échoué.',
                                clientList
                            );
                        } else {
                            window.location.assign(url);
                        }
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