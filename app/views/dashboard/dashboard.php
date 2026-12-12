<?php
/**
 * Variables fournies par DashboardController :
 * @var array $periode   code, debut, fin, nb_jours, libelle, choix
 * @var array $kpis      commandes_du_jour, chiffre_affaires, commandes_en_attente, commandes_periode
 * @var array $evolution granularite, labels, commandes, chiffre_affaires
 * @var array $statuts   labels, codes, values
 * @var array $controle  total_liste, somme_statuts, coherent
 */

$devise = 'Ar'; // à adapter à la monnaie de la clinique

$e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$montant = static fn(float $v): string => number_format($v, 0, ',', ' ');
$json = static fn($v): string => json_encode($v, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_UNESCAPED_UNICODE);

$vueMensuelle = $evolution['granularite'] === 'mois';
$aDesDonnees = array_sum($evolution['commandes']) > 0;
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
    <style>
        :root {
            --fond: #eef2ef;
            --surface: #ffffff;
            --encre: #1d2b2a;
            --encre-douce: #5b6b69;
            --trait: #d5dfdb;
            --accent: #0d6b66;
            --accent-pale: #d7ebe8;
            --attente: #b8731b;
            --attente-pale: #f6e8d2;
            --alerte: #a33a2c;
            --rayon: 10px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--fond);
            color: var(--encre);
            font-family: "Public Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
            line-height: 1.5;
        }
        .page { max-width: 1180px; margin: 0 auto; padding: 28px 20px 56px; }
        h1 { font-size: 1.6rem; margin: 0; letter-spacing: -0.01em; }
        h2 { font-size: 1.05rem; margin: 0 0 4px; }
        .sous-titre { color: var(--encre-douce); margin: 2px 0 0; font-size: .95rem; }

        .entete {
            display: flex; flex-wrap: wrap; gap: 16px;
            justify-content: space-between; align-items: flex-end;
            margin-bottom: 22px;
        }

        /* Sélecteur de période */
        .periode {
            display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end;
            background: var(--surface); border: 1px solid var(--trait);
            border-radius: var(--rayon); padding: 10px 12px;
        }
        .periode label { display: flex; flex-direction: column; font-size: .82rem; color: var(--encre-douce); gap: 3px; }
        .periode select, .periode input[type=date] {
            font: inherit; color: var(--encre); background: #fff;
            border: 1px solid var(--trait); border-radius: 6px; padding: 7px 9px; min-height: 38px;
        }
        .periode button {
            font: inherit; font-weight: 600; color: #fff; background: var(--accent);
            border: 0; border-radius: 6px; padding: 0 18px; min-height: 38px; cursor: pointer;
        }
        .periode button:hover { background: #0a5753; }
        .periode [hidden] { display: none; }
        :focus-visible { outline: 3px solid #f0b44c; outline-offset: 2px; }

        /* KPI */
        .kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }
        .kpi {
            background: var(--surface); border: 1px solid var(--trait);
            border-radius: var(--rayon); padding: 16px 18px;
        }
        .kpi .nom { color: var(--encre-douce); font-size: .88rem; }
        .kpi .valeur { font-size: 1.9rem; font-weight: 700; letter-spacing: -0.02em; margin: 2px 0; font-variant-numeric: tabular-nums; }
        .kpi .valeur small { font-size: .95rem; font-weight: 500; color: var(--encre-douce); margin-left: 4px; }
        .kpi .precision { font-size: .8rem; color: var(--encre-douce); }
        .kpi.attente .valeur { color: var(--attente); }

        /* Graphiques */
        .grille { display: grid; grid-template-columns: 2fr 1fr; gap: 14px; }
        .carte {
            background: var(--surface); border: 1px solid var(--trait);
            border-radius: var(--rayon); padding: 18px;
        }
        .carte .legende { color: var(--encre-douce); font-size: .85rem; margin: 0 0 12px; }
        .zone-graphe { position: relative; height: 340px; }
        .zone-graphe.petit { height: 260px; }
        .vide { color: var(--encre-douce); padding: 60px 10px; text-align: center; }
        .vide a { color: var(--accent); font-weight: 600; }

        /* Contrôle de cohérence */
        .controle { margin-top: 14px; display: flex; flex-wrap: wrap; gap: 8px 18px; align-items: center; font-size: .9rem; }
        .controle .pastille {
            display: inline-block; padding: 2px 10px; border-radius: 999px; font-weight: 600; font-size: .82rem;
        }
        .ok { background: var(--accent-pale); color: var(--accent); }
        .ko { background: #f4d9d4; color: var(--alerte); }
        .lien-liste { color: var(--accent); font-weight: 600; }

        @media (max-width: 900px) {
            .kpis { grid-template-columns: repeat(2, 1fr); }
            .grille { grid-template-columns: 1fr; }
        }
        @media (max-width: 480px) {
            .kpis { grid-template-columns: 1fr; }
            .periode { width: 100%; }
        }
    </style>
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