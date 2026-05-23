<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>ScolarArchiv - Bordereaux</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 py-3 px-4">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-bold text-uppercase" href="index.php">📦 Suivi des transferts <span class="fw-light text-muted">| Bordereaux</span></a>
        <a href="index.php" class="btn btn-sm btn-outline-light">← Registre Central</a>
    </div>
</nav>

<div class="container">
    
    <!-- MODIFICATION 1 : AJOUT DE LA BARRE DE FILTRAGE PAR DATE -->
    <div class="bg-white p-3 rounded shadow-sm border mb-4 d-flex align-items-center gap-3">
        <div style="flex: 1;">
            <label for="filterBordereauDate" class="form-label small fw-bold text-muted text-uppercase mb-1">Filtrer par date de versement</label>
            <div class="input-group">
                <input type="date" id="filterBordereauDate" class="form-control">
                <button class="btn btn-outline-secondary" type="button" id="clearDateFilter" title="Effacer le filtre">🔄 Réinitialiser</button>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Bordereaux de Versement Générés</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>N° Bordereau</th>
                        <th>Date de versement</th>
                        <th>Agent Responsable</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($listeBordereaux)): ?>
                        <?php foreach($listeBordereaux as $b): ?>
                        
                        <!-- MODIFICATION 2 : EXTRACTION DE LA DATE UNIQUE POUR LE JAVASCRIPT -->
                        <?php $dateBrute = date('Y-m-d', strtotime($b['date_versement'])); ?>
                        
                        <!-- MODIFICATION 3 : INJECTION DES REPERES DANS LA LIGNE TR -->
                        <tr class="bordereau-row" data-date="<?= $dateBrute ?>">
                            <td><span class="font-monospace fw-bold text-primary"><?= htmlspecialchars($b['numero_bordereau']) ?></span></td>
                            <td><?= date('d/m/Y à H:i', strtotime($b['date_versement'])) ?></td>
                            <td><?= htmlspecialchars($b['agent_nom'] ?? 'Inconnu') ?></td>
                            <td class="text-end">
                                <a href="index.php?action=detail_bordereau&id=<?= $b['id_bordereau'] ?>" class="btn btn-sm btn-warning fw-semibold">
                                    🔍 Consulter les détails
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center py-4 text-muted">Aucun versement n'a été effectué pour le moment.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODIFICATION 4 : CHARGEMENT DU SCRIPT EN BAS DE PAGE -->
<script src="assets/app.js" defer></script>
</body>
</html>
