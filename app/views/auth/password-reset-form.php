<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-body">

                    <h3 class="text-center mb-4">
                        Réinitialiser le mot de passe
                    </h3>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form action="/reset-password" method="POST">

                        <input
                            type="hidden"
                            name="token"
                            value="<?= $token ?? '' ?>"
                        >

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Nouveau mot de passe
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                minlength="8"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                Confirmer le mot de passe
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="password_confirmation"
                                name="password_confirmation"
                                minlength="8"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Modifier le mot de passe
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>