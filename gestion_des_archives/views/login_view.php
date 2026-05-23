<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScolarArchiv - Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center bg-light" style="min-height: 100vh;">

<div class="container" style="max-width: 450px;">
    <div class="card shadow border-0">
        <div class="card-body p-4 text-center">
            <div class="mb-4">
                <h3 class="fw-bold text-primary">ScolarArchiv</h3>
                <p class="text-muted small">Gestion et Archivage du domaine Scolarité</p>
            </div>

            <!-- Affichage des erreurs d'authentification -->
            <?php if (isset($_GET['error']) && $_GET['error'] === 'auth_failed'): ?>
                <div class="alert alert-danger py-2 small" role="alert">
                    Identifiants incorrects ou compte inexistant.
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['status']) && $_GET['status'] === 'account_created'): ?>
    <div class="alert alert-success py-2 small" role="alert">
        Votre compte a bien été créé ! Vous pouvez vous connecter.
    </div>
<?php endif; ?>
            
            <?php if (isset($_GET['error']) && $_GET['error'] === 'required'): ?>
                <div class="alert alert-warning py-2 small" role="alert">
                    Veuillez vous connecter pour accéder à l'application.
                </div>
            <?php endif; ?>


            <form method="POST" action="index.php?action=connexion">
                <!-- Champ Email -->
                <div class="form-floating mb-3 text-start">
                    <input type="email" class="form-control" id="email" name="email" placeholder="nom@ecole.com" required>
                    <label for="email">Adresse Email Professionnelle</label>
                </div>

                <!-- Champ Mot de passe -->
                <div class="form-floating mb-4 text-start">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required>
                    <label for="password">Mot de passe</label>
                </div>
                <div class="card-footer bg-white text-center py-3 border-0">
    <span class="text-muted small">Nouveau sur l'application ? </span>
    <a href="index.php?action=inscription" class="fw-semibold text-primary text-decoration-none small">Créer un compte agent</a>
</div>

                <!-- Bouton de validation -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg fw-semibold fs-6">Se connecter</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
