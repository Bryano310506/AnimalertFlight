<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil</title>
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
        .profile-header {
            margin-bottom: 16px;
        }
        .profile-header h1,
        .profile-header h2 {
            margin: 0 0 6px;
        }
        .profile-header p {
            margin: 0;
            color: #495057;
            font-size: 14px;
        }
        .card {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin-top: 16px;
        }
        .card-body {
            padding: 16px 20px;
        }
        .profile-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .profile-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }
        .profile-row:first-child {
            padding-top: 0;
        }
        .profile-label {
            font-weight: bold;
            color: #212529;
        }
        .profile-value {
            color: #495057;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-header">
            <h2>Mon profil</h2>
            <p>Consultez les informations de votre compte.</p>
        </div>
        <a href="/profil/modifier">Modifier mon profil</a>

        <div class="card">
            <div class="card-body">
                <div class="profile-row">
                    <span class="profile-label">Nom d'utilisateur :</span>
                    <span class="profile-value"><?= htmlspecialchars((string) ($user['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <div class="profile-row">
                    <span class="profile-label">Adresse e-mail :</span>
                    <span class="profile-value"><?= htmlspecialchars((string) ($user['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <div class="profile-row">
                    <span class="profile-label">Rôle :</span>
                    <span class="profile-value"><?= htmlspecialchars((string) ($user['role'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <div class="profile-row">
                    <span class="profile-label">Date de création :</span>
                    <span class="profile-value"><?= htmlspecialchars((string) ($user['date_creation'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <div class="profile-row">
                    <a href="/profil/mot-de-passe">Changer mon mot de passe</a>
                </div>

            </div>
        </div>
    </div>
</body>
</html>