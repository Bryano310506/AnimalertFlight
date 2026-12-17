<?php
$commande = $commande ?? [];
$produits = $produits ?? [];
$total = $total ?? 0;
$idCommande = $commande['id'];
?>
<?php include __DIR__ . '/../partials/network-resilience.php'; ?>

<div class="container mt-4">

    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>Gestion des lignes de commande</h2>
            <nav aria-label="Fil d'Ariane">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/commande">Liste des commandes</a></li>
                    <li class="breadcrumb-item">
                        <a href="/commande/<?= $idCommande ?>"><?= htmlspecialchars($commande['reference']) ?></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Gestion des lignes</li>
                </ol>
            </nav>
            <p class="text-muted mb-0">
                Commande : <?= htmlspecialchars($commande['reference']) ?>
            </p>
        </div>

        <a href="/commande/<?= $idCommande ?>" class="btn btn-secondary">
            Retour aux détails
        </a>

    </div>

    <!-- Informations de la commande -->
    <div class="card mb-4">

        <div class="card-header">
            Informations de la commande
        </div>

        <div class="card-body">

            <p>
                <strong>Client :</strong>
                <?= htmlspecialchars($commande['nom_client'] ?? '') ?>
            </p>

            <p>
                <strong>Date :</strong>
                <?= htmlspecialchars($commande['date_commande'] ?? '') ?>
            </p>

        </div>

    </div>

    <!-- Formulaire d'ajout -->
    <div class="card mb-4">

    <div class="card-header">
        Ajouter plusieurs produits
    </div>

    <div class="card-body">

        <form
            method="POST"
            action="/commande/<?= $idCommande ?>/lignes/create"
        >

            <div id="liste-produits">

                <div class="row ligne-produit mb-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Produit
                        </label>

                        <select
                            name="produits[0][id_produit]"
                            class="form-select select-produit"
                            required
                        >

                            <option value="">
                                -- Choisir un produit --
                            </option>

                            <?php foreach ($produits as $produit): ?>

                                <option
                                    value="<?= $produit['id'] ?>"
                                    data-prix="<?= $produit['prix_unitaire'] ?>"
                                >
                                    <?= htmlspecialchars($produit['nom']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Quantité
                        </label>

                        <input
                            type="number"
                            name="produits[0][quantite]"
                            class="form-control"
                            min="1"
                            value="1"
                            required
                        >

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Prix unitaire
                        </label>

                        <input
                            type="text"
                            class="form-control prix-affiche"
                            value="0,00"
                            readonly
                        >

                    </div>

                </div>

            </div>

            <div class="d-flex gap-2">

                <button
                    type="button"
                    class="btn btn-outline-primary"
                    id="ajouter-produit"
                >
                    + Ajouter un autre produit
                </button>

                <button type="submit" class="btn btn-primary">
                    Enregistrer tous les produits
                </button>

            </div>

        </form>

    </div>

    </div>

    <!-- Liste des lignes -->
    <div class="card mb-4">

        <div class="card-header">
            Produits de la commande
        </div>

        <div class="card-body">

            <?php if (empty($lignes)): ?>

                <div class="alert alert-info">
                    Aucun produit n'a encore été ajouté à cette commande.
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
                                <th>Actions</th>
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

                                        <form
                                            method="POST"
                                            action="/commande/<?= $idCommande ?>/ligne/<?= $ligne['id'] ?>/update"
                                            class="d-flex gap-2"
                                        >

                                            <input
                                                type="number"
                                                name="quantite"
                                                class="form-control"
                                                min="1"
                                                value="<?= $ligne['quantite'] ?>"
                                                style="width: 90px;"
                                                required
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-warning btn-sm"
                                            >
                                                Modifier
                                            </button>

                                        </form>

                                    </td>

                                    <td>
                                        <?= number_format((float) $ligne['sous_total'], 2, ',', ' ') ?>
                                    </td>

                                    <td>

                                        <form
                                            method="POST"
                                            action="/commande/<?= $idCommande ?>/ligne/<?= $ligne['id'] ?>/delete"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette ligne ?');"
                                        >

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                            >
                                                Supprimer
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                        <tfoot>

                            <tr>
                                <th colspan="3" class="text-end">
                                    Total de la commande :
                                </th>

                                <th colspan="2">
                                    <?= number_format((float) $total, 2, ',', ' ') ?>
                                </th>
                            </tr>

                        </tfoot>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>

    <div class="mb-4">

        <a href="/commande/<?= $idCommande ?>" class="btn btn-secondary">
            Terminer
        </a>

    </div>

</div>

<script nonce="<?= htmlspecialchars($csp_nonce ?? '', ENT_QUOTES, 'UTF-8') ?>">
(() => {
    const listeProduits = document.getElementById('liste-produits');
    const boutonAjouter = document.getElementById('ajouter-produit');

    if (!listeProduits || !boutonAjouter) {
        return;
    }

    let compteurProduits = document.querySelectorAll('.ligne-produit').length || 1;

    const formatPrix = (montant) =>
        Number(montant || 0).toLocaleString('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });

    const creerBoutonSupprimer = (ligne) => {
        const bouton = document.createElement('button');
        bouton.type = 'button';
        bouton.className = 'btn btn-danger btn-supprimer-ligne mt-2';
        bouton.textContent = 'Supprimer cette ligne';

        bouton.addEventListener('click', () => {
            ligne.remove();
        });

        return bouton;
    };

    const reinitialiserLigne = (ligne, index) => {
        const select = ligne.querySelector('select');
        const quantiteInput = ligne.querySelector('input[type="number"]');
        const prixAffiche = ligne.querySelector('.prix-affiche');

        if (select) {
            select.name = `produits[${index}][id_produit]`;
            select.value = '';
        }

        if (quantiteInput) {
            quantiteInput.name = `produits[${index}][quantite]`;
            quantiteInput.value = 1;
        }

        if (prixAffiche) {
            prixAffiche.value = formatPrix(0);
        }

        ligne.querySelectorAll('.btn-supprimer-ligne').forEach((btn) => btn.remove());
        ligne.appendChild(creerBoutonSupprimer(ligne));
    };

    boutonAjouter.addEventListener('click', () => {
        const premiereLigne = listeProduits.querySelector('.ligne-produit');
        if (!premiereLigne) {
            return;
        }

        const nouvelleLigne = premiereLigne.cloneNode(true);
        reinitialiserLigne(nouvelleLigne, compteurProduits);
        listeProduits.appendChild(nouvelleLigne);
        compteurProduits++;
    });

    listeProduits.addEventListener('change', (event) => {
        const select = event.target.closest('.select-produit');
        if (!select) {
            return;
        }

        const ligne = select.closest('.ligne-produit');
        const prixAffiche = ligne?.querySelector('.prix-affiche');
        if (!prixAffiche) {
            return;
        }

        const optionSelectionnee = select.options[select.selectedIndex];
        const prixUnitaire = Number(optionSelectionnee?.dataset.prix || 0);
        const quantite = Number(ligne.querySelector('input[type="number"]')?.value || 1);

        prixAffiche.value = formatPrix(prixUnitaire * quantite);
    });
})();
</script>