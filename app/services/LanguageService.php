<?php

namespace app\services;

use PDO;

class LanguageService
{
    protected PDO $db;
    protected array $translations = [];
    protected string $language = 'fr';

    public function __construct(PDO $db)
    {
        $this->db = $db;

        $this->loadLanguage();
    }

    private function loadLanguage(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['auth_user']['id'])) {
            $idUtilisateur = (int) $_SESSION['auth_user']['id'];

            $sql = 'SELECT language
                    FROM user_preference
                    WHERE id_utilisateur = ?';

            $statement = $this->db->prepare($sql);
            $statement->execute([$idUtilisateur]);

            $language = $statement->fetchColumn();

            if (in_array($language, ['fr', 'en'], true)) {
                $this->language = $language;
            }
        }

        $file = dirname(__DIR__) . '/lang/' . $this->language . '.php';

        if (file_exists($file)) {
            $this->translations = require $file;
        }
    }

    public function translate(string $key): string
    {
        return $this->translations[$key] ?? $key;
    }

    public function getLanguage(): string
    {
        return $this->language;
    }
}