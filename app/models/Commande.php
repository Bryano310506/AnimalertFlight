<?php

namespace app\models;

use PDO;
use InvalidArgumentException;

class Commande
{
    protected const TABLE_NAME = 'commande';

    protected const COLUMNS = [
        'reference',
        'id_client',
        'id_gestionnaire',
        'id_statut',
        'remarques',
        'date_commande'
    ];

    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findAll(): array
    {
        $sql = 'SELECT
                    c.*,
                    cl.nom AS nom_client,
                    u.username AS nom_gestionnaire,
                    sc.libelle AS statut
                FROM commande c
                INNER JOIN client cl ON cl.id = c.id_client
                LEFT JOIN gestionnaire g ON g.id = c.id_gestionnaire
                LEFT JOIN utilisateur u ON u.id = g.id_utilisateur
                LEFT JOIN statut_commande sc ON sc.id = c.id_statut
                WHERE c.deleted_at IS NULL
                ORDER BY c.date_commande DESC';

        $statement = $this->db->prepare($sql);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): array|false
    {
        $sql = 'SELECT *
                FROM commande
                WHERE id = ? AND deleted_at IS NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute([$id]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function findDetailsById(int $id): ?array
    {
        $sql = 'SELECT
                    c.id,
                    c.reference,
                    c.date_commande,
                    c.remarques,
                    c.id_gestionnaire,
                    cl.id AS id_client,
                    cl.nom AS nom_client,
                    cl.email AS email_client,
                    u.username AS nom_gestionnaire,
                    sc.libelle AS statut
                FROM commande c
                INNER JOIN client cl ON cl.id = c.id_client
                LEFT JOIN gestionnaire g ON g.id = c.id_gestionnaire
                LEFT JOIN utilisateur u ON u.id = g.id_utilisateur
                LEFT JOIN statut_commande sc ON sc.id = c.id_statut
                WHERE c.id = ? AND c.deleted_at IS NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute([$id]);

        $commande = $statement->fetch(PDO::FETCH_ASSOC);

        return $commande === false ? null : $commande;
    }

    public function save(array $data): int
    {
        $data = $this->validateData($data);

        $columns = array_keys($data);
        $placeholders = implode(', ', array_fill(0, count($columns), '?'));

        $sql = 'INSERT INTO ' . self::TABLE_NAME .
            ' (' . implode(', ', $columns) . ') VALUES (' . $placeholders . ')';

        $statement = $this->db->prepare($sql);
        $statement->execute(array_values($data));

        return (int) $this->db->lastInsertId();
    }

    public function transaction(callable $callback)
    {
        $this->db->beginTransaction();

        try {
            $result = $callback();
            $this->db->commit();

            return $result;
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $exception;
        }
    }

    public function update(int $id, array $data): int
    {
        $data = $this->validateData($data);

        $assignments = [];

        foreach (array_keys($data) as $column) {
            $assignments[] = $column . ' = ?';
        }

        $values = array_values($data);
        $values[] = $id;

        $sql = 'UPDATE ' . self::TABLE_NAME .
            ' SET ' . implode(', ', $assignments) .
            ' WHERE id = ? AND deleted_at IS NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute($values);

        return $statement->rowCount();
    }

    public function softDelete(int $id): int
    {
        $sql = 'UPDATE commande
                SET deleted_at = CURRENT_TIMESTAMP
                WHERE id = ? AND deleted_at IS NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute([$id]);

        return $statement->rowCount();
    }

    public function delete(int $id): int
    {
        $sql = 'DELETE FROM commande WHERE id = ?';

        $statement = $this->db->prepare($sql);
        $statement->execute([$id]);

        return $statement->rowCount();
    }

    private function validateData(array $data): array
    {
        $invalidColumns = array_diff(
            array_keys($data),
            self::COLUMNS
        );

        if ($invalidColumns !== []) {
            throw new InvalidArgumentException(
                'Colonne(s) inconnue(s) : ' . implode(', ', $invalidColumns)
            );
        }

        if ($data === []) {
            throw new InvalidArgumentException(
                'Au moins une valeur est obligatoire.'
            );
        }

        return $data;
    }

    public function findGestionnaireIdByUtilisateurId(int $idUtilisateur): ?int
    {
        $sql = 'SELECT id FROM gestionnaire WHERE id_utilisateur = ?';

        $statement = $this->db->prepare($sql);
        $statement->execute([$idUtilisateur]);

        $id = $statement->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    public function findStatutIdByLibelle(string $libelle): ?int
    {
        $sql = 'SELECT id
                FROM statut_commande
                WHERE UPPER(libelle) = UPPER(?)
                LIMIT 1';

        $statement = $this->db->prepare($sql);
        $statement->execute([$libelle]);

        $id = $statement->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    public function existeReference(string $reference): bool
    {
        $sql = 'SELECT COUNT(*) FROM commande WHERE reference = ?';

        $statement = $this->db->prepare($sql);
        $statement->execute([$reference]);

        return (int) $statement->fetchColumn() > 0;
    }

    public function existeClient(int $idClient): bool
    {
        $sql = 'SELECT COUNT(*) FROM client WHERE id = ?';

        $statement = $this->db->prepare($sql);
        $statement->execute([$idClient]);

        return (int) $statement->fetchColumn() > 0;
    }

    public function existeGestionnaire(int $idGestionnaire): bool
    {
        $sql = 'SELECT COUNT(*) FROM gestionnaire WHERE id = ?';

        $statement = $this->db->prepare($sql);
        $statement->execute([$idGestionnaire]);

        return (int) $statement->fetchColumn() > 0;
    }

    private const EST_ANNULEE = "UPPER(COALESCE(sc.libelle, '')) = 'ANNULEE'";

    public function countByPeriode(string $debut, string $fin): int
    {
        $sql = 'SELECT COUNT(*)
                FROM commande c
                WHERE date(c.date_commande) BETWEEN ? AND ? AND c.deleted_at IS NULL';
 
        $statement = $this->db->prepare($sql);
        $statement->execute([$debut, $fin]);
 
        return (int) $statement->fetchColumn();
    }
 
    public function countByStatutLibelle(string $libelle): int
    {
        $sql = 'SELECT COUNT(*)
                FROM commande c
                INNER JOIN statut_commande sc ON sc.id = c.id_statut
                WHERE UPPER(sc.libelle) = UPPER(?) AND c.deleted_at IS NULL';
 
        $statement = $this->db->prepare($sql);
        $statement->execute([$libelle]);
 
        return (int) $statement->fetchColumn();
    }

    public function findByProduitAndStatut(int $idProduit, string $statutLibelle = 'TERMINEE'): array
    {
        $sql = 'SELECT
                    c.*,
                    sc.libelle AS statut,
                    l.id_produit,
                    l.quantite,
                    l.prix_unitaire
                FROM commande c
                INNER JOIN commande_ligne l
                    ON l.id_commande = c.id
                    AND l.deleted_at IS NULL
                INNER JOIN statut_commande sc ON sc.id = c.id_statut
                WHERE l.id_produit = ?
                  AND UPPER(sc.libelle) = UPPER(?)
                  AND c.deleted_at IS NULL
                ORDER BY c.date_commande DESC, c.id DESC';

        $statement = $this->db->prepare($sql);
        $statement->execute([$idProduit, $statutLibelle]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
 
    public function chiffreAffairesPeriode(string $debut, string $fin): float
    {
        $sql = 'SELECT COALESCE(SUM(l.quantite * l.prix_unitaire), 0)
        FROM commande c
        INNER JOIN commande_ligne l
            ON l.id_commande = c.id
            AND l.deleted_at IS NULL
        LEFT JOIN statut_commande sc ON sc.id = c.id_statut
        WHERE date(c.date_commande) BETWEEN ? AND ?
          AND c.deleted_at IS NULL
          AND NOT ' . self::EST_ANNULEE;
 
        $statement = $this->db->prepare($sql);
        $statement->execute([$debut, $fin]);
 
        return (float) $statement->fetchColumn();
    }
 
    public function evolutionParCreneau(string $debut, string $fin, string $granularite): array
    {
        $format = $granularite === 'mois' ? '%Y-%m' : '%Y-%m-%d';
 
        $sql = "SELECT
            strftime('$format', c.date_commande) AS creneau,
            COUNT(DISTINCT c.id) AS nb_commandes,
            COALESCE(SUM(
                CASE WHEN " . self::EST_ANNULEE . "
                     THEN 0
                     ELSE l.quantite * l.prix_unitaire
                END
            ), 0) AS chiffre_affaires
        FROM commande c
        LEFT JOIN commande_ligne l
            ON l.id_commande = c.id
            AND l.deleted_at IS NULL
        LEFT JOIN statut_commande sc ON sc.id = c.id_statut
        WHERE date(c.date_commande) BETWEEN ? AND ?
          AND c.deleted_at IS NULL
        GROUP BY creneau
        ORDER BY creneau ASC";

        $statement = $this->db->prepare($sql);
        $statement->execute([$debut, $fin]);
 
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
 
    public function repartitionParStatut(string $debut, string $fin): array
    {
        $sql = "SELECT
                    COALESCE(sc.libelle, 'SANS_STATUT') AS statut,
                    COUNT(*) AS total
                FROM commande c
                LEFT JOIN statut_commande sc ON sc.id = c.id_statut
                WHERE date(c.date_commande) BETWEEN ? AND ? AND c.deleted_at IS NULL
                GROUP BY statut
                ORDER BY total DESC";
 
        $statement = $this->db->prepare($sql);
        $statement->execute([$debut, $fin]);
 
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findEnRetard(string $dateLimite): array
    {
        $sql = "SELECT
                    c.id,
                    c.reference,
                    c.date_commande,
                    c.remarques,
                    cl.nom AS nom_client,
                    COALESCE(sc.libelle, 'SANS_STATUT') AS statut
                FROM commande c
                INNER JOIN client cl ON cl.id = c.id_client
                LEFT JOIN statut_commande sc ON sc.id = c.id_statut
                WHERE c.deleted_at IS NULL
                  AND UPPER(COALESCE(sc.libelle, '')) NOT IN ('TERMINEE', 'ANNULEE')
                  AND date(c.date_commande) < ?
                ORDER BY date(c.date_commande) ASC, c.id ASC";

        $statement = $this->db->prepare($sql);
        $statement->execute([$dateLimite]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
  
    public function findDeleted(): array
    {
        $sql = 'SELECT *
                FROM commande
                WHERE deleted_at IS NOT NULL
                ORDER BY deleted_at DESC';

        $statement = $this->db->prepare($sql);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function restore(int $id): int
    {
        $sql = 'UPDATE commande
                SET deleted_at = NULL
                WHERE id = ?
                AND deleted_at IS NOT NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute([$id]);

        return $statement->rowCount();
    }

    public function forceDelete(int $id): int
    {
        $sql = 'DELETE FROM commande
                WHERE id = ?
                AND deleted_at IS NOT NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute([$id]);

        return $statement->rowCount();
    }
}