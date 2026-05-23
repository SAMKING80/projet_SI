<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>ScolarArchiv - Créer un compte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center bg-light" style="min-height: 100vh;">

<div class="container" style="max-width: 500px;">
    <div class="card shadow border-0">
        <div class="card-body p-4">
            <h3 class="fw-bold text-primary text-center mb-3">ScolarArchiv</h3>
            <p class="text-muted text-center small mb-4">Création d'un compte agent d'établissement</p>

            <?php if (isset($_GET['error']) && $_GET['error'] === 'email_exists'): ?>
    <div class="alert alert-danger py-2 small fw-semibold" role="alert">
        ⚠️ Erreur : Cette adresse email institutionnelle est déjà attribuée à un compte.
    </div>
<?php endif; ?>


            <form method="POST" action="index.php?action=creer_compte">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nom complet</label>
                    <input type="text" class="form-control" name="nom" placeholder="Ex: Ramatou Abdou" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Adresse Email Institutionnelle</label>
                    <input type="email" class="form-control" name="email" placeholder="nom@ecole.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Mot de passe</label>
                    <input type="password" class="form-control" name="password" minlength="6" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Service d'affectation / Rôle</label>
                    <select class="form-select" name="role" required>
                        <option value="scolarite">Service Scolarité (Agent)</option>
                        <option value="archiviste">Service Archives (Gestionnaire)</option>
                    </select>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold">Enregistrer le profil</button>
                    <a href="index.php?action=login" class="btn btn-link btn-sm text-secondary">Retour à l'authentification</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
