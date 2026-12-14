<?php

namespace app\controllers;

use app\services\PasswordResetService;

class PasswordResetController
{
    protected PasswordResetService $passwordResetService;

    public function __construct(PasswordResetService $passwordResetService)
    {
        $this->passwordResetService = $passwordResetService;
    }

    public function showRequestForm(): void
    {
        \Flight::render('auth/password-reset-request', [
            'error' => null,
            'success' => false
        ]);
    }

    public function requestReset(array $data): void
    {
        $email = isset($data['email']) && is_string($data['email'])
            ? trim($data['email'])
            : '';

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            \Flight::render('auth/password-reset-request', [
                'error' => 'Veuillez saisir une adresse e-mail valide.',
                'success' => false
            ]);
            return;
        }

        try {
            $this->passwordResetService->requestReset($email);
        } catch (\Throwable $e) {
            error_log($e->getMessage());
        }
        
        \Flight::render('auth/password-reset-request', [
            'error' => null,
            'success' => true
        ]);
    }

    /**
 * Afficher le formulaire de nouveau mot de passe.
 */
public function showResetForm(): void
{
    $token = $_GET['token'] ?? '';

    if (!is_string($token) || $token === '') {
        \Flight::render('auth/password-reset-form', [
            'token' => '',
            'error' => 'Lien de réinitialisation invalide.'
        ]);
        return;
    }

    \Flight::render('auth/password-reset-form', [
        'token' => $token,
        'error' => null
    ]);
}

    public function resetPassword(array $data): void
    {
        $token = $data['token'] ?? '';
        $password = $data['password'] ?? '';
        $confirmation = $data['password_confirmation'] ?? '';

        if (
            !is_string($token) ||
            !is_string($password) ||
            !is_string($confirmation)
        ) {
            \Flight::render('auth/password-reset-form', [
                'token' => '',
                'error' => 'Les informations fournies sont invalides.'
            ]);
            return;
        }

        if ($password !== $confirmation) {
            \Flight::render('auth/password-reset-form', [
                'token' => $token,
                'error' => 'Les deux mots de passe ne correspondent pas.'
            ]);
            return;
        }

        try {
            $success = $this->passwordResetService->resetPassword(
                $token,
                $password
            );

            if (!$success) {
                \Flight::render('auth/password-reset-form', [
                    'token' => '',
                    'error' => 'Ce lien est invalide ou a expiré.'
                ]);
                return;
            }

            \Flight::redirect('/login?password_reset=1');

        } catch (\InvalidArgumentException $e) {
            \Flight::render('auth/password-reset-form', [
                'token' => $token,
                'error' => $e->getMessage()
            ]);
        } catch (\Throwable $e) {
            error_log($e->getMessage());

            \Flight::render('auth/password-reset-form', [
                'token' => $token,
                'error' => 'Une erreur est survenue. Veuillez réessayer.'
            ]);
        }
    }
}