<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-body">

                    <h3 class="text-center mb-4">
                        Mot de passe oublié ?
                    </h3>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            Si un compte correspond à cette adresse e-mail,
                            un lien de réinitialisation lui sera envoyé.
                            Vérifiez votre boîte de réception.
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form action="/password-reset" method="POST">

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Adresse e-mail
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Envoyer le lien
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        <a href="/login">Retour à la connexion</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>