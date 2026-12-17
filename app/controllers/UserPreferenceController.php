<?php

namespace app\controllers;

use app\services\UserPreferenceService;
use Flight;
use InvalidArgumentException;

class UserPreferenceController
{
    protected UserPreferenceService $preferenceService;

    public function __construct(UserPreferenceService $preferenceService)
    {
        $this->preferenceService = $preferenceService;
    }

    public function show(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['auth_user']['id'])) {
            Flight::redirect('/login');
            return;
        }

        $idUtilisateur = (int) $_SESSION['auth_user']['id'];

        $preferences = $this->preferenceService->getPreferences($idUtilisateur);

        Flight::render('preferences/index', [
            'preferences' => $preferences,
            'success' => isset($_GET['updated']) && $_GET['updated'] === '1',
            'error' => null
        ]);
    }

    public function update(array $data): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['auth_user']['id'])) {
            Flight::redirect('/login');
            return;
        }

        $idUtilisateur = (int) $_SESSION['auth_user']['id'];

        $language = isset($data['language']) && is_string($data['language'])
            ? $data['language']
            : '';

        $notificationsEnabled = isset($data['notifications_enabled'])
            ? 1
            : 0;

        try {
            $this->preferenceService->updatePreferences(
                $idUtilisateur,
                $language,
                $notificationsEnabled
            );

            Flight::redirect('/preferences?updated=1');

        } catch (InvalidArgumentException $e) {
            $preferences = $this->preferenceService->getPreferences($idUtilisateur);

            Flight::render('preferences/index', [
                'preferences' => $preferences,
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}