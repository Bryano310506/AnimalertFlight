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
    <title>Détails du produit<?= $nom !== '' ? ' - ' . htmlspecialchars((string) $nom, ENT_QUOTES, 'UTF-8') : '' ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
            background-color: #f8f9fa;
            color: #212529;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }
        .page-header h1 {
            margin: 0;
        }
        .title-block {
            flex: 1;
        }
        .breadcrumb {
            margin: 6px 0 0;
            padding: 0;
            color: #6c757d;
            font-size: 14px;
            list-style: none;
        }
        .breadcrumb li {
            display: inline;
        }
        .breadcrumb li + li::before {
            content: ' / ';
            color: #6c757d;
        }
        .breadcrumb a {
            color: #0d6efd;
        }
        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-back {
            display: inline-block;
            padding: 9px 16px;
            background-color: #6c757d;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
        }
        .btn-back:hover {
            background-color: #5c636a;
        }
        .btn-edit {
            display: inline-block;
            padding: 9px 16px;
            background-color: #0d6efd;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
        }
        .btn-edit:hover {
            background-color: #0b5ed7;
        }
        .delete-form {
            display: inline;
            margin: 0;
        }
        .btn-delete {
            display: inline-block;
            padding: 9px 16px;
            border: 0;
            background-color: #dc3545;
            color: #ffffff;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
            cursor: pointer;
        }
        .btn-delete:hover {
            background-color: #bb2d3b;
        }
        .detail-card {
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 20px 24px;
            max-width: 780px;
        }
        .detail-row {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .detail-row:last-child {
            border-bottom: 0;
        }
        .detail-label {
            font-weight: bold;
            color: #495057;
        }
        .detail-value {
            color: #212529;
            white-space: pre-line;
        }
    </style>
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