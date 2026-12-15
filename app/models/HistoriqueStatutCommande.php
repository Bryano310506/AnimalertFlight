<?php

namespace app\models;

use PDO;

class HistoriqueStatutCommande
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(
        int $idCommande,
        ?int $ancienIdStatut,
        int $nouveauIdStatut,
        ?int $idUtilisateur
    ): int {
        $sql = 'INSERT INTO historique_statut_commande (
                    id_commande,
                    ancien_id_statut,
                    nouveau_id_statut,
                    id_utilisateur
                ) VALUES (?, ?, ?, ?)';

        $statement = $this->db->prepare($sql);

        $statement->execute([
            $idCommande,
            $ancienIdStatut,
            $nouveauIdStatut,
            $idUtilisateur
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findByCommande(int $idCommande): array
    {
        $sql = 'SELECT
                    h.id,
                    h.id_commande,
                    h.date_changement,
                    ancien.libelle AS ancien_statut,
                    nouveau.libelle AS nouveau_statut,
                    u.username AS utilisateur
                FROM historique_statut_commande h
                LEFT JOIN statut_commande ancien
                    ON ancien.id = h.ancien_id_statut
                INNER JOIN statut_commande nouveau
                    ON nouveau.id = h.nouveau_id_statut
                LEFT JOIN utilisateur u
                    ON u.id = h.id_utilisateur
                WHERE h.id_commande = ?
                ORDER BY h.date_changement ASC, h.id ASC';

        $statement = $this->db->prepare($sql);
        $statement->execute([$idCommande]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}