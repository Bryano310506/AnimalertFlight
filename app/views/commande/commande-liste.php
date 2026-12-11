<?php

$commandes = $commandes ?? [];

?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Liste des commandes</h2>

        <a href="/commande/create" class="btn btn-primary">
            Nouvelle commande
        </a>
    </div>

    <?php if (empty($commandes)): ?>

        <div class="alert alert-info">
            Aucune commande enregistrée pour le moment.
        </div>

    <?php else: ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Référence</th>
                        <th>Client</th>
                        <th>Gestionnaire</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($commandes as $commande): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($commande['reference']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($commande['nom_client'] ?? 'Non renseigné') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($commande['nom_gestionnaire'] ?? 'Non renseigné') ?>
                            </td>

                            <td>
                                <span class="badge bg-secondary">
                                    <?= htmlspecialchars($commande['statut'] ?? 'Non défini') ?>
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars($commande['date_commande']) ?>
                            </td>

                            <td>
                                <a
                                    href="/commande/<?= (int) $commande['id'] ?>"
                                    class="btn btn-sm btn-info"
                                >
                                    Détails
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>
        </div>

    <?php endif; ?>

</div>