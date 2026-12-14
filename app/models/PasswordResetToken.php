<?php

namespace app\models;

use PDO;

class PasswordResetToken
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(
        ?int $idUtilisateur,
        string $email,
        string $tokenHash,
        string $dateExpiration
    ): int {
        $sql = 'INSERT INTO password_reset_tokens (
                    id_utilisateur,
                    email,
                    token_hash,
                    date_expiration
                ) VALUES (?, ?, ?, ?)';

        $statement = $this->db->prepare($sql);

        $statement->execute([
            $idUtilisateur,
            $email,
            $tokenHash,
            $dateExpiration
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findByTokenHash(string $tokenHash): ?array
    {
        $sql = 'SELECT *
                FROM password_reset_tokens
                WHERE token_hash = ?
                AND date_utilisation IS NULL
                AND date_expiration > CURRENT_TIMESTAMP
                LIMIT 1';

        $statement = $this->db->prepare($sql);
        $statement->execute([$tokenHash]);

        $token = $statement->fetch(PDO::FETCH_ASSOC);

        return $token === false ? null : $token;
    }

    public function markAsUsed(int $id): int
    {
        $sql = 'UPDATE password_reset_tokens
                SET date_utilisation = CURRENT_TIMESTAMP
                WHERE id = ?
                AND date_utilisation IS NULL';

        $statement = $this->db->prepare($sql);
        $statement->execute([$id]);

        return $statement->rowCount();
    }

    public function countRecentRequests(string $email): int
    {
        $sql = "SELECT COUNT(*)
                FROM password_reset_tokens
                WHERE email = ?
                AND date_creation >= datetime('now', '-1 hour')";

        $statement = $this->db->prepare($sql);
        $statement->execute([$email]);

        return (int) $statement->fetchColumn();
    }
}