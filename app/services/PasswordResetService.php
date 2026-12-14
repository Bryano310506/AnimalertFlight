<?php

namespace app\services;

use app\models\Utilisateur;
use app\models\PasswordResetToken;
use InvalidArgumentException;
use RuntimeException;

class PasswordResetService
{
    protected Utilisateur $utilisateurModel;
    protected PasswordResetToken $tokenModel;

    public function __construct(
        Utilisateur $utilisateurModel,
        PasswordResetToken $tokenModel
    ) {
        $this->utilisateurModel = $utilisateurModel;
        $this->tokenModel = $tokenModel;
    }

    public function requestReset(string $email): void
    {
        $email = trim($email);

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        if ($this->tokenModel->countRecentRequests($email) >= 3) {
            return;
        }

        $user = $this->utilisateurModel->findByEmail($email);

        $token = bin2hex(random_bytes(32));

        $tokenHash = hash('sha256', $token);

        $dateExpiration = gmdate('Y-m-d H:i:s', time() + 1800);

        $this->tokenModel->create(
            $user['id'] ?? null,
            $email,
            $tokenHash,
            $dateExpiration
        );

        if ($user !== null) {
            $this->writeResetLink($email, $token);
        }
    }

    private function writeResetLink(string $email, string $token): void
    {
        $directory = dirname(__DIR__, 2) . '/logs';

        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $link = 'http://localhost:8000/reset-password?token='
            . urlencode($token);

        $content = date('Y-m-d H:i:s')
            . ' | ' . $email
            . ' | ' . $link
            . PHP_EOL;

        $result = file_put_contents(
            $directory . '/password_reset.log',
            $content,
            FILE_APPEND | LOCK_EX
        );

        if ($result === false) {
            throw new RuntimeException(
                'Impossible d’enregistrer le lien de réinitialisation.'
            );
        }
    }


    public function resetPassword(string $token, string $newPassword): bool
    {
        if (strlen($newPassword) < 8) {
            throw new InvalidArgumentException(
                'Le mot de passe doit contenir au moins 8 caractères.'
            );
        }

        if ($token === '') {
            return false;
        }

        $tokenHash = hash('sha256', $token);

        $resetToken = $this->tokenModel->findByTokenHash($tokenHash);

        if ($resetToken === null || $resetToken['id_utilisateur'] === null) {
            return false;
        }

        $idUtilisateur = (int) $resetToken['id_utilisateur'];

        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        if ($passwordHash === false) {
            throw new RuntimeException(
                'Impossible de sécuriser le nouveau mot de passe.'
            );
        }

        $db = $this->utilisateurModel->getConnection();
        $db->beginTransaction();

        try {
            $updated = $this->utilisateurModel->updatePassword(
                $idUtilisateur,
                $passwordHash
            );

            if ($updated === 0) {
                $db->rollBack();
                return false;
            }

            $used = $this->tokenModel->markAsUsed(
                (int) $resetToken['id']
            );

            if ($used === 0) {
                $db->rollBack();
                return false;
            }

            $db->commit();

            return true;

        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }
}