<h2>Changer mon mot de passe</h2>

<?php if (isset($error)): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form action="/profil/mot-de-passe" method="POST">

    <div>
        <label for="ancien_mot_de_passe">Ancien mot de passe :</label>
        <input
            type="password"
            id="ancien_mot_de_passe"
            name="ancien_mot_de_passe"
            required
        >
    </div>

    <div>
        <label for="nouveau_mot_de_passe">Nouveau mot de passe :</label>
        <input
            type="password"
            id="nouveau_mot_de_passe"
            name="nouveau_mot_de_passe"
            minlength="8"
            required
        >
    </div>

    <div>
        <label for="confirmation">Confirmer le nouveau mot de passe :</label>
        <input
            type="password"
            id="confirmation"
            name="confirmation"
            minlength="8"
            required
        >
    </div>

    <button type="submit">Changer le mot de passe</button>

    <a href="/profil">Annuler</a>

</form>