<?php

$isEdit = isset($commande) && !empty($commande['id']);

$commande = $commande ?? [];
$clients = $clients ?? [];
$gestionnaires = $gestionnaires ?? [];

$reference = $isEdit ? $commande['reference'] : '';
$idClient = $isEdit ? $commande['id_client'] : '';
$idGestionnaire = $isEdit ? ($commande['id_gestionnaire'] ?? '') : '';
$dateCommande = $isEdit ? $commande['date_commande'] : date('Y-m-d');
$remarques = $isEdit ? ($commande['remarques'] ?? '') : '';

?>
<?php include __DIR__ . '/../partials/network-resilience.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2><?= $isEdit ? 'Modifier une commande' : 'Créer une commande' ?></h2>
            <nav aria-label="Fil d'Ariane">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="/commande">Liste des commandes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?= $isEdit ? 'Modifier une commande' : 'Créer une commande' ?>
                    </li>
                </ol>
            </nav>
        </div>

        <a href="/commande" class="btn btn-secondary">
            Retour à la liste
        </a>

    </div>

    <div class="card">

        <div class="card-body">

            <form
                method="POST"
                action="<?= $isEdit
                    ? '/commande/update/' . $commande['id']
                    : '/commande/create' ?>"
            >

                <!-- Référence -->
                <div class="mb-3">

                    <label for="reference" class="form-label">
                        Référence
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="reference"
                        name="reference"
                        value="<?= htmlspecialchars($reference) ?>"
                        placeholder="Exemple : CMD-001"
                        required
                    >

                </div>

                <!-- Client -->
                <div class="mb-3">

                    <label for="id_client" class="form-label">
                        Client
                    </label>

                    <select
                        class="form-select"
                        id="id_client"
                        name="id_client"
                        required
                    >

                        <option value="">-- Choisir un client --</option>

                        <?php foreach ($clients as $client): ?>

                            <option
                                value="<?= $client['id'] ?>"
                                <?= $idClient == $client['id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($client['nom']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <!-- Gestionnaire -->
                <div class="mb-3">

                    <label for="id_gestionnaire" class="form-label">
                        Gestionnaire
                    </label>

                    <select
                        class="form-select"
                        id="id_gestionnaire"
                        name="id_gestionnaire"
                        required
                    >

                        <option value="">-- Choisir un gestionnaire --</option>

                        <?php foreach ($gestionnaires as $gestionnaire): ?>

                            <option
                                value="<?= $gestionnaire['id'] ?>"
                                <?= $idGestionnaire == $gestionnaire['id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($gestionnaire['username']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <!-- Date -->
                <div class="mb-3">

                    <label for="date_commande" class="form-label">
                        Date de commande
                    </label>

                    <input
                        type="date"
                        class="form-control"
                        id="date_commande"
                        name="date_commande"
                        value="<?= htmlspecialchars($dateCommande) ?>"
                        required
                    >

                </div>

                <!-- Remarques -->
                <div class="mb-3">

                    <label for="remarques" class="form-label">
                        Remarques
                    </label>

                    <textarea
                        class="form-control"
                        id="remarques"
                        name="remarques"
                        rows="4"
                        placeholder="Ajouter des remarques..."
                    ><?= htmlspecialchars($remarques) ?></textarea>

                </div>

                <!-- Boutons -->
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">

                        <?= $isEdit ? 'Enregistrer les modifications' : 'Continuer vers les produits' ?>

                    </button>

                    <a href="/commande" class="btn btn-outline-secondary">
                        Annuler
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>