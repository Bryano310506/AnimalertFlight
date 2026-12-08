<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>Fiche du propriétaire</h2>
        </div>

    </div>


    <div class="card shadow-sm mb-4">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Informations personnelles</h5>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <p class="fw-bold"> Identifiant propriétaire:
                        <?= $proprietaire['id'] ?>
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <p class="fw-bold"> Identifiant client:
                        <?= $proprietaire['id_client'] ?>
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Nom complet:
                        <?= $proprietaire['nom'] ?>
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Adresse email:
                        <?= $proprietaire['email'] ?>
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Téléphone
                        <?= $proprietaire['telephone'] ?? 'Non renseigné' ?>
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Adresse:
                        <?= $proprietaire['adresse'] ?? 'Non renseignée' ?>
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Date de création:
                        <?= $proprietaire['date_creation'] ?>
                    </p>
                </div>

            </div>

        </div>

    </div>


    <div class="card shadow-sm">

        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0">Ses animaux</h5>

            <span class="badge bg-light text-dark">
                <p><?= $proprietaire['nom'] ?> a 
                    <?= count($proprietaire['animaux']) ?> animal(aux)
                </p>
            </span>

        </div>

        <div class="card-body">

            <?php if (empty($proprietaire['animaux'])): ?>

                <div class="alert alert-info mb-0">
                    Ce propriétaire ne possède aucun animal actuellement.
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle" border="1">

                        <thead class="table-light">

                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Espèce</th>
                                <th>Race</th>
                                <th>Sexe</th>
                                <th>Couleur</th>
                                <th>Date de naissance</th>
                                <th>Poids (kg)</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($proprietaire['animaux'] as $animal): ?>

                                <tr>

                                    <td><?= $animal['id'] ?></td>

                                    <td class="fw-bold">
                                        <?= $animal['nom'] ?>
                                    </td>

                                    <td>
                                        <?= $animal['espece'] ?? '-' ?>
                                    </td>

                                    <td>
                                        <?= $animal['race'] ?? '-' ?>
                                    </td>

                                    <td>
                                        <?= $animal['sexe'] ?? '-' ?>
                                    </td>

                                    <td>
                                        <?= $animal['couleur'] ?? '-' ?>
                                    </td>

                                    <td>
                                        <?= $animal['date_naissance'] ?? '-' ?>
                                    </td>

                                    <td>
                                        <?= $animal['poids_actuel'] ?? '-' ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>