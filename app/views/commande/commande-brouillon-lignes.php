<?php
$commande = $commande ?? [];
$clients = $clients ?? [];
$clientNom = '';
foreach ($clients as $client) {
    if ((int) $client['id'] === (int) $commande['id_client']) {
        $clientNom = $client['nom'];
        break;
    }
}

$gestionnaires = $gestionnaires ?? [];

$gestionnaireNom = '';
foreach ($gestionnaires as $gestionnaire) {
    if ((int) $gestionnaire['id'] === (int) $commande['id_gestionnaire']) {
        $gestionnaireNom = $gestionnaire['username'];
        break;
    }
}
$produits = $produits ?? [];
$lignes = $lignes ?? [];
$total = $total ?? 0;
?>
<?php include __DIR__ . '/../partials/network-resilience.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Produits de la nouvelle commande</h2>
            <nav aria-label="Fil d'Ariane">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/commande">Liste des commandes</a></li>
                    <li class="breadcrumb-item"><a href="/commande/create">Créer une commande</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Produits de la nouvelle commande</li>
                </ol>
            </nav>
            <p class="text-muted mb-0">
                Référence : <?= htmlspecialchars($commande['reference']) ?>
            </p>
        </div>
        <form method="POST" action="/commande/nouvelle/annuler">
            <button type="submit" class="btn btn-outline-secondary">Annuler la commande</button>
        </form>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Client :</strong> <?= htmlspecialchars($clientNom) ?></p>
            <p><strong>Gestionnaire :</strong> <?= htmlspecialchars($gestionnaireNom) ?></p>
            <p class="mb-0"><strong>Date :</strong> <?= htmlspecialchars($commande['date_commande']) ?></p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Ajouter des produits</div>
        <div class="card-body">
            <form method="POST" action="/commande/nouvelle/lignes/ajouter">
                <div id="liste-produits">
                    <div class="row ligne-produit mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Produit</label>
                            <select name="produits[0][id_produit]" class="form-select select-produit" required>
                                <option value="">-- Choisir un produit --</option>
                                <?php foreach ($produits as $produit): ?>
                                    <option value="<?= $produit['id'] ?>" data-prix="<?= $produit['prix_unitaire'] ?>">
                                        <?= htmlspecialchars($produit['nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Quantité</label>
                            <input type="number" name="produits[0][quantite]" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Prix total</label>
                            <input type="text" class="form-control prix-affiche" value="0,00" readonly>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary" id="ajouter-produit">
                        + Ajouter un autre produit
                    </button>
                    <button type="submit" class="btn btn-primary">Ajouter à la commande</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Lignes en attente de validation</div>
        <div class="card-body">
            <?php if ($lignes === []): ?>
                <p class="text-muted mb-0">Aucun produit ajouté. Rien n’est encore enregistré en base.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Sous-total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lignes as $ligne): ?>
                                <tr>
                                    <td><?= htmlspecialchars($ligne['nom_produit']) ?></td>
                                    <td><?= number_format((float) $ligne['prix_unitaire'], 2, ',', ' ') ?></td>
                                    <td><?= $ligne['quantite'] ?></td>
                                    <td><?= number_format((float) $ligne['sous_total'], 2, ',', ' ') ?></td>
                                    <td>
                                        <form method="POST" action="/commande/nouvelle/lignes/<?= $ligne['id_produit'] ?>/delete">
                                            <button type="submit" class="btn btn-danger btn-sm">Retirer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total :</th>
                                <th colspan="2"><?= number_format((float) $total, 2, ',', ' ') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <form method="POST" action="/commande/nouvelle/valider" class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-success">Valider et enregistrer la commande</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<script nonce="<?= htmlspecialchars($csp_nonce ?? '', ENT_QUOTES, 'UTF-8') ?>">
(() => {
    const listeProduits = document.getElementById('liste-produits');
    const boutonAjouter = document.getElementById('ajouter-produit');
    if (!listeProduits || !boutonAjouter) return;

    let compteur = 1;
    const formatPrix = (montant) => Number(montant || 0).toLocaleString('fr-FR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    boutonAjouter.addEventListener('click', () => {
        const premiereLigne = listeProduits.querySelector('.ligne-produit');
        const nouvelleLigne = premiereLigne.cloneNode(true);
        const select = nouvelleLigne.querySelector('select');
        const quantite = nouvelleLigne.querySelector('input[type="number"]');
        const prix = nouvelleLigne.querySelector('.prix-affiche');

        select.name = `produits[${compteur}][id_produit]`;
        select.value = '';
        quantite.name = `produits[${compteur}][quantite]`;
        quantite.value = 1;
        prix.value = formatPrix(0);
        compteur++;

        const boutonSupprimer = document.createElement('button');
        boutonSupprimer.type = 'button';
        boutonSupprimer.className = 'btn btn-outline-danger mt-2';
        boutonSupprimer.textContent = 'Retirer cette sélection';
        boutonSupprimer.addEventListener('click', () => nouvelleLigne.remove());
        nouvelleLigne.querySelector('.col-md-3:last-child').appendChild(boutonSupprimer);
        listeProduits.appendChild(nouvelleLigne);
    });

    listeProduits.addEventListener('change', (event) => {
        if (!event.target.matches('.select-produit')) return;
        const ligne = event.target.closest('.ligne-produit');
        const prixProduit = event.target.selectedOptions[0]?.dataset.prix || 0;
        const quantite = ligne.querySelector('input[type="number"]').value || 1;
        ligne.querySelector('.prix-affiche').value = formatPrix(prixProduit * quantite);
    });
})();
</script>