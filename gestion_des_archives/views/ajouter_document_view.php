<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScolarArchiv - Ajouter un Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- En-tête identique au Dashboard (Aérée et segmentée) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 py-3 px-4">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <!-- Section Gauche : Identité de la WebApp -->
        <a class="navbar-brand fw-bold tracking-wide text-uppercase" href="index.php">
            🏛️ Service Scolarité <span class="fw-light text-muted">| Archivage</span>
        </a>
        
        <!-- Section Droite : Sessions et Actions bien séparées -->
        <div class="d-flex align-items-center">
            <!-- Bloc Profil de l'agent -->
            <div class="text-white text-end border-end pe-3 me-3 border-secondary">
                <span class="d-block text-muted" style="font-size: 0.75rem; text-transform: uppercase;">Agent Connecté</span>
                <span class="fw-bold text-light"><?= htmlspecialchars($_SESSION['user_nom']) ?></span>
                <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-50 ms-2" style="font-size: 0.7rem;">
                    <?= strtoupper(htmlspecialchars($_SESSION['user_role'])) ?>
                </span>
            </div>
            
            <!-- Bouton de sortie isolé -->
            <div class="py-1">
                <a href="index.php" class="btn btn-sm btn-outline-danger px-3 font-monospace fw-bold">
                     ← Retour au Registre
                </a>
            </div>
        </div>
    </div>
</nav>


<div class="container" style="max-width: 700px;">
    

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="mb-0 text-dark fw-bold">Verser une nouvelle pièce au registre</h5>
        </div>
        <div class="card-body p-4">
            
            <form method="POST" action="index.php?action=enregistrer">
                
                <!-- Titre du document -->
                <div class="mb-3">
                    <label for="titre" class="form-label fw-semibold">Intitulé / Titre du document</label>
                    <input type="text" class="form-control" id="titre" name="titre" placeholder="Ex: PV de délibération Licence 3 - Informatique" required>
                    <div class="form-text">Soyez précis pour faciliter les futures recherches.</div>
                </div>

                <!-- Sélection de la Catégorie Métier -->
                <div class="mb-3">
                    <label for="id_categorie" class="form-label fw-semibold">Catégorie documentaire (Tableau de Gestion)</label>
                    <select class="form-select" id="id_categorie" name="id_categorie" required>
                        <option value="" selected disabled>-- Choisir une catégorie --</option>
                         <?php if (!empty($categories)): ?>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id_categorie'] ?>"><?= htmlspecialchars($cat['libelle']) ?></option>
        <?php endforeach; ?>
    <?php else: ?>
        <option value="" disabled class="text-danger">⚠️ Aucune catégorie trouvée en base de données !</option>
    <?php endif; ?>
                    </select>
                    <div class="form-text text-info">La DUA et le Sort Final s'appliqueront automatiquement selon ce choix.</div>
                </div>

                <!-- Date de production -->
                <div class="mb-3">
                    <label for="date_creation" class="form-label fw-semibold">Date de production / signature</label>
                    <input type="date" class="form-control" id="date_creation" name="date_creation" max="<?= date('Y-m-d') ?>" required>
                </div>

                <!-- Emplacement initial -->
                <div class="mb-4">
                    <label for="emplacement_physique" class="form-label fw-semibold">Localisation physique initiale</label>
                    <input type="text" class="form-control" id="emplacement_physique" name="emplacement_physique" value="Bureau Scolarité - Armoire A" required>
                </div>

                <!-- Boutons d'action -->
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-light px-4">Réinitialiser</button>
                    <button type="submit" class="btn btn-primary px-4">Enregistrer le document</button>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
