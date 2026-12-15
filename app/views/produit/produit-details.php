<?php
$typesProduits = $type_produit ?? [];
$produit = $produit ?? null;

// Indexe les types par ID pour résoudre id_type_produit -> libelle
$typesParId = [];
foreach ($typesProduits as $type) {
    $typeId      = is_array($type) ? ($type['id'] ?? null) : ($type->id ?? null);
    $typeLibelle = is_array($type) ? ($type['libelle'] ?? '') : ($type->libelle ?? '');
    if ($typeId !== null) {
        $typesParId[(int) $typeId] = (string) $typeLibelle;
    }
}

$id            = is_array($produit) ? ($produit['id'] ?? '') : ($produit->id ?? '');
$code          = is_array($produit) ? ($produit['code'] ?? '') : ($produit->code ?? '');
$nom           = is_array($produit) ? ($produit['nom'] ?? '') : ($produit->nom ?? '');
$idTypeProduit = is_array($produit) ? ($produit['id_type_produit'] ?? null) : ($produit->id_type_produit ?? null);
$typeDirect    = is_array($produit) ? ($produit['type_libelle'] ?? ($produit['libelle'] ?? null)) : ($produit->type_libelle ?? ($produit->libelle ?? null));
$description   = is_array($produit) ? ($produit['description'] ?? '') : ($produit->description ?? '');
$prixUnitaire  = is_array($produit) ? ($produit['prix_unitaire'] ?? 0) : ($produit->prix_unitaire ?? 0);

if ($typeDirect !== null && $typeDirect !== '') {
    $typeLibelle = (string) $typeDirect;
} elseif ($idTypeProduit !== null && isset($typesParId[(int) $idTypeProduit])) {
    $typeLibelle = $typesParId[(int) $idTypeProduit];
} else {
    $typeLibelle = $idTypeProduit !== null ? (string) $idTypeProduit : '—';
}

$prixFormate = number_format((float) $prixUnitaire, 2, ',', ' ');

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/clients.css">
    <link rel="stylesheet" href="/assets/produits.css">
    <title>Détails du produit<?= $nom !== '' ? ' - ' . htmlspecialchars((string) $nom, ENT_QUOTES, 'UTF-8') : '' ?></title>
</head>
<body>
    <div class="page-header">
        <div class="title-block">
            <h1>Détails du produit</h1>
            <nav aria-label="Fil d’Ariane">
                <ol class="breadcrumb">
                    <li><a href="/produits">Liste des produits</a></li>
                    <li aria-current="page">Détails du produit</li>
                </ol>
            </nav>
        </div>
        <div class="header-actions">
            <a class="btn-back" href="<?= htmlspecialchars('/produits', ENT_QUOTES, 'UTF-8') ?>">&larr; Retour</a>
        </div>
    </div>

    <main class="detail-card">
        <div class="detail-row">
            <div class="detail-label">ID</div>
            <div class="detail-value"><?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Code</div>
            <div class="detail-value"><?= htmlspecialchars($code !== '' ? (string) $code : '—', ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Nom</div>
            <div class="detail-value"><?= htmlspecialchars($nom !== '' ? (string) $nom : '—', ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Type de produit</div>
            <div class="detail-value"><?= htmlspecialchars($typeLibelle !== '' ? $typeLibelle : '—', ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Prix unitaire</div>
            <div class="detail-value"><?= htmlspecialchars($prixFormate, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Description</div>
            <div class="detail-value"><?= htmlspecialchars($description !== '' ? (string) $description : 'Aucune description.', ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    </main>

    <script nonce="<?= htmlspecialchars((string) ($csp_nonce ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        (() => {
            document.addEventListener('submit', (event) => {
                if (event.target.matches('.delete-form') && !window.confirm('Confirmer la suppression de ce produit ?')) {
                    event.preventDefault();
                }
            });
        })();
    </script>
</body>
</html>