<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>ScolarArchiv - Administration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 py-3 px-4">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-bold text-uppercase" href="index.php">🏛️ Espace Admin <span class="fw-light text-muted">| Sécurité</span></a>
        <a href="index.php" class="btn btn-sm btn-outline-light">← Tableau de Bord</a>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="row">
        <!-- Liste des utilisateurs et modification de rôle -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold">Droits & Agents</h5></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr><th>Nom / Email</th><th>Rôle</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($utilisateurs as $u): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($u['nom']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($u['email']) ?></small></td>
                                    <td><span class="badge bg-secondary"><?= strtoupper($u['role']) ?></span></td>
                                    <td>
    <!-- Formulier de modification affichant l'email pour l'administrateur -->
    <!-- Formulaire de modification affichant l'email pour l'administrateur -->
<form method="POST" action="index.php?action=modifier_utilisateur" class="d-flex flex-column gap-2 bg-light p-2 rounded border">
    <input type="hidden" name="id_utilisateur" value="<?= $u['id_utilisateur'] ?>">
    <input type="hidden" name="nom" value="<?= htmlspecialchars($u['nom']) ?>">
    <!-- AJOUT : Envoi de l'email au contrôleur pour le registre de sécurité -->
    <input type="hidden" name="email" value="<?= htmlspecialchars($u['email']) ?>">
    
    <div class="input-group input-group-sm">
        <span class="input-group-text bg-white text-muted" style="font-size: 0.8rem;">Agent :</span>
        <input type="text" class="form-control form-control-sm text-secondary bg-white" value="<?= htmlspecialchars($u['email']) ?>" readonly disabled>
    </div>

    <div class="d-flex gap-1">
        <select name="role" class="form-select form-select-sm">
            <option value="scolarite" <?= $u['role']=='scolarite'?'selected':'' ?>>Scolarité</option>
            <option value="archiviste" <?= $u['role']=='archiviste'?'selected':'' ?>>Archiviste</option>
            <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
        </select>
        <button type="submit" class="btn btn-success btn-sm" title="Enregistrer les modifications">Mettre à jour 💾</button>
    </div>
</form>

</td>

                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Journal de traçabilité d'activité (Audit Trail) -->
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold">Registre de sécurité (Activités système)</h5></div>
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-hover mb-0 align-middle" style="font-size:0.9rem;">
                        <thead class="sticky-top bg-white">
                            <tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Détails réglementaires</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($logs as $log): ?>
                            <tr>
                                <td><small class="text-muted"><?= date('d/m/H:i', strtotime($log['date_action'])) ?></small></td>
                                <td><strong><?= htmlspecialchars($log['nom'] ?? 'Système Automatique') ?></strong></td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($log['action_effectuee']) ?></span></td>
                                <td><span class="text-secondary"><?= htmlspecialchars($log['details']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
