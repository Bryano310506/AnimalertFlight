<?php
$listeProduits = $produits ?? [];
$typesProduits = $type_produit ?? [];
$pageCourante  = max(1, (int) ($pageCourante ?? ($_GET['page'] ?? 1)));
$totalPages    = max(1, (int) ($totalPages ?? 1));
$addProduitUrl = $addProduitUrl ?? '/produits/create';
$sortColumn    = $sortColumn ?? null;
$sortDirection = $sortDirection ?? 'asc';
$search        = $search ?? '';
$categoryId    = $categoryId ?? null;

$pagePrecedente = max(1, $pageCourante - 1);
$pageSuivante   = min($totalPages, $pageCourante + 1);
$paginationUrl = static function (int $page) use ($sortColumn, $sortDirection, $search, $categoryId): string {
    $query = ['page' => $page];
    if ($sortColumn !== null) {
        $query['sort'] = $sortColumn;
        $query['order'] = $sortDirection;
    }
    if ($search !== '') {
        $query['q'] = $search;
    }
    if ($categoryId !== null) {
        $query['categorie'] = $categoryId;
    }

    return '?' . http_build_query($query);
};

// Indexe les types par ID pour résoudre rapidement id_type_produit -> libelle
$typesParId = [];
$categories = [];
foreach ($typesProduits as $type) {
    $typeId      = is_array($type) ? ($type['id'] ?? null) : ($type->id ?? null);
    $typeLibelle = is_array($type) ? ($type['libelle'] ?? '') : ($type->libelle ?? '');
    if ($typeId !== null) {
        $typesParId[(int) $typeId] = (string) $typeLibelle;
        $categories[(int) $typeId] = (string) $typeLibelle;
    }
}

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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/clients.css">
    <link rel="stylesheet" href="/assets/produits.css">
    <?php include __DIR__ . '/../partials/network-resilience.php'; ?>
    <title>Liste des produits</title>
</head>
<body>
    <div class="page-header">
        <div class="title-block">
            <h1>Liste des produits</h1>
            <nav aria-label="Fil d’Ariane">
                <ol class="breadcrumb">
                    <li aria-current="page">Liste des produits</li>
                </ol>
            </nav>
        </div>
        <div class="search-control">
            <label for="produit-search">Recherche</label>
            <input id="produit-search" type="search" value="<?= htmlspecialchars((string) $search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Rechercher un produit">
            <label for="produit-category">Catégorie</label>
            <select id="produit-category">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $id => $libelle): ?>
                    <option value="<?= (int) $id ?>"<?= (int) $categoryId === $id ? ' selected' : '' ?>>
                        <?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <?php if ($canWrite): ?>
            <a class="btn-add" href="<?= htmlspecialchars((string) $addProduitUrl, ENT_QUOTES, 'UTF-8') ?>">
                + Ajouter produit
            </a>
        <?php endif; ?>
    </div>

    <main
        id="produit-list"
        aria-live="polite"
        data-sort-column="<?= htmlspecialchars((string) ($sortColumn ?? ''), ENT_QUOTES, 'UTF-8') ?>"
        data-sort-direction="<?= htmlspecialchars((string) $sortDirection, ENT_QUOTES, 'UTF-8') ?>"
        data-category-id="<?= htmlspecialchars((string) ($categoryId ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    >
    <?php if (!empty($listeProduits)): ?>
        <table>
            <thead>
                <tr>
                    <th class="sortable<?= $sortColumn === 'id' ? ' ' . htmlspecialchars($sortDirection, ENT_QUOTES, 'UTF-8') : '' ?>" scope="col" tabindex="0" role="button" data-sort-column="id">ID</th>
                    <th class="sortable<?= $sortColumn === 'nom' ? ' ' . htmlspecialchars($sortDirection, ENT_QUOTES, 'UTF-8') : '' ?>" scope="col" tabindex="0" role="button" data-sort-column="nom">Nom</th>
                    <th class="sortable<?= $sortColumn === 'categorie' ? ' ' . htmlspecialchars($sortDirection, ENT_QUOTES, 'UTF-8') : '' ?>" scope="col" tabindex="0" role="button" data-sort-column="categorie">Categorie</th>
                    <th class="sortable<?= $sortColumn === 'prix_unitaire' ? ' ' . htmlspecialchars($sortDirection, ENT_QUOTES, 'UTF-8') : '' ?>" scope="col" tabindex="0" role="button" data-sort-column="prix_unitaire">Prix unitaire</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listeProduits as $produit): ?>
                    <?php
                    $id            = is_array($produit) ? ($produit['id'] ?? '') : ($produit->id ?? '');
                    $nom           = is_array($produit) ? ($produit['nom'] ?? '') : ($produit->nom ?? '');
                    $idTypeProduit = is_array($produit) ? ($produit['id_type_produit'] ?? null) : ($produit->id_type_produit ?? null);
                    $typeDirect    = is_array($produit) ? ($produit['type_libelle'] ?? ($produit['libelle'] ?? null)) : ($produit->type_libelle ?? ($produit->libelle ?? null));
                    $prixUnitaire  = is_array($produit) ? ($produit['prix_unitaire'] ?? 0) : ($produit->prix_unitaire ?? 0);

                    if ($typeDirect !== null && $typeDirect !== '') {
                        $typeLibelle = (string) $typeDirect;
                    } elseif ($idTypeProduit !== null && isset($typesParId[(int) $idTypeProduit])) {
                        $typeLibelle = $typesParId[(int) $idTypeProduit];
                    } else {
                        $typeLibelle = $idTypeProduit !== null ? (string) $idTypeProduit : '';
                    }

                    $prixFormate = number_format((float) $prixUnitaire, 2, ',', ' ');
                    $editUrl     = '/produits/update/' . rawurlencode((string) $id);
                    $deleteUrl   = '/produits/' . rawurlencode((string) $id) . '/supprimer';
                    ?>
                    <tr>
                        <td><a href="/produits/<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?></a></td>
                        <td><?= htmlspecialchars((string) $nom, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($typeLibelle, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($prixFormate, ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <?php if ($id !== '' && $canWrite): ?>

                                <a class="btn-edit" href="<?= htmlspecialchars($editUrl, ENT_QUOTES, 'UTF-8') ?>">
                                    Modifier
                                </a>

                                <?php if ($canDelete): ?>
                                    <form class="delete-form" method="POST"
                                        action="/produits/delete/<?= $produit['id'] ?>">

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

        <nav class="pagination" aria-label="Pagination des produits">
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
        <p class="empty"><?= $search !== '' || $categoryId !== null ? 'Aucun produit ne correspond aux filtres sélectionnés.' : 'Aucun produit enregistré pour le moment.' ?></p>
    <?php endif; ?>
    </main>

    <form class="logout-form" method="post" action="/logout">
        <button class="btn-logout" type="submit">Déconnexion</button>
    </form>

    <script nonce="<?= htmlspecialchars((string) ($csp_nonce ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        (() => {
            const produitList = document.getElementById('produit-list');
            const searchInput = document.getElementById('produit-search');
            const categorySelect = document.getElementById('produit-category');
            let sortColumn = produitList.dataset.sortColumn || '';
            let sortDirection = produitList.dataset.sortDirection || 'asc';
            let searchTimer;
            let activeRequest = 0;

            const loadPage = async (url, updateHistory = true) => {
                window.clearTimeout(searchTimer);
                const requestId = ++activeRequest;
                produitList.setAttribute('aria-busy', 'true');

                try {
                    const response = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });

                    if (!response.ok) {
                        throw new Error(`Request failed: ${response.status}`);
                    }

                    const pageHtml = await response.text();
                    const nextPage = new DOMParser().parseFromString(pageHtml, 'text/html');
                    const nextProduitList = nextPage.getElementById('produit-list');

                    if (!nextProduitList) {
                        throw new Error('Produit list was not found in the response.');
                    }

                    if (requestId !== activeRequest) {
                        return;
                    }

                    produitList.innerHTML = nextProduitList.innerHTML;
                    produitList.dataset.sortColumn = nextProduitList.dataset.sortColumn || '';
                    produitList.dataset.sortDirection = nextProduitList.dataset.sortDirection || 'asc';
                    sortColumn = produitList.dataset.sortColumn;
                    sortDirection = produitList.dataset.sortDirection;
                    searchInput.value = nextPage.getElementById('produit-search')?.value || '';
                    categorySelect.value = nextPage.getElementById('produit-category')?.value || '';
                    if (updateHistory) {
                        history.pushState({}, '', url);
                    }
                    window.AnimalertNetwork?.clearNetworkError();
                } catch (error) {
                    if (requestId === activeRequest) {
                        if (window.AnimalertNetwork && window.AnimalertNetwork.isNetworkError(error)) {
                            window.AnimalertNetwork.showNetworkError(
                                'Impossible de charger la liste des produits : la connexion réseau a échoué.',
                                produitList
                            );
                        } else {
                            window.location.assign(url);
                        }
                    }
                } finally {
                    if (requestId === activeRequest) {
                        produitList.removeAttribute('aria-busy');
                    }
                }
            };

            document.addEventListener('click', async (event) => {
                const header = event.target.closest('#produit-list [data-sort-column]');
                if (!header) {
                    return;
                }

                const column = header.dataset.sortColumn;
                const order = column === sortColumn && sortDirection === 'asc' ? 'desc' : 'asc';
                const currentUrl = new URL(window.location.href);
                const search = searchInput.value.trim();
                const categoryId = categorySelect.value;
                const page = search !== (currentUrl.searchParams.get('q') || '')
                    ? '1'
                    : (currentUrl.searchParams.get('page') || '1');
                const url = new URL('/produits/', window.location.origin);
                url.searchParams.set('sort', column);
                url.searchParams.set('order', order);
                url.searchParams.set('page', page);
                if (search) {
                    url.searchParams.set('q', search);
                }
                if (categoryId) {
                    url.searchParams.set('categorie', categoryId);
                }
                loadPage(url);
            });

            searchInput.addEventListener('input', () => {
                window.clearTimeout(searchTimer);
                searchTimer = window.setTimeout(() => {
                    const url = new URL('/produits/', window.location.origin);
                    const search = searchInput.value.trim();
                    if (search) {
                        url.searchParams.set('q', search);
                    }
                    if (categorySelect.value) {
                        url.searchParams.set('categorie', categorySelect.value);
                    }
                    if (sortColumn) {
                        url.searchParams.set('sort', sortColumn);
                        url.searchParams.set('order', sortDirection);
                    }
                    url.searchParams.set('page', '1');
                    loadPage(url);
                }, 1000);
            });

            categorySelect.addEventListener('change', () => {
                const url = new URL('/produits/', window.location.origin);
                const search = searchInput.value.trim();
                if (search) {
                    url.searchParams.set('q', search);
                }
                if (categorySelect.value) {
                    url.searchParams.set('categorie', categorySelect.value);
                }
                if (sortColumn) {
                    url.searchParams.set('sort', sortColumn);
                    url.searchParams.set('order', sortDirection);
                }
                url.searchParams.set('page', '1');
                loadPage(url);
            });

            document.addEventListener('keydown', (event) => {
                const header = event.target.closest('#produit-list [data-sort-column]');
                if (header && (event.key === 'Enter' || event.key === ' ')) {
                    event.preventDefault();
                    header.click();
                }
            });

            document.addEventListener('click', (event) => {
                const link = event.target.closest('#produit-list .pagination a');
                if (!link || link.origin !== window.location.origin) {
                    return;
                }

                event.preventDefault();
                loadPage(link.href);
            });

            document.addEventListener('submit', (event) => {
                if (event.target.matches('.delete-form') && !window.confirm('Confirmer la suppression de ce produit ?')) {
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