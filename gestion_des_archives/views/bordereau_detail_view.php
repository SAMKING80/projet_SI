<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail Bordereau - <?= htmlspecialchars($bordereau['numero_bordereau']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5" style="max-width: 850px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="index.php?action=bordereaux" class="btn btn-sm btn-secondary">← Retour aux bordereaux</a>
        <button onclick="window.print()" class="btn btn-sm btn-outline-dark">🖨️ Imprimer l'arrêté</button>
    </div>

    <div class="card shadow border-0 p-4 bg-white">
        <div class="text-center border-bottom pb-4 mb-4">
            <h2 class="fw-bold mb-1">BORDEREAU DE VERSEMENT</h2>
            <h5 class="text-muted font-monospace"><?= htmlspecialchars($bordereau['numero_bordereau']) ?></h5>
        </div>

        <div class="row mb-4 bg-light p-3 rounded">
            <div class="col-6">
                <span class="text-muted d-block text-uppercase small">Date d'édition</span>
                <strong><?= date('d/m/Y à H:i', strtotime($bordereau['date_versement'])) ?></strong>
            </div>
            <div class="col-6 text-end">
                <span class="text-muted d-block text-uppercase small">Agent de versement</span>
                <strong><?= htmlspecialchars($bordereau['agent_nom'] ?? 'Non spécifié') ?></strong>
            </div>
        </div>

        <h6 class="fw-bold mb-3">Documents inclus et transférés sous la responsabilité du Dépôt Central :</h6>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Intitulé du document</th>
                        <th>Catégorie métier</th>
                        <th>Production</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($documents as $doc): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($doc['titre']) ?></strong></td>
                        <td><?= htmlspecialchars($doc['categorie']) ?></td>
                        <td><?= date('d/m/Y', strtotime($doc['date_creation'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="row mt-5 pt-4 border-top text-center" style="font-size: 0.85rem;">
            <div class="col-6">Signature Service Scolarité (Cédant)</div>
            <div class="col-6">Signature Service Archives (Preneur)</div>
        </div>
    </div>
</div>
</body>
</html>
