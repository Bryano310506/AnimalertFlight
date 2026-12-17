<?php
$langue = Flight::t('language') === 'Language' ? 'en' : 'fr';
?>

<!doctype html>
<html lang="<?= $langue ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Flight::t('login') ?> | AnimalertFlight</title>
    <link rel="stylesheet" href="/assets/auth.css">
</head>
<body>
    <main class="auth-card">
        <h1><?= Flight::t('login') ?></h1>

        <p class="intro">
            <?= Flight::t('login_intro') ?>
        </p>

        <?php if (!empty($registered) && !empty($verificationLink)): ?>
            <p class="notice" role="status">
                <?= Flight::t('account_created') ?>
                <a href="<?= htmlspecialchars($verificationLink, ENT_QUOTES, 'UTF-8') ?>">
                    <?= Flight::t('verify_email') ?>
                </a>
            </p>
        <?php endif; ?>

        <?php if (!empty($verified)): ?>
            <p class="notice" role="status">
                <?= Flight::t('email_verified') ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <p class="error" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($verificationRequired)): ?>
            <form action="/resend-verification" method="post">
                <label for="verification_email">
                    <?= Flight::t('email_to_verify') ?>
                </label>

                <input
                    id="verification_email"
                    name="email"
                    type="email"
                    value="<?= htmlspecialchars($verificationEmail ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

                <button type="submit">
                    <?= Flight::t('resend_verification') ?>
                </button>
            </form>
        <?php endif; ?>

        <form action="/login" method="post">
            <label for="identifier">
                <?= Flight::t('username_or_email') ?>
            </label>

            <input
                id="identifier"
                name="identifier"
                type="text"
                autocomplete="username"
                required
            >

            <label for="password">
                <?= Flight::t('password') ?>
            </label>

            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
            >

            <button type="submit">
                <?= Flight::t('sign_in') ?>
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="/password-reset">
                <?= Flight::t('forgot_password') ?>
            </a>
        </div>

        <p class="alternate">
            <?= Flight::t('no_account') ?>
            <a href="/register">
                <?= Flight::t('create_account') ?>
            </a>
        </p>
    </main>
</body>
</html>