<?php

namespace app\services;

use app\models\VoixModel;
use app\models\EtatModel;
use app\models\CandidatModel;
use Flight;

class VoixService {

    function getVotePercentages() {
        $voixModel = new VoixModel(Flight::db());
        $etatModel = new EtatModel(Flight::db());
        $candidatModel = new CandidatModel(Flight::db());

        $etats = $etatModel->getAll();
        $candidats = $candidatModel->getAll();
        $voix = $voixModel->getAll();

        $result = [];

        foreach ($etats as $etat) {
            $etatId = $etat['idEtat'];
            $totalVotes = 0;
            $etatVotes = [];

            foreach ($voix as $v) {
                if ($v['idEtat'] == $etatId) {
                    $totalVotes += $v['nbVoix'];
                    $etatVotes[$v['idCandidat']] = $v['nbVoix'];
                }
            }

            $row = [
                'idEtat' => $etatId,
                'nomEtat' => $etat['nom']
            ];

            foreach ($candidats as $index => $candidat) {
                $candidatId = $candidat['idCandidat'];
                $votes = isset($etatVotes[$candidatId]) ? $etatVotes[$candidatId] : 0;
                $percentage = $totalVotes > 0 ? ($votes / $totalVotes) * 100 : 0;

                $cleNom = "candidat" . ($index + 1); 
                $row[$cleNom] = round($percentage, 2);
            }

            $result[] = $row;
        }

        return $result;
    }

    function getGrandsElecteursParCandidat() {
        $voixModel = new VoixModel(Flight::db());
        $etatModel = new EtatModel(Flight::db());
        $candidatModel = new CandidatModel(Flight::db());

        $etats = $etatModel->getAll();
        $candidats = $candidatModel->getAll();
        $toutesLesVoix = $voixModel->getAll();

        $pointsParCandidat = [];
        foreach ($candidats as $c) {
            $pointsParCandidat[$c['idCandidat']] = [
                'nom' => $c['nom'],
                'totalGrandsElecteurs' => 0
            ];
        }

        foreach ($etats as $etat) {
            $idEtat = $etat['idEtat'];
            $nbPointsEtat = $etat['nbGrandElecteur'];

            $idGagnant = null;
            $maxVoix = -1;
            $estExAequo = false; // Flag pour détecter l'égalité

            // 1. Trouver le score maximum et détecter les doublons
            foreach ($toutesLesVoix as $v) {
                if ($v['idEtat'] == $idEtat) {
                    if ($v['nbVoix'] > $maxVoix) {
                        $maxVoix = $v['nbVoix'];
                        $idGagnant = $v['idCandidat'];
                        $estExAequo = false; // Nouveau record, donc plus d'égalité pour l'instant
                    } elseif ($v['nbVoix'] == $maxVoix && $maxVoix > 0) {
                        $estExAequo = true; // On a trouvé un autre candidat avec le même score max
                    }
                }
            }

            // 2. Attribution selon la règle : On n'attribue QUE s'il n'y a pas d'ex-æquo
            if ($idGagnant !== null && $maxVoix > 0 && !$estExAequo) {
                $pointsParCandidat[$idGagnant]['totalGrandsElecteurs'] += $nbPointsEtat;
            }
            // Si $estExAequo est vrai, personne ne reçoit les points de cet État.
        }

        return $pointsParCandidat;
    }

}

?>