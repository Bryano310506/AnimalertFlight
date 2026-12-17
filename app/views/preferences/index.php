<!DOCTYPE html>
<html lang="<?= ($preferences['language'] ?? 'fr') === 'en' ? 'en' : 'fr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Flight::t('preferences') ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            background-color: #f8f9fa;
            color: #212529;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
        }

        .card {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin-top: 20px;
        }

        .card-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: normal;
        }

        button {
            padding: 10px 16px;
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .success {
            color: #198754;
            margin-bottom: 15px;
        }

        .error {
            color: #dc3545;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="container">

        <h2><?= Flight::t('preferences') ?></h2>

        <p>
            <?= Flight::t('customize_preferences') ?>
        </p>

        <?php if (!empty($success)): ?>
            <p class="success"><?= Flight::t('preferences_saved') ?></p>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">

                <form action="/preferences" method="POST">

                    <div class="form-group">
                        <label for="language">
                            <?= Flight::t('language') ?>
                        </label>

                        <select name="language" id="language">
                            <option value="fr"
                                <?= ($preferences['language'] ?? 'fr') === 'fr' ? 'selected' : '' ?>>
                                <?= Flight::t('french') ?>
                            </option>

                            <option value="en"
                                <?= ($preferences['language'] ?? 'fr') === 'en' ? 'selected' : '' ?>>
                                <?= Flight::t('english') ?>
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input
                                type="checkbox"
                                name="notifications_enabled"
                                value="1"
                                <?= (int) ($preferences['notifications_enabled'] ?? 1) === 1 ? 'checked' : '' ?>
                            >
                            <?= Flight::t('notifications') ?>
                        </label>
                    </div>

                    <button type="submit">
                        <?= Flight::t('save_preferences') ?>
                    </button>

                </form>

            </div>
        </div>

        <p>
            <a href="/profil"><?= Flight::t('back') ?> : <?= Flight::t('profile') ?></a>
        </p>

    </div>
</body>
</html>