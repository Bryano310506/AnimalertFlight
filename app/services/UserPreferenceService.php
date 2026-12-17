<?php

namespace app\services;

use app\models\UserPreference;
use InvalidArgumentException;

class UserPreferenceService
{
    protected UserPreference $preferenceModel;

    public function __construct(UserPreference $preferenceModel)
    {
        $this->preferenceModel = $preferenceModel;
    }

    public function getPreferences(int $idUtilisateur): array
    {
        $preference = $this->preferenceModel->findByUserId($idUtilisateur);

        if ($preference === null) {
            $this->preferenceModel->createDefault($idUtilisateur);

            $preference = $this->preferenceModel->findByUserId($idUtilisateur);
        }

        return $preference;
    }

    public function updatePreferences(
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

        $this->preferenceModel->createDefault($idUtilisateur);

        $this->preferenceModel->save(
            $idUtilisateur,
            $language,
            $notificationsEnabled
        );
    }
}
