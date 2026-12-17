<?php

namespace app\models;

use InvalidArgumentException;
use PDO;

class UserPreference
{
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByUserId(int $idUtilisateur): ?array
    {
        $sql = 'SELECT *
                FROM user_preference
                WHERE id_utilisateur = ?';

        $statement = $this->db->prepare($sql);
        $statement->execute([$idUtilisateur]);

        $preference = $statement->fetch(PDO::FETCH_ASSOC);

        return $preference === false ? null : $preference;
    }

    public function createDefault(int $idUtilisateur): void
    {
        $preference = $this->findByUserId($idUtilisateur);

        if ($preference !== null) {
            return;
        }

        $sql = 'INSERT INTO user_preference
                (id_utilisateur, language, notifications_enabled)
                VALUES (?, ?, ?)';

        $statement = $this->db->prepare($sql);
        $statement->execute([$idUtilisateur, 'fr', 1]);
    }

    public function save(
        int $idUtilisateur,
        string $language,
        int $notificationsEnabled
    ): void {
        if (!in_array($language, ['fr', 'en'], true)) {
            throw new InvalidArgumentException('Langue non autorisée.');
        }

        if (!in_array($notificationsEnabled, [0, 1], true)) {
            throw new InvalidArgumentException('Valeur de notification invalide.');
        }

        $sql = 'UPDATE user_preference
                SET language = ?,
                    notifications_enabled = ?,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id_utilisateur = ?';

        $statement = $this->db->prepare($sql);
        $statement->execute([
            $language,
            $notificationsEnabled,
            $idUtilisateur
        ]);
    }
}