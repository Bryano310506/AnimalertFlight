<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Connexion | AnimalertFlight</title>
	<link rel="stylesheet" href="/assets/auth.css">
	<?php include __DIR__ . '/../partials/network-resilience.php'; ?>
</head>
<body>
	<main class="auth-card">
		<h1>Connexion</h1>
		<p class="intro">Connectez-vous à votre compte AnimalertFlight.</p>

		<?php if (!empty($registered) && !empty($verificationLink)): ?>
			<p class="notice" role="status">Votre compte a été créé, <a href="<?= htmlspecialchars($verificationLink, ENT_QUOTES, 'UTF-8') ?>">Vérifier mon adresse e-mail</a></p>
		<?php endif; ?>
		<?php if (!empty($verified)): ?>
			<p class="notice" role="status">Votre adresse e-mail a été vérifiée. Vous pouvez maintenant vous connecter.</p>
		<?php endif; ?>
		<?php if (!empty($error)): ?>
			<p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
		<?php endif; ?>
		<?php if (!empty($verificationRequired)): ?>
			<form action="/resend-verification" method="post">
				<label for="verification_email">Adresse e-mail à vérifier</label>
				<input
					id="verification_email"
					name="email"
					type="email"
					value="<?= htmlspecialchars($verificationEmail ?? '', ENT_QUOTES, 'UTF-8') ?>"
					required
				>
				<button type="submit">Renvoyer le lien de vérification</button>
			</form>
		<?php endif; ?>

		<form action="/login" method="post">
			<label for="identifier">Nom d’utilisateur ou adresse e-mail</label>
			<input id="identifier" name="identifier" type="text" autocomplete="username" required>

			<label for="password">Mot de passe</label>
			<input id="password" name="password" type="password" autocomplete="current-password" required>

			<button type="submit">Se connecter</button>
		</form>

		<div class="text-center mt-3">
			<a href="/password-reset">Mot de passe oublié ?</a>
		</div>

		<p class="alternate">Pas encore de compte ? <a href="/register">Créer un compte</a></p>
	</main>
</body>
</html>
