<?php
$clients = $clients ?? [];
$commandes = $commandes ?? [];
$produits = $produits ?? [];

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['auth_user']['role'] ?? null;
$canDeletePermanently = ($role === 'ADMINISTRATEUR');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corbeille</title>
</head>
<body>

    <header>
        <h1>Corbeille</h1>
        <p>Retrouvez ici les clients, commandes et produits supprimés.</p>
        <a href="/dashboard">Retour au tableau de bord</a>
    </header>

    <main>

        <section>
            <h2>Clients supprimés</h2>

            <?php if (!empty($clients)): ?>
                <table border="1" cellpadding="8">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Date de suppression</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td><?= $client['id'] ?></td>
                                <td><?= htmlspecialchars($client['nom'] ?? '') ?></td>
                                <td><?= htmlspecialchars($client['email'] ?? '') ?></td>
                                <td><?= htmlspecialchars($client['telephone'] ?? '') ?></td>
                                <td><?= htmlspecialchars($client['deleted_at'] ?? '') ?></td>
                                <td>
                                    <form method="POST" action="/corbeille/restaurer/client/<?= (int) $client['id'] ?>" style="display:inline;">
                                        <button type="submit">Restaurer</button>
                                    </form>

                                    <?php if ($canDeletePermanently): ?>
                                        <form method="POST"
                                            action="/corbeille/supprimer-definitivement/client/<?= (int) $client['id'] ?>"
                                            style="display:inline;"
                                            onsubmit="return confirm('Attention ! Cette suppression sera définitive. Voulez-vous continuer ?');">
                                            <button type="submit">Supprimer définitivement</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Aucun client supprimé.</p>
            <?php endif; ?>
        </section>

        <section>
            <h2>Commandes supprimées</h2>

            <?php if (!empty($commandes)): ?>
                <table border="1" cellpadding="8">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Référence</th>
                            <th>ID client</th>
                            <th>Date de commande</th>
                            <th>Date de suppression</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $commande): ?>
                            <tr>
                                <td><?= $commande['id'] ?></td>
                                <td><?= htmlspecialchars($commande['reference'] ?? '') ?></td>
                                <td><?= $commande['id_client'] ?></td>
                                <td><?= htmlspecialchars($commande['date_commande'] ?? '') ?></td>
                                <td><?= htmlspecialchars($commande['deleted_at'] ?? '') ?></td>
                                <td>
                                    <form method="POST" action="/corbeille/restaurer/commande/<?= (int) $commande['id'] ?>" style="display:inline;">
                                        <button type="submit">Restaurer</button>
                                    </form>

                                    <?php if ($canDeletePermanently): ?>
                                        <form method="POST"
                                            action="/corbeille/supprimer-definitivement/commande/<?= (int) $commande['id'] ?>"
                                            style="display:inline;"
                                            onsubmit="return confirm('Attention ! Cette commande et ses lignes seront définitivement supprimées. Voulez-vous continuer ?');">
                                            <button type="submit">Supprimer définitivement</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Aucune commande supprimée.</p>
            <?php endif; ?>
        </section>

        <section>
            <h2>Produits supprimés</h2>

            <?php if (!empty($produits)): ?>
                <table border="1" cellpadding="8">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Code</th>
                            <th>Nom</th>
                            <th>Prix unitaire</th>
                            <th>Date de suppression</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produits as $produit): ?>
                            <tr>
                                <td><?= $produit['id'] ?></td>
                                <td><?= htmlspecialchars($produit['code'] ?? '') ?></td>
                                <td><?= htmlspecialchars($produit['nom'] ?? '') ?></td>
                                <td><?= htmlspecialchars((string) ($produit['prix_unitaire'] ?? '')) ?></td>
                                <td><?= htmlspecialchars($produit['deleted_at'] ?? '') ?></td>
                                <td>
                                    <form method="POST" action="/corbeille/restaurer/produit/<?= (int) $produit['id'] ?>" style="display:inline;">
                                        <button type="submit">Restaurer</button>
                                    </form>

                                    <?php if ($canDeletePermanently): ?>
                                        <form method="POST"
                                            action="/corbeille/supprimer-definitivement/produit/<?= (int) $produit['id'] ?>"
                                            style="display:inline;"
                                            onsubmit="return confirm('Attention ! Cette suppression sera définitive. Voulez-vous continuer ?');">
                                            <button type="submit">Supprimer définitivement</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Aucun produit supprimé.</p>
            <?php endif; ?>
        </section>

    </main>

</body>
</html>