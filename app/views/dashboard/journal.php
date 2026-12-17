<?php
$listAudit    = $listAudit ?? [];
$listAction   = $listAction ?? [];
$listUser     = $listUser ?? [];
$filters      = $filters ?? [];
$total        = (int) ($total ?? 0);
$pageCourante = max(1, (int) ($pageCourante ?? 1));
$totalPages   = max(1, (int) ($totalPages ?? 1));

$fAction = $filters['action_id'] ?? null;
$fUser   = $filters['user'] ?? null;
$fDebut  = $filters['date_debut'] ?? null;
$fFin    = $filters['date_fin'] ?? null;

$pagePrecedente = max(1, $pageCourante - 1);
$pageSuivante   = min($totalPages, $pageCourante + 1);

$e = static fn(mixed $v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');

$paginationUrl = static function (int $page) use ($fAction, $fUser, $fDebut, $fFin): string {
    $query = ['page' => $page];
    if ($fAction !== null) { $query['action'] = $fAction; }
    if ($fUser !== null)   { $query['user'] = $fUser; }
    if ($fDebut !== null)  { $query['date_debut'] = $fDebut; }
    if ($fFin !== null)    { $query['date_fin'] = $fFin; }
    return '?' . http_build_query($query);
};

$formatValues = static function (?string $raw): string {
    if ($raw === null || trim($raw) === '') {
        return '';
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded)
        ? (string) json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        : $raw;
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal d'audit</title>
    <link rel="stylesheet" href="/assets/clients.css">
    <?php include __DIR__ . '/../partials/network-resilience.php'; ?>
</head>
<body>
    <div class="page-header">
        <div class="title-block">
            <h1>Journal d'audit</h1>
            <nav aria-label="Fil d’Ariane">
                <ol class="breadcrumb">
                    <li aria-current="page">Journal d'audit</li>
                </ol>
            </nav>
        </div>
    </div>

    <form id="audit-filters" class="filters" method="get" action="">
        <div class="filter-field">
            <label for="f-action">Action</label>
            <select id="f-action" name="action">
                <option value="">Toutes les actions</option>
                <?php foreach ($listAction as $a): ?>
                    <option value="<?= (int) $a['id'] ?>"<?= $fAction === (int) $a['id'] ? ' selected' : '' ?>>
                        <?= $e($a['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-field">
            <label for="f-user">Utilisateur</label>
            <select id="f-user" name="user">
                <option value="">Tous les utilisateurs</option>
                <option value="none"<?= $fUser === 'none' ? ' selected' : '' ?>>Système / non connecté</option>
                <?php foreach ($listUser as $u): ?>
                    <option value="<?= (int) $u['id'] ?>"<?= $fUser === (int) $u['id'] ? ' selected' : '' ?>>
                        <?= $e($u['username']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-field">
            <label for="f-debut">Du</label>
            <input id="f-debut" type="date" name="date_debut" value="<?= $e($fDebut) ?>">
        </div>

        <div class="filter-field">
            <label for="f-fin">Au</label>
            <input id="f-fin" type="date" name="date_fin" value="<?= $e($fFin) ?>">
        </div>

        <div class="filter-actions">
            <button class="btn btn-primary" type="submit">Filtrer</button>
            <a id="filters-reset" class="btn btn-secondary" href="?">Réinitialiser</a>
        </div>
    </form>

    <main id="audit-list" aria-live="polite">
    <?php if (!empty($listAudit)): ?>
        <p class="result-count"><?= $total ?> entrée<?= $total > 1 ? 's' : '' ?></p>
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Date</th>
                    <th scope="col">Action</th>
                    <th scope="col">Utilisateur</th>
                    <th scope="col">Table</th>
                    <th scope="col">Description</th>
                    <th scope="col">Valeurs</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listAudit as $row): ?>
                    <?php
                    $code = strtolower((string) ($row['action_code'] ?? 'autre'));
                    $old  = $formatValues($row['old_values'] ?? null);
                    $new  = $formatValues($row['new_values'] ?? null);
                    ?>
                    <tr>
                        <td><?= $e($row['id']) ?></td>
                        <td><?= $e($row['changed_at']) ?></td>
                        <td><span class="badge-action badge-<?= $e($code) ?>"><?= $e($row['action_libelle'] ?? 'Inconnue') ?></span></td>
                        <td>
                            <?php if ($row['changed_by'] === null): ?>
                                <em>Système / non connecté</em>
                            <?php else: ?>
                                <?= $e($row['username'] ?? ('#' . $row['changed_by'])) ?>
                            <?php endif; ?>
                        </td>
                        <td><?= $e($row['table_name'] ?? '—') ?></td>
                        <td><?= $e($row['description']) ?></td>
                        <td>
                            <?php if ($old !== '' || $new !== ''): ?>
                                <details>
                                    <summary>Voir</summary>
                                    <?php if ($old !== ''): ?>
                                        <strong>Avant</strong>
                                        <pre><?= $e($old) ?></pre>
                                    <?php endif; ?>
                                    <?php if ($new !== ''): ?>
                                        <strong>Après</strong>
                                        <pre><?= $e($new) ?></pre>
                                    <?php endif; ?>
                                </details>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <nav class="pagination" aria-label="Pagination du journal">
            <?php if ($pageCourante > 1): ?>
                <a href="<?= $e($paginationUrl($pagePrecedente)) ?>">Précédent</a>
            <?php else: ?>
                <span class="disabled">Précédent</span>
            <?php endif; ?>

            <span class="page-info">Page <?= $pageCourante ?> / <?= $totalPages ?></span>

            <?php if ($pageCourante < $totalPages): ?>
                <a href="<?= $e($paginationUrl($pageSuivante)) ?>">Suivant</a>
            <?php else: ?>
                <span class="disabled">Suivant</span>
            <?php endif; ?>
        </nav>
    <?php else: ?>
        <p class="empty">Aucune entrée ne correspond aux filtres sélectionnés.</p>
    <?php endif; ?>
    </main>

    <script nonce="<?= $e($csp_nonce ?? '') ?>">
        (() => {
            const list = document.getElementById('audit-list');
            const form = document.getElementById('audit-filters');
            const reset = document.getElementById('filters-reset');
            let activeRequest = 0;

            // URL de la page courante + filtres du formulaire (champs vides ignorés)
            const buildUrl = (page = '1') => {
                const url = new URL(window.location.pathname, window.location.origin);
                new FormData(form).forEach((value, key) => {
                    if (String(value).trim() !== '') {
                        url.searchParams.set(key, value);
                    }
                });
                url.searchParams.set('page', page);
                return url;
            };

            const loadPage = async (url, updateHistory = true) => {
                const requestId = ++activeRequest;
                list.setAttribute('aria-busy', 'true');

                try {
                    const response = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });

                    if (!response.ok) {
                        throw new Error(`Request failed: ${response.status}`);
                    }

                    const nextPage = new DOMParser().parseFromString(await response.text(), 'text/html');
                    const nextList = nextPage.getElementById('audit-list');
                    const nextForm = nextPage.getElementById('audit-filters');

                    if (!nextList || !nextForm) {
                        throw new Error('Journal introuvable dans la réponse.');
                    }

                    // Réponse périmée (une requête plus récente est en cours)
                    if (requestId !== activeRequest) {
                        return;
                    }

                    list.innerHTML = nextList.innerHTML;

                    // Resynchronise les champs (utile pour le bouton retour du navigateur)
                    Array.from(form.elements).forEach((field) => {
                        if (field.name) {
                            field.value = nextForm.elements[field.name]?.value ?? '';
                        }
                    });

                    if (updateHistory) {
                        history.pushState({}, '', url);
                    }
                    window.AnimalertNetwork?.clearNetworkError();
                } catch (error) {
                    if (requestId === activeRequest) {
                        if (window.AnimalertNetwork && window.AnimalertNetwork.isNetworkError(error)) {
                            window.AnimalertNetwork.showNetworkError(
                                'Impossible de charger le journal d’audit : la connexion réseau a échoué.',
                                list
                            );
                        } else {
                            window.location.assign(url);
                        }
                    }
                } finally {
                    if (requestId === activeRequest) {
                        list.removeAttribute('aria-busy');
                    }
                }
            };

            // Changement d'un filtre ou clic sur « Filtrer » : retour à la page 1
            form.addEventListener('change', () => loadPage(buildUrl()));
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                loadPage(buildUrl());
            });

            reset.addEventListener('click', (event) => {
                event.preventDefault();
                Array.from(form.elements).forEach((field) => {
                    if (field.name) {
                        field.value = '';
                    }
                });
                loadPage(buildUrl());
            });

            // Pagination en AJAX
            document.addEventListener('click', (event) => {
                const link = event.target.closest('#audit-list .pagination a');
                if (!link || link.origin !== window.location.origin) {
                    return;
                }
                event.preventDefault();
                loadPage(link.href);
            });

            window.addEventListener('popstate', () => {
                loadPage(window.location.href, false);
            });
        })();
    </script>
</body>
</html>