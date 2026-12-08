<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Créer un compte | AnimalertFlight</title>
	<link rel="stylesheet" href="/assets/auth.css">
</head>
<body>
	<main class="auth-card">
		<h1>Créer un compte</h1>
		<p class="intro">Inscrivez-vous pour utiliser AnimalertFlight.</p>

		<?php if (!empty($error)): ?>
			<p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
		<?php endif; ?>

		<form action="/register" method="post">
			<label for="username">Nom d’utilisateur</label>
			<input
				id="username"
				name="username"
				type="text"
				autocomplete="username"
				maxlength="100"
				value="<?= htmlspecialchars($old['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
				required
			>

			<label for="email">Adresse e-mail</label>
			<input
				id="email"
				name="email"
				type="email"
				autocomplete="email"
				maxlength="254"
				value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
				required
			>

			<label for="password">Mot de passe</label>
			<input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>

			<label for="password_confirmation">Confirmer le mot de passe</label>
			<input
				id="password_confirmation"
				name="password_confirmation"
				type="password"
				autocomplete="new-password"
				minlength="8"
				required
			>

			<button type="submit">Créer mon compte</button>
		</form>

		<p class="alternate">Vous avez déjà un compte ? <a href="/login">Se connecter</a></p>
	</main>
</body>
</html>
