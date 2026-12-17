<?php

namespace app\services;

use app\models\Commande;
use app\models\Produit;
use DateInterval;
use DateTimeImmutable;

/**
 * Logique du dashboard : choix de la période, granularité du graphique,
 * remplissage des créneaux vides, contrôle de cohérence des totaux
 * et calcul des alertes de stock bas.
 */
class DashboardService
{
    public const PERIODES = [
        'aujourdhui'   => "Aujourd'hui",
        '7j'           => '7 derniers jours',
        '30j'          => '30 derniers jours',
        'mois'         => 'Ce mois-ci',
        'annee'        => 'Cette année',
        'personnalise' => 'Personnalisée',
    ];

    private const PERIODE_PAR_DEFAUT = '30j';
    private const STATUT_EN_ATTENTE = 'EN_ATTENTE';
    private const STATUT_TERMINEE = 'TERMINEE';
    private const DELAI_RETARD_JOURS = 0;
    private const SEUIL_VUE_MENSUELLE = 92;

    private Commande $commandeModel;
    private ?Produit $produitModel;
    private ?MouvementStockService $mouvementStockService;
    private ?CommandeService $commandeService;

    public function __construct(
        Commande $commandeModel,
        ?Produit $produitModel = null,
        ?MouvementStockService $mouvementStockService = null,
        ?CommandeService $commandeService = null
    ) {
        $this->commandeModel = $commandeModel;
        $this->produitModel = $produitModel;
        $this->mouvementStockService = $mouvementStockService;
        $this->commandeService = $commandeService;
    }

    public function getDashboard(?string $periode, ?string $debut, ?string $fin): array
    {
        $aujourdhui = new DateTimeImmutable('today');
        [$periode, $dateDebut, $dateFin] = $this->resoudrePeriode($periode, $debut, $fin, $aujourdhui);

        $strDebut = $dateDebut->format('Y-m-d');
        $strFin = $dateFin->format('Y-m-d');
        $strJour = $aujourdhui->format('Y-m-d');

        $nbJours = (int) $dateDebut->diff($dateFin)->days + 1;
        $granularite = $nbJours > self::SEUIL_VUE_MENSUELLE ? 'mois' : 'jour';

        $nbPeriode = $this->commandeModel->countByPeriode($strDebut, $strFin);
        $statuts = $this->commandeModel->repartitionParStatut($strDebut, $strFin);
        $sommeStatuts = array_sum(array_map(static fn(array $s): int => (int) $s['total'], $statuts));

        return [
            'periode' => [
                'code'     => $periode,
                'debut'    => $strDebut,
                'fin'      => $strFin,
                'nb_jours' => $nbJours,
                'libelle'  => $this->libellePeriode($dateDebut, $dateFin),
                'choix'    => self::PERIODES,
            ],
            'kpis' => [
                'commandes_du_jour'    => $this->commandeModel->countByPeriode($strJour, $strJour),
                'chiffre_affaires'     => $this->commandeModel->chiffreAffairesPeriode($strDebut, $strFin),
                'commandes_en_attente' => $this->commandeModel->countByStatutLibelle(self::STATUT_EN_ATTENTE),
                'commandes_periode'    => $nbPeriode,
            ],
            'evolution' => $this->construireEvolution($dateDebut, $dateFin, $granularite),
            'statuts' => [
                'labels' => array_map(fn(array $s): string => $this->libelleStatut((string) $s['statut']), $statuts),
                'codes'  => array_map(static fn(array $s): string => strtoupper((string) $s['statut']), $statuts),
                'values' => array_map(static fn(array $s): int => (int) $s['total'], $statuts),
            ],
            // Même total que la liste /commande filtrée sur la période
            'controle' => [
                'total_liste'    => $nbPeriode,
                'somme_statuts'  => $sommeStatuts,
                'coherent'       => $nbPeriode === $sommeStatuts,
            ],
            'alertes_stock' => $this->construireAlertesStock(),
            'alertes_commandes' => $this->construireAlertesCommandesEnRetard($aujourdhui),
        ];
    }

    /**
     * Retourne les commandes non terminées/annulées dépassant DELAI_RETARD_JOURS.
     */
    private function construireAlertesCommandesEnRetard(DateTimeImmutable $aujourdhui): array
    {
        $dateLimite = $aujourdhui
            ->sub(new DateInterval('P' . self::DELAI_RETARD_JOURS . 'D'))
            ->format('Y-m-d');

        $commandes = $this->commandeModel->findEnRetard($dateLimite);
        $items = [];

        foreach ($commandes as $commande) {
            $dateCommandeStr = substr((string) $commande['date_commande'], 0, 10);
            $dateCommande = $this->parserDate($dateCommandeStr);
            $joursEcoules = $dateCommande !== null
                ? (int) $dateCommande->diff($aujourdhui)->days
                : self::DELAI_RETARD_JOURS;

            $items[] = [
                'id'             => (int) $commande['id'],
                'reference'      => (string) $commande['reference'],
                'nom_client'     => (string) $commande['nom_client'],
                'date_commande'  => $dateCommandeStr,
                'statut'         => strtoupper((string) $commande['statut']),
                'statut_libelle' => $this->libelleStatut((string) $commande['statut']),
                'jours_ecoules'  => $joursEcoules,
            ];
        }

        return [
            'delai_jours' => self::DELAI_RETARD_JOURS,
            'items'       => $items,
        ];
    }

    /**
     * Calcule pour chaque produit actif le stock restant (mouvements - commandes terminées)
     * et retient ceux dont le stock atteint ou passe sous le seuil d'alerte.
     */
    private function construireAlertesStock(): array
    {
        if (
            $this->produitModel === null ||
            $this->mouvementStockService === null ||
            $this->commandeService === null
        ) {
            return [];
        }

        $alertes = [];

        foreach ($this->produitModel->findAll() as $produit) {
            $idProduit = (int) $produit['id'];
            $seuilAlerte = (int) ($produit['seuil_alerte'] ?? 0);
            $stockMouvements = $this->mouvementStockService->getQuantiteStockRestant($idProduit);
            $quantiteCommandee = $this->commandeService->getQuantiteByProduitAndStatut($idProduit, self::STATUT_TERMINEE);
            $stockActuel = $stockMouvements - $quantiteCommandee;

            if ($stockActuel <= $seuilAlerte) {
                $alertes[] = [
                    'id'                 => $idProduit,
                    'code'               => (string) ($produit['code'] ?? ''),
                    'nom'                => (string) $produit['nom'],
                    'stock_mouvements'   => $stockMouvements,
                    'quantite_commandee' => $quantiteCommandee,
                    'stock_actuel'       => $stockActuel,
                    'seuil_alerte'       => $seuilAlerte,
                    'est_rupture'        => $stockActuel <= 0,
                ];
            }
        }

        usort($alertes, static function (array $a, array $b): int {
            if ($a['stock_actuel'] !== $b['stock_actuel']) {
                return $a['stock_actuel'] <=> $b['stock_actuel'];
            }

            return strcmp($a['nom'], $b['nom']);
        });

        return $alertes;
    }

    /**
     * @return array{0: string, 1: DateTimeImmutable, 2: DateTimeImmutable}
     */
    private function resoudrePeriode(
        ?string $periode,
        ?string $debut,
        ?string $fin,
        DateTimeImmutable $aujourdhui
    ): array {
        if ($periode === null || !array_key_exists($periode, self::PERIODES)) {
            $periode = self::PERIODE_PAR_DEFAUT;
        }

        switch ($periode) {
            case 'aujourdhui':
                return [$periode, $aujourdhui, $aujourdhui];
            case '7j':
                return [$periode, $aujourdhui->sub(new DateInterval('P6D')), $aujourdhui];
            case 'mois':
                return [$periode, $aujourdhui->modify('first day of this month'), $aujourdhui];
            case 'annee':
                return [$periode, $aujourdhui->setDate((int) $aujourdhui->format('Y'), 1, 1), $aujourdhui];
            case 'personnalise':
                $d = $this->parserDate($debut);
                $f = $this->parserDate($fin);
                if ($d === null || $f === null) {
                    // Dates invalides : retour à la période par défaut
                    return $this->resoudrePeriode(self::PERIODE_PAR_DEFAUT, null, null, $aujourdhui);
                }
                if ($d > $f) {
                    [$d, $f] = [$f, $d];
                }
                return [$periode, $d, $f];
            case '30j':
            default:
                return ['30j', $aujourdhui->sub(new DateInterval('P29D')), $aujourdhui];
        }
    }

    private function parserDate(?string $valeur): ?DateTimeImmutable
    {
        if ($valeur === null || $valeur === '') {
            return null;
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $valeur);

        return ($date !== false && $date->format('Y-m-d') === $valeur) ? $date : null;
    }

    /**
     * Complète les jours/mois sans commande avec des zéros pour que
     * la courbe soit continue et fidèle.
     */
    private function construireEvolution(
        DateTimeImmutable $debut,
        DateTimeImmutable $fin,
        string $granularite
    ): array {
        $lignes = $this->commandeModel->evolutionParCreneau(
            $debut->format('Y-m-d'),
            $fin->format('Y-m-d'),
            $granularite
        );

        $parCreneau = [];
        foreach ($lignes as $ligne) {
            $parCreneau[$ligne['creneau']] = $ligne;
        }

        $parMois = $granularite === 'mois';
        $formatCle = $parMois ? 'Y-m' : 'Y-m-d';
        $formatLabel = $parMois ? 'm/Y' : 'd/m';
        $pas = new DateInterval($parMois ? 'P1M' : 'P1D');

        $curseur = $parMois ? $debut->modify('first day of this month') : $debut;
        $limite = $parMois ? $fin->modify('first day of this month') : $fin;

        $labels = [];
        $commandes = [];
        $chiffreAffaires = [];

        while ($curseur <= $limite) {
            $cle = $curseur->format($formatCle);
            $labels[] = $curseur->format($formatLabel);
            $commandes[] = (int) ($parCreneau[$cle]['nb_commandes'] ?? 0);
            $chiffreAffaires[] = (float) ($parCreneau[$cle]['chiffre_affaires'] ?? 0);
            $curseur = $curseur->add($pas);
        }

        return [
            'granularite'      => $granularite,
            'labels'           => $labels,
            'commandes'        => $commandes,
            'chiffre_affaires' => $chiffreAffaires,
        ];
    }

    private function libellePeriode(DateTimeImmutable $debut, DateTimeImmutable $fin): string
    {
        if ($debut == $fin) {
            return 'Le ' . $debut->format('d/m/Y');
        }

        return 'Du ' . $debut->format('d/m/Y') . ' au ' . $fin->format('d/m/Y');
    }

    private function libelleStatut(string $code): string
    {
        return ucfirst(strtolower(str_replace('_', ' ', $code)));
    }
}