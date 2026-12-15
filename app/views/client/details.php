<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$proprietaire = $proprietaire ?? [];
$action_suppr = $action_suppr ?? false;

$canWrite = $action_suppr;
?>
<link rel="stylesheet" href="/assets/clients.css">

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Fiche du propriétaire</h2>
            <nav aria-label="Fil d'Ariane">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/client">Liste des clients</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Fiche du propriétaire</li>
                </ol>
            </nav>
        </div>
        <?php if ($canWrite): ?>
            <?= $proprietaire['action_suppression'] ?>
        <?php endif; ?>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Informations personnelles</h5>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Identifiant propriétaire: <?= $proprietaire['id'] ?></p>
                </div>
                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Identifiant client: <?= $proprietaire['id_client'] ?></p>
                </div>
                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Nom complet: <?= $proprietaire['nom'] ?></p>
                </div>
                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Adresse email: <?= $proprietaire['email'] ?></p>
                </div>
                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Téléphone: <?= $proprietaire['telephone'] ?></p>
                </div>
                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Adresse: <?= $proprietaire['adresse'] ?></p>
                </div>
                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Date de création: <?= $proprietaire['date_creation'] ?></p>
                </div>
                <div class="col-md-6 mb-3">
                    <p class="fw-bold">Statut: <?= $proprietaire['statut_client'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Ses animaux</h5>
            <span class="badge bg-light text-dark"><?= $proprietaire['animaux_resume'] ?></span>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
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
                        <?= $proprietaire['lignes_animaux'] ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
