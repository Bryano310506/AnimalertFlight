<?php
/**
 * Variables fournies par DashboardController :
 * @var array $periode   code, debut, fin, nb_jours, libelle, choix
 * @var array $kpis      commandes_du_jour, chiffre_affaires, commandes_en_attente, commandes_periode
 * @var array $evolution granularite, labels, commandes, chiffre_affaires
 * @var array $statuts        labels, codes, values
 * @var array $controle       total_liste, somme_statuts, coherent
 * @var array $alertes_stock      liste des produits dont le stock atteint seuil_alerte
 * @var array $alertes_commandes  delai_jours, items des commandes en retard
 */

$devise = 'Ar'; // à adapter à la monnaie de la clinique

$e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$montant = static fn(float $v): string => number_format($v, 0, ',', ' ');
$json = static fn($v): string => json_encode($v, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_UNESCAPED_UNICODE);

$vueMensuelle = $evolution['granularite'] === 'mois';
$aDesDonnees = array_sum($evolution['commandes']) > 0;
$alertesStock = $alertes_stock ?? [];
$alertesCommandes = $alertes_commandes ?? ['delai_jours' => 0, 'items' => []];
$commandesEnRetard = $alertesCommandes['items'] ?? [];
$delaiRetardJours = (int) ($alertesCommandes['delai_jours'] ?? 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/dashboard.css">
    <?php include __DIR__ . '/../partials/network-resilience.php'; ?>
</head>
<body>
<main class="page">

    <header class="entete">
        <div>
            <h1>Tableau de bord</h1>
            <p class="sous-titre"><?= $e($periode['libelle']) ?> (<?= (int) $periode['nb_jours'] ?> jour<?= $periode['nb_jours'] > 1 ? 's' : '' ?>)</p>
        </div>

        <form class="periode" method="get" action="/dashboard" id="form-periode">
            <label>Période
                <select name="periode" id="select-periode">
                    <?php foreach ($periode['choix'] as $code => $libelle): ?>
                        <option value="<?= $e($code) ?>" <?= $code === $periode['code'] ? 'selected' : '' ?>><?= $e($libelle) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="champ-perso" <?= $periode['code'] === 'personnalise' ? '' : 'hidden' ?>>Du
                <input type="date" name="debut" value="<?= $e($periode['debut']) ?>">
            </label>
            <label class="champ-perso" <?= $periode['code'] === 'personnalise' ? '' : 'hidden' ?>>Au
                <input type="date" name="fin" value="<?= $e($periode['fin']) ?>">
            </label>
            <button type="submit">Afficher</button>
        </form>
    </header>

    <section class="kpis" aria-label="Indicateurs clés">
        <article class="kpi">
            <div class="nom">Commandes du jour</div>
            <div class="valeur"><?= (int) $kpis['commandes_du_jour'] ?></div>
            <div class="precision">Passées aujourd'hui, tous statuts</div>
        </article>

        <article class="kpi ca">
            <div class="nom">Chiffre d'affaires</div>
            <div class="valeur"><?= $montant($kpis['chiffre_affaires']) ?><small><?= $e($devise) ?></small></div>
            <div class="precision">Sur la période, commandes annulées exclues</div>
        </article>

        <article class="kpi attente">
            <div class="nom">Commandes en attente</div>
            <div class="valeur"><?= (int) $kpis['commandes_en_attente'] ?></div>
            <div class="precision">À traiter, toutes dates confondues</div>
        </article>

        <article class="kpi">
            <div class="nom">Commandes sur la période</div>
            <div class="valeur"><?= (int) $kpis['commandes_periode'] ?></div>
            <div class="precision">Tous statuts</div>
        </article>
    </section>

    <section class="alertes-stock <?= empty($alertesStock) ? 'aucune' : '' ?>" aria-label="Alertes de stock bas" role="region">
        <div class="alertes-entete">
            <?php if (!empty($alertesStock)): ?>
                <h2 class="alertes-titre critique">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                        <line x1="12" y1="9" x2="12" y2="13"/>
                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                    Alertes de stock bas (<?= count($alertesStock) ?> produit<?= count($alertesStock) > 1 ? 's' : '' ?>)
                </h2>
                <a class="lien-liste" href="/produits">Voir tous les produits</a>
            <?php else: ?>
                <h2 class="alertes-titre sain">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    Niveaux de stock conformes
                </h2>
                <span class="sous-titre">Aucun produit n'a atteint son seuil d'alerte.</span>
            <?php endif; ?>
        </div>

        <?php if (!empty($alertesStock)): ?>
            <ul class="alertes-liste">
                <?php foreach ($alertesStock as $alerte): ?>
                    <li class="alerte-item">
                        <div class="alerte-produit">
                            <span class="alertes-badge <?= $alerte['est_rupture'] ? 'rupture' : 'bas' ?>">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="12" y1="8" x2="12" y2="12"/>
                                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                                <?= $alerte['est_rupture'] ? 'Rupture de stock' : 'Stock bas' ?>
                            </span>
                            <strong><?= $e($alerte['nom']) ?></strong>
                            <?php if ($alerte['code'] !== ''): ?>
                                <span class="alerte-code"><?= $e($alerte['code']) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="alerte-infos">
                            <span>Stock restant : <strong><?= (int) $alerte['stock_actuel'] ?></strong></span>
                            <span>Seuil d'alerte : <strong><?= (int) $alerte['seuil_alerte'] ?></strong></span>
                            <a class="alerte-lien" href="/produits/<?= (int) $alerte['id'] ?>">Voir le produit</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="alertes-commandes <?= empty($commandesEnRetard) ? 'aucune' : '' ?>" aria-label="Alertes de commandes en retard" role="region">
        <div class="alertes-entete">
            <?php if (!empty($commandesEnRetard)): ?>
                <h2 class="alertes-titre retard">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    Commandes en retard (<?= count($commandesEnRetard) ?> commande<?= count($commandesEnRetard) > 1 ? 's' : '' ?><?= $delaiRetardJours > 0 ? ' &gt; ' . $delaiRetardJours . ' jours' : '' ?>)
                </h2>
                <a class="lien-liste" href="/commande">Voir toutes les commandes</a>
            <?php else: ?>
                <h2 class="alertes-titre sain">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    Aucune commande en retard
                </h2>
                <span class="sous-titre"><?= $delaiRetardJours > 0 ? 'Toutes les commandes ouvertes datent de ' . $delaiRetardJours . ' jours ou moins.' : 'Aucune commande ouverte dont la date est dépassée.' ?></span>
            <?php endif; ?>
        </div>

        <?php if (!empty($commandesEnRetard)): ?>
            <ul class="alertes-liste">
                <?php foreach ($commandesEnRetard as $cmd): ?>
                    <li class="alerte-item">
                        <div class="alerte-produit">
                            <span class="alertes-badge retard">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                En retard (<?= (int) $cmd['jours_ecoules'] ?> j)
                            </span>
                            <strong><?= $e($cmd['reference']) ?></strong>
                            <span class="alerte-code"><?= $e($cmd['statut_libelle']) ?></span>
                            <span><?= $e($cmd['nom_client']) ?></span>
                        </div>
                        <div class="alerte-infos">
                            <span>Date : <strong><?= $e($cmd['date_commande']) ?></strong></span>
                            <a class="alerte-lien" href="/commande/<?= (int) $cmd['id'] ?>">Voir la commande</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="grille">
        <article class="carte">
            <h2>Évolution des ventes</h2>
            <p class="legende">
                Chiffre d'affaires (courbe) et nombre de commandes (barres),
                <?= $vueMensuelle ? 'regroupés par mois' : 'jour par jour' ?>.
            </p>
            <?php if ($aDesDonnees): ?>
                <div class="zone-graphe"><canvas id="graphe-evolution" role="img" aria-label="Évolution du chiffre d'affaires et du nombre de commandes"></canvas></div>
            <?php else: ?>
                <div class="vide">Aucune commande sur cette période. <a href="/commande/create">Créer une commande</a></div>
            <?php endif; ?>
        </article>

        <article class="carte">
            <h2>Commandes par statut</h2>
            <p class="legende">Part de chaque statut sur la période.</p>
            <?php if (array_sum($statuts['values']) > 0): ?>
                <div class="zone-graphe petit"><canvas id="graphe-statuts" role="img" aria-label="Répartition des commandes par statut"></canvas></div>
            <?php else: ?>
                <div class="vide">Aucune commande à répartir.</div>
            <?php endif; ?>
        </article>
    </section>

    <section class="controle" aria-label="Contrôle de cohérence">
        <span class="pastille <?= $controle['coherent'] ? 'ok' : 'ko' ?>">
            <?= $controle['coherent'] ? 'Totaux cohérents' : 'Écart détecté' ?>
        </span>
        <span>
            <?= (int) $controle['total_liste'] ?> commande(s) sur la période
            = somme des statuts : <?= (int) $controle['somme_statuts'] ?>
        </span>
        <a class="lien-liste" href="/commande">Voir la liste des commandes</a>
    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
(function () {
    // Champs de dates visibles uniquement pour la période personnalisée
    var select = document.getElementById('select-periode');
    var champs = document.querySelectorAll('.champ-perso');
    select.addEventListener('change', function () {
        champs.forEach(function (c) { c.hidden = select.value !== 'personnalise'; });
    });

    if (typeof Chart === 'undefined') { return; }

    var devise = <?= $json($devise) ?>;
    var evolution = <?= $json($evolution) ?>;
    var statuts = <?= $json($statuts) ?>;

    var nombre = new Intl.NumberFormat('fr-FR');
    var couleurAccent = '#0d6b66';
    var couleurBarres = 'rgba(13, 107, 102, 0.22)';
    var couleurStatut = {
        EN_ATTENTE: '#b8731b',
        EN_COURS: '#2f6f9f',
        TERMINEE: '#0d6b66',
        ANNULEE: '#a33a2c',
        SANS_STATUT: '#8a9896'
    };

    Chart.defaults.font.family = '"Public Sans", system-ui, sans-serif';
    Chart.defaults.color = '#5b6b69';

    var canvasEvolution = document.getElementById('graphe-evolution');
    if (canvasEvolution) {
        new Chart(canvasEvolution, {
            type: 'bar', // type principal obligatoire pour un graphique mixte
            data: {
                labels: evolution.labels,
                datasets: [
                    {
                        type: 'line',
                        label: "Chiffre d'affaires (" + devise + ')',
                        data: evolution.chiffre_affaires,
                        yAxisID: 'yCA',
                        borderColor: couleurAccent,
                        backgroundColor: couleurAccent,
                        borderWidth: 2.5,
                        tension: 0.3,
                        pointRadius: evolution.labels.length > 45 ? 0 : 3,
                        order: 1
                    },
                    {
                        type: 'bar',
                        label: 'Commandes',
                        data: evolution.commandes,
                        yAxisID: 'yNb',
                        backgroundColor: couleurBarres,
                        borderRadius: 3,
                        order: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return ctx.dataset.yAxisID === 'yCA'
                                    ? ctx.dataset.label.split(' (')[0] + ' : ' + nombre.format(ctx.parsed.y) + ' ' + devise
                                    : 'Commandes : ' + ctx.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 12 } },
                    yCA: {
                        position: 'left',
                        beginAtZero: true,
                        title: { display: true, text: devise },
                        ticks: { callback: function (v) { return nombre.format(v); } }
                    },
                    yNb: {
                        position: 'right',
                        beginAtZero: true,
                        grid: { drawOnChartArea: false },
                        title: { display: true, text: 'Commandes' },
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }

    var canvasStatuts = document.getElementById('graphe-statuts');
    if (canvasStatuts) {
        new Chart(canvasStatuts, {
            type: 'doughnut',
            data: {
                labels: statuts.labels,
                datasets: [{
                    data: statuts.values,
                    backgroundColor: statuts.codes.map(function (c) { return couleurStatut[c] || '#8a9896'; }),
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                var total = ctx.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                                var pct = total ? Math.round(ctx.parsed * 100 / total) : 0;
                                return ctx.label + ' : ' + ctx.parsed + ' (' + pct + ' %)';
                            }
                        }
                    }
                }
            }
        });
    }
})();
</script>
</body>
</html>