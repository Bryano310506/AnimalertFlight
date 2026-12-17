<?php

namespace app\models;

use PDO;
use InvalidArgumentException;

class CommandeLigne
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByCommande(int $idCommande): array
    {
        $sql = 'SELECT
                    l.id,
                    l.id_commande,
                    l.id_produit,
                    p.nom AS nom_produit,
                    l.quantite,
                    l.prix_unitaire,
                    (l.quantite * l.prix_unitaire) AS sous_total
                FROM commande_ligne l
                INNER JOIN produit p ON p.id = l.id_produit
                WHERE l.id_commande = ?
                AND l.deleted_at IS NULL
                ORDER BY l.id ASC';

        $statement = $this->db->prepare($sql);
        $statement->execute([$idCommande]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouter(int $idCommande, int $idProduit, int $quantite): int
    {
        if ($quantite <= 0) {
            throw new InvalidArgumentException(
                'La quantité doit être supérieure à zéro.'
            );
        }

        $statement = $this->db->prepare(
            'SELECT prix_unitaire
                FROM produit
                WHERE id = ? AND deleted_at IS NULL'
        );

        $statement->execute([$idProduit]);

        $produit = $statement->fetch(PDO::FETCH_ASSOC);

        if ($produit === false) {
            throw new InvalidArgumentException(
                'Le produit demandé n’existe pas.'
            );
        }

        $statement = $this->db->prepare(
            'SELECT id
                FROM commande_ligne
                WHERE id_commande = ?
                AND id_produit = ?
                AND deleted_at IS NULL'
        );

        $statement->execute([$idCommande, $idProduit]);

        $ligne = $statement->fetch(PDO::FETCH_ASSOC);

        if ($ligne !== false) {

            $sql = 'UPDATE commande_ligne
                    SET quantite = quantite + ?
                    WHERE id = ?';

            $statement = $this->db->prepare($sql);

            $statement->execute([
                $quantite,
                $ligne['id']
            ]);

            return (int) $ligne['id'];
        }

        $sql = 'INSERT INTO commande_ligne
                (id_commande, id_produit, quantite, prix_unitaire)
                VALUES (?, ?, ?, ?)';

        $statement = $this->db->prepare($sql);

        $statement->execute([
            $idCommande,
            $idProduit,
            $quantite,
            $produit['prix_unitaire']
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function modifier(
        int $idCommande,
        int $idLigne,
        int $quantite
    ): int {

        if ($quantite <= 0) {
            throw new InvalidArgumentException(
                'La quantité doit être supérieure à zéro.'
            );
        }

        $sql = 'UPDATE commande_ligne
        SET quantite = ?
        WHERE id = ?
          AND id_commande = ?
          AND deleted_at IS NULL';

        $statement = $this->db->prepare($sql);

        $statement->execute([
            $quantite,
            $idLigne,
            $idCommande
        ]);

        return $statement->rowCount();
    }

    public function supprimer(int $idCommande, int $idLigne): int
    {
        $sql = 'UPDATE commande_ligne
                SET deleted_at = CURRENT_TIMESTAMP
                WHERE id = ?
                AND id_commande = ?
                AND deleted_at IS NULL';

        $statement = $this->db->prepare($sql);

        $statement->execute([
            $idLigne,
            $idCommande
        ]);

        return $statement->rowCount();
    }

    public function calculerTotal(int $idCommande): float
    {
        $sql = 'SELECT COALESCE(
            SUM(quantite * prix_unitaire), 0
        )
        FROM commande_ligne
        WHERE id_commande = ?
          AND deleted_at IS NULL';

        $statement = $this->db->prepare($sql);

        $statement->execute([$idCommande]);

        return (float) $statement->fetchColumn();
    }

    public function softDeleteByCommande(int $idCommande): int
    {
        $sql = 'UPDATE commande_ligne
                SET deleted_at = CURRENT_TIMESTAMP
                WHERE id_commande = ?
                AND deleted_at IS NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute([$idCommande]);

        return $statement->rowCount();
    }

    public function restoreByCommande(int $idCommande): int
    {
        $sql = 'UPDATE commande_ligne
                SET deleted_at = NULL
                WHERE id_commande = ?
                AND deleted_at IS NOT NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute([$idCommande]);

        return $statement->rowCount();
    }
}