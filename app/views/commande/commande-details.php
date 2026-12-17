<?php

$commande = $commande ?? [];
$total = $total ?? 0;

$idCommande = $commande['id'];

$utilisateur = $_SESSION['auth_user'] ?? [];

$estGestionnaire = isset($utilisateur['role'])
    && $utilisateur['role'] === 'GESTIONNAIRE';

?>
<?php include __DIR__ . '/../partials/network-resilience.php'; ?>

<div class="container mt-4">

    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>Détails de la commande</h2>
            <nav aria-label="Fil d'Ariane">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/commande">Liste des commandes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Détails de la commande</li>
                </ol>
            </nav>
        </div>

        <a href="/commande" class="btn btn-secondary">
            Retour à la liste
        </a>

    </div>

    <!-- Informations générales -->
    <div class="card mb-4">

        <div class="card-header">
            Informations générales
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">

                    <p>
                        <strong>Référence :</strong>
                        <?= htmlspecialchars($commande['reference']) ?>
                    </p>

                    <p>
                        <strong>Client :</strong>
                        <?= htmlspecialchars($commande['nom_client'] ?? '') ?>
                    </p>

                    <p>
                        <strong>Email du client :</strong>
                        <?= htmlspecialchars($commande['email_client'] ?? '') ?>
                    </p>

                </div>

                <div class="col-md-6">

                    <p>
                        <strong>Gestionnaire :</strong>
                        <?= htmlspecialchars($commande['nom_gestionnaire'] ?? '') ?>
                    </p>

                    <p>
                        <strong>Date :</strong>
                        <?= htmlspecialchars($commande['date_commande'] ?? '') ?>
                    </p>

                    <p>
                        <strong>Statut :</strong>

                        <span class="badge bg-info">
                            <?= htmlspecialchars($commande['statut'] ?? 'Non défini') ?>
                        </span>

                    </p>

                </div>

            </div>

            <hr>

            <p>
                <strong>Remarques :</strong>
            </p>

            <p>
                <?= nl2br(htmlspecialchars($commande['remarques'] ?? 'Aucune remarque')) ?>
            </p>

        </div>

    </div>
    
    <div class="card mb-4">

        <div class="card-header">
            Produits commandés
        </div>

        <div class="card-body">

            <?php if (empty($lignes)): ?>

                <div class="alert alert-info">
                    Aucun produit dans cette commande.
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>

                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Sous-total</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($lignes as $ligne): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars($ligne['nom_produit']) ?>
                                    </td>

                                    <td>
                                        <?= number_format((float) $ligne['prix_unitaire'], 2, ',', ' ') ?>
                                    </td>

                                    <td>
                                        <?= (int) $ligne['quantite'] ?>
                                    </td>

                                    <td>
                                        <?= number_format((float) $ligne['sous_total'], 2, ',', ' ') ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                        <tfoot>

                            <tr>

                                <th colspan="3" class="text-end">
                                    Total :
                                </th>

                                <th>
                                    <?= number_format((float) $total, 2, ',', ' ') ?>
                                </th>

                            </tr>

                        </tfoot>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

    <div class="card mb-4">

        <div class="card-header">
            Historique des statuts
        </div>

        <div class="card-body">

            <?php if (empty($historique)): ?>

                <div class="alert alert-info mb-0">
                    Aucun historique disponible pour cette commande.
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped mb-0">

                        <thead>
                            <tr>
                                <th>Ancien statut</th>
                                <th>Nouveau statut</th>
                                <th>Utilisateur</th>
                                <th>Date du changement</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($historique as $changement): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars(
                                            $changement['ancien_statut'] ?? 'Création'
                                        ) ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-info">
                                            <?= htmlspecialchars($changement['nouveau_statut']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $changement['utilisateur'] ?? 'Utilisateur inconnu'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($changement['date_changement']) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">

        <?php if ($estGestionnaire): ?>

            <a
                href="/commande/update/<?= $idCommande ?>"
                class="btn btn-warning"
            >
                Modifier la commande
            </a>

            <a
                href="/commande/<?= $idCommande ?>/lignes"
                class="btn btn-primary"
            >
                Gérer les produits
            </a>

            <?php if (($commande['statut'] ?? '') !== 'ANNULEE'): ?>

                <form
                    method="POST"
                    action="/commande/<?= $idCommande ?>/annuler"
                    onsubmit="return confirm('Voulez-vous vraiment annuler cette commande ?');"
                >

                    <button type="submit" class="btn btn-danger">
                        Annuler la commande
                    </button>

                </form>

            <?php endif; ?>

            <form
                method="POST"
                action="/commande/<?= $idCommande ?>/delete"
                onsubmit="return confirm('Voulez-vous vraiment supprimer cette commande ?');"
            >

                <button type="submit" class="btn btn-outline-danger">
                    Supprimer la commande
                </button>

            </form>

        <?php endif; ?>

    </div>

</div>