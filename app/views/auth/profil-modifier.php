<h2>Modifier mon profil</h2>

<?php if (isset($error)): ?>
    <p style="color: red;">
        <?= $error ?>
    </p>
<?php endif; ?>

<form action="/profil/modifier" method="POST">

    <div>
        <label for="username">Nom d'utilisateur :</label>
        <input
            type="text"
            id="username"
            name="username"
            value="<?= htmlspecialchars($user['username']) ?>"
            required
        >
    </div>

    <div>
        <label for="email">Adresse e-mail :</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($user['email']) ?>"
            required
        >
    </div>

    <button type="submit">Enregistrer les modifications</button>

    <a href="/profil">Annuler</a>

</form>