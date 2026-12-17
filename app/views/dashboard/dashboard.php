<?php
/**
 * Variables fournies par DashboardController :
 * @var array $periode
 * @var array $kpis
 * @var array $evolution
 * @var array $statuts
 * @var array $controle
 */

$devise = 'Ar';

$e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$montant = static fn(float $v): string => number_format($v, 0, ',', ' ');
$json = static fn($v): string => json_encode($v, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_UNESCAPED_UNICODE);

$vueMensuelle = $evolution['granularite'] === 'mois';
$aDesDonnees = array_sum($evolution['commandes']) > 0;

// Détection de la langue active
$langue = Flight::t('language') === 'Language' ? 'en' : 'fr';
?>
<!DOCTYPE html>
<html lang="<?= $langue ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Flight::t('dashboard') ?></title>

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

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--fond);
            color: var(--encre);
            font-family: "Public Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
            line-height: 1.5;
        }

        .page {
            max-width: 1180px;
            margin: 0 auto;
            padding: 28px 20px 56px;
        }

        h1 {
            font-size: 1.6rem;
            margin: 0;
            letter-spacing: -0.01em;
        }

        h2 {
            font-size: 1.05rem;
            margin: 0 0 4px;
        }

        .sous-titre {
            color: var(--encre-douce);
            margin: 2px 0 0;
            font-size: .95rem;
        }

        .entete {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 22px;
        }

        .periode {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: flex-end;
            background: var(--surface);
            border: 1px solid var(--trait);
            border-radius: var(--rayon);
            padding: 10px 12px;
        }

        .periode label {
            display: flex;
            flex-direction: column;
            font-size: .82rem;
            color: var(--encre-douce);
            gap: 3px;
        }

        .periode select,
        .periode input[type=date] {
            font: inherit;
            color: var(--encre);
            background: #fff;
            border: 1px solid var(--trait);
            border-radius: 6px;
            padding: 7px 9px;
            min-height: 38px;
        }

        .periode button {
            font: inherit;
            font-weight: 600;
            color: #fff;
            background: var(--accent);
            border: 0;
            border-radius: 6px;
            padding: 0 18px;
            min-height: 38px;
            cursor: pointer;
        }

        .periode button:hover {
            background: #0a5753;
        }

        .periode [hidden] {
            display: none;
        }

        :focus-visible {
            outline: 3px solid #f0b44c;
            outline-offset: 2px;
        }

        .kpis {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }

        .kpi {
            background: var(--surface);
            border: 1px solid var(--trait);
            border-radius: var(--rayon);
            padding: 16px 18px;
        }

        .kpi .nom {
            color: var(--encre-douce);
            font-size: .88rem;
        }

        .kpi .valeur {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin: 2px 0;
            font-variant-numeric: tabular-nums;
        }

        .kpi .valeur small {
            font-size: .95rem;
            font-weight: 500;
            color: var(--encre-douce);
            margin-left: 4px;
        }

        .kpi .precision {
            font-size: .8rem;
            color: var(--encre-douce);
        }

        .kpi.attente .valeur {
            color: var(--attente);
        }

        .grille {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 14px;
        }

        .carte {
            background: var(--surface);
            border: 1px solid var(--trait);
            border-radius: var(--rayon);
            padding: 18px;
        }

        .carte .legende {
            color: var(--encre-douce);
            font-size: .85rem;
            margin: 0 0 12px;
        }

        .zone-graphe {
            position: relative;
            height: 340px;
        }

        .zone-graphe.petit {
            height: 260px;
        }

        .vide {
            color: var(--encre-douce);
            padding: 60px 10px;
            text-align: center;
        }

        .vide a {
            color: var(--accent);
            font-weight: 600;
        }

        .controle {
            margin-top: 14px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px 18px;
            align-items: center;
            font-size: .9rem;
        }

        .controle .pastille {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 999px;
            font-weight: 600;
            font-size: .82rem;
        }

        .ok {
            background: var(--accent-pale);
            color: var(--accent);
        }

        .ko {
            background: #f4d9d4;
            color: var(--alerte);
        }

        .lien-liste {
            color: var(--accent);
            font-weight: 600;
        }

        @media (max-width: 900px) {
            .kpis {
                grid-template-columns: repeat(2, 1fr);
            }

            .grille {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .kpis {
                grid-template-columns: 1fr;
            }

            .periode {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<main class="page">

    <header class="entete">
        <div>
            <h1><?= Flight::t('dashboard') ?></h1>

            <p class="sous-titre">
                <?= $e($periode['libelle']) ?>
                (<?= (int) $periode['nb_jours'] ?>
                <?= $langue === 'en' ? 'days' : 'jours' ?>)
            </p>
        </div>

        <form class="periode" method="get" action="/dashboard" id="form-periode">

            <label>
                <?= Flight::t('dashboard_period') ?>

                <select name="periode" id="select-periode">
                    <?php foreach ($periode['choix'] as $code => $libelle): ?>
                        <option
                            value="<?= $e($code) ?>"
                            <?= $code === $periode['code'] ? 'selected' : '' ?>
                        >
                            <?= $e($libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="champ-perso" <?= $periode['code'] === 'personnalise' ? '' : 'hidden' ?>>
                <?= Flight::t('from') ?>

                <input type="date" name="debut" value="<?= $e($periode['debut']) ?>">
            </label>

            <label class="champ-perso" <?= $periode['code'] === 'personnalise' ? '' : 'hidden' ?>>
                <?= Flight::t('to') ?>

                <input type="date" name="fin" value="<?= $e($periode['fin']) ?>">
            </label>

            <button type="submit">
                <?= Flight::t('show') ?>
            </button>
        </form>
    </header>

    <section class="kpis" aria-label="<?= Flight::t('key_indicators') ?>">

        <article class="kpi">
            <div class="nom"><?= Flight::t('orders_today') ?></div>

            <div class="valeur">
                <?= (int) $kpis['commandes_du_jour'] ?>
            </div>

            <div class="precision">
                <?= Flight::t('placed_today_all_statuses') ?>
            </div>
        </article>

        <article class="kpi ca">
            <div class="nom"><?= Flight::t('revenue') ?></div>

            <div class="valeur">
                <?= $montant($kpis['chiffre_affaires']) ?>
                <small><?= $e($devise) ?></small>
            </div>

            <div class="precision">
                <?= Flight::t('period_excluding_cancelled') ?>
            </div>
        </article>

        <article class="kpi attente">
            <div class="nom"><?= Flight::t('orders_pending') ?></div>

            <div class="valeur">
                <?= (int) $kpis['commandes_en_attente'] ?>
            </div>

            <div class="precision">
                <?= Flight::t('to_process_all_dates') ?>
            </div>
        </article>

        <article class="kpi">
            <div class="nom"><?= Flight::t('orders_period') ?></div>

            <div class="valeur">
                <?= (int) $kpis['commandes_periode'] ?>
            </div>

            <div class="precision">
                <?= Flight::t('all_statuses') ?>
            </div>
        </article>

    </section>

    <section class="grille">

        <article class="carte">

            <h2><?= Flight::t('sales_evolution') ?></h2>

            <p class="legende">
                <?= Flight::t('revenue_curve_orders_bars') ?>,
                <?= $vueMensuelle
                    ? Flight::t('grouped_by_month')
                    : Flight::t('day_by_day') ?>.
            </p>

            <?php if ($aDesDonnees): ?>

                <div class="zone-graphe">
                    <canvas
                        id="graphe-evolution"
                        role="img"
                        aria-label="<?= Flight::t('revenue_and_orders_chart') ?>"
                    ></canvas>
                </div>

            <?php else: ?>

                <div class="vide">
                    <?= Flight::t('no_orders_period') ?>

                    <a href="/commande/create">
                        <?= Flight::t('create_order') ?>
                    </a>
                </div>

            <?php endif; ?>

        </article>

        <article class="carte">

            <h2><?= Flight::t('orders_by_status') ?></h2>

            <p class="legende">
                <?= Flight::t('status_share_period') ?>
            </p>

            <?php if (array_sum($statuts['values']) > 0): ?>

                <div class="zone-graphe petit">
                    <canvas
                        id="graphe-statuts"
                        role="img"
                        aria-label="<?= Flight::t('orders_distribution_chart') ?>"
                    ></canvas>
                </div>

            <?php else: ?>

                <div class="vide">
                    <?= Flight::t('no_orders_to_distribute') ?>
                </div>

            <?php endif; ?>

        </article>

    </section>

    <section class="controle" aria-label="<?= Flight::t('consistency_check') ?>">

        <span class="pastille <?= $controle['coherent'] ? 'ok' : 'ko' ?>">

            <?= $controle['coherent']
                ? Flight::t('consistent_totals')
                : Flight::t('difference_detected') ?>

        </span>

        <span>
            <?= (int) $controle['total_liste'] ?>
            <?= Flight::t('orders_period_total') ?>

            = <?= Flight::t('status_sum') ?> :

            <?= (int) $controle['somme_statuts'] ?>
        </span>

        <a class="lien-liste" href="/commande">
            <?= Flight::t('view_orders_list') ?>
        </a>

    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
(function () {

    // Affichage des champs de dates pour une période personnalisée
    var select = document.getElementById('select-periode');
    var champs = document.querySelectorAll('.champ-perso');

    select.addEventListener('change', function () {
        champs.forEach(function (c) {
            c.hidden = select.value !== 'personnalise';
        });
    });

    if (typeof Chart === 'undefined') {
        return;
    }

    var devise = <?= $json($devise) ?>;
    var evolution = <?= $json($evolution) ?>;
    var statuts = <?= $json($statuts) ?>;

    var nombre = new Intl.NumberFormat(<?= $json($langue === 'en' ? 'en-US' : 'fr-FR') ?>);

    var couleurAccent = '#0d6b66';
    var couleurBarres = 'rgba(13, 107, 102, 0.22)';

    var couleurStatut = {
        EN_ATTENTE: '#b8731b',
        EN_COURS: '#2f6f9f',
        TERMINEE: '#0d6b66',
        ANNULEE: '#a33a2c',
        SANS_STATUT: '#8a9896'
    };

    var texteCommandes = <?= $json(Flight::t('orders_label')) ?>;
    var texteChiffreAffaires = <?= $json(Flight::t('revenue_label')) ?>;

    Chart.defaults.font.family = '"Public Sans", system-ui, sans-serif';
    Chart.defaults.color = '#5b6b69';

    // Graphique de l'évolution des ventes
    var canvasEvolution = document.getElementById('graphe-evolution');

    if (canvasEvolution) {

        new Chart(canvasEvolution, {
            type: 'bar',

            data: {
                labels: evolution.labels,

                datasets: [
                    {
                        type: 'line',

                        label: texteChiffreAffaires + ' (' + devise + ')',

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

                        label: texteCommandes,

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

                interaction: {
                    mode: 'index',
                    intersect: false
                },

                plugins: {
                    legend: {
                        position: 'bottom'
                    },

                    tooltip: {
                        callbacks: {
                            label: function (ctx) {

                                return ctx.dataset.yAxisID === 'yCA'

                                    ? ctx.dataset.label.split(' (')[0]
                                        + ' : '
                                        + nombre.format(ctx.parsed.y)
                                        + ' '
                                        + devise

                                    : texteCommandes + ' : ' + ctx.parsed.y;
                            }
                        }
                    }
                },

                scales: {

                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            maxRotation: 0,
                            autoSkip: true,
                            maxTicksLimit: 12
                        }
                    },

                    yCA: {
                        position: 'left',
                        beginAtZero: true,

                        title: {
                            display: true,
                            text: devise
                        },

                        ticks: {
                            callback: function (v) {
                                return nombre.format(v);
                            }
                        }
                    },

                    yNb: {
                        position: 'right',
                        beginAtZero: true,

                        grid: {
                            drawOnChartArea: false
                        },

                        title: {
                            display: true,
                            text: texteCommandes
                        },

                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }

    // Graphique de répartition des commandes par statut
    var canvasStatuts = document.getElementById('graphe-statuts');

    if (canvasStatuts) {

        new Chart(canvasStatuts, {
            type: 'doughnut',

            data: {
                labels: statuts.labels,

                datasets: [{
                    data: statuts.values,

                    backgroundColor: statuts.codes.map(function (c) {
                        return couleurStatut[c] || '#8a9896';
                    }),

                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                cutout: '62%',

                plugins: {
                    legend: {
                        position: 'bottom'
                    },

                    tooltip: {
                        callbacks: {
                            label: function (ctx) {

                                var total = ctx.dataset.data.reduce(
                                    function (a, b) {
                                        return a + b;
                                    },
                                    0
                                );

                                var pct = total
                                    ? Math.round(ctx.parsed * 100 / total)
                                    : 0;

                                return ctx.label
                                    + ' : '
                                    + ctx.parsed
                                    + ' ('
                                    + pct
                                    + ' %)';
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