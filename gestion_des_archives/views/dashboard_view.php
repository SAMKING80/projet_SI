<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>ScolarArchiv - Espace de Travail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- En-tête aérée (Exigence 4) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 py-3 px-4">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-bold tracking-wide text-uppercase" href="index.php">
            🏛️ Service Scolarité <span class="fw-light text-muted">| Archivage</span>
        </a>
        
        <div class="d-flex align-items-center">
            <div class="text-white text-end border-end pe-3 me-3 border-secondary">
                <span class="d-block text-muted" style="font-size: 0.75rem; text-transform: uppercase;">Agent Connected</span>
                <span class="fw-bold text-light"><?= htmlspecialchars($_SESSION['user_nom']) ?></span>
                <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-50 ms-2" style="font-size: 0.7rem;">
                    <?= strtoupper(htmlspecialchars($_SESSION['user_role'])) ?>
                </span>
            </div>
            
            <div class="py-1">
                <a href="index.php?action=deconnexion" class="btn btn-sm btn-outline-danger px-3 font-monospace fw-bold">
                    Déconnexion →
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    
    <!-- Alerte dynamique -->
    <?php if (isset($_GET['status']) && $_GET['status'] === 'created'): ?>
        <div class="alert alert-success shadow-sm" role="alert">✓ Nouveau document ajouté avec succès !</div>
    <?php endif; ?>

    <!-- Liens de navigation et bouton de calcul (Correction de la balise de fermeture) -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <?php if ($_SESSION['user_role'] === 'archiviste'): ?>
            <a href="index.php?action=bordereaux" class="btn btn-outline-primary btn-sm fw-semibold">📦 Voir tous les Bordereaux</a>
            <?php endif; ?>
            <?php if ($_SESSION['user_role'] === 'admin'): ?>
                <a href="index.php?action=bordereaux" class="btn btn-outline-primary btn-sm fw-semibold">📦 Voir tous les Bordereaux</a>
                <a href="index.php?action=utilisateurs" class="btn btn-outline-danger btn-sm fw-semibold ms-2">🛡️ Gestion Utilisateurs & Sécurité</a>
            <?php endif; ?>
        </div>
        
        <form method="POST" action="index.php?action=dashboard">
             <button type="submit" name="action_calcul" class="btn btn-secondary btn-sm">🔄 Recalculer les DUA</button>
        </form>
    </div>

    <!-- BLOC DE RECHERCHE ET FILTRAGE : Sorti et placé proprement au-dessus de la carte du tableau -->
    <div class="row g-2 mb-4 bg-white p-3 rounded shadow-sm border">
        <div class="col-md-8">
            <label for="searchDocument" class="form-label small fw-bold text-muted text-uppercase mb-1">Rechercher un document</label>
            <input type="text" id="searchDocument" class="form-control" placeholder="Tapez le nom d'un document scolaire (ex: Bulletin, Inscription...)">
        </div>
        <div class="col-md-4">
            <label for="filterStatus" class="form-label small fw-bold text-muted text-uppercase mb-1">Filtrer par cycle de vie</label>
            <select id="filterStatus" class="form-select">
                <option value="TOUT">Tous les statuts</option>
                <option value="Courant">Archives Courantes</option>
                <option value="Intermediaire">Archives Intermédiaires</option>
                <option value="A_Detruire">À Détruire</option>
            </select>
        </div>
    </div>

    <!-- CARTE PRINCIPALE : Contient uniquement le titre du registre et son tableau associé -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
            <h5 class="mb-0 fw-bold">Registre Documentaire</h5>
            <a href="index.php?action=ajouter" class="btn btn-success btn-sm fw-semibold">+ Ajouter un document</a>
        </div>
        
        <form method="POST" id="batchForm">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px; text-align: center;">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th>Intitulé du Document</th>
                            <th>Catégorie Métier</th>
                            <th>Date Production</th>
                            <th>Âge Archivistique</th>
                            <th>Localisation</th>
                            <th>Sort Final</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listeDocuments as $doc): ?>
                        <!-- CORRECTION SYNTAXE : Ajout du guillemet de fermeture sur l'attribut data-status -->
                        <tr class="document-row" data-status="<?= htmlspecialchars($doc['statut_age']) ?>">
                            <td style="text-align: center;">
                                <input type="checkbox" class="form-check-input doc-checkbox" name="documents_selectionnes[]" value="<?= $doc['id_document'] ?>" data-status="<?= $doc['statut_age'] ?>">
                            </td>
                            <!-- Utilisation harmonisée de la classe doc-title demandée par le JavaScript -->
                            <td class="doc-title fw-bold"><?= htmlspecialchars($doc['titre']) ?></td>
                            <td><?= htmlspecialchars($doc['categorie']) ?></td>
                            <td><?= date('d/m/Y', strtotime($doc['date_creation'])) ?></td>
                            <td>
                                <?php 
                                    $badge = 'badge-courant';
                                    if ($doc['statut_age'] === 'Intermediaire') $badge = 'badge-intermediaire';
                                    if ($doc['statut_age'] === 'Definitif') $badge = 'badge-definitif';
                                    if ($doc['statut_age'] === 'A_Detruire') $badge = 'badge-destruction';
                                ?>
                                <span class="badge <?= $badge ?>"><?= $doc['statut_age'] ?></span>
                            </td>
                            <td><small class="text-muted"><?= htmlspecialchars($doc['emplacement_physique']) ?></small></td>
                            <td><span class="badge bg-light text-dark border"><?= $doc['sort_final'] ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-3 bg-light d-flex justify-content-end border-top">
                <button type="submit" name="action_verser" class="btn btn-warning btn-sm fw-semibold">📦 Générer Bordereau de Versement</button>
            </div>
        </form>
    </div>
</div>

<script src="assets/app.js"></script>
</body>
</html>
