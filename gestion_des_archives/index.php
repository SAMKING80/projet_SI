<?php
session_start();

require_once 'config/config.php';
require_once 'models/DocumentManager.php';

$manager = new DocumentManager($pdo);
$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

// 1. TRAITEMENT DES FORMULAIRES (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if ($action === 'connexion') {
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $user = $manager->Authentifier($email, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id_utilisateur'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_role'] = $user['role'];
            
            $manager->EnregistrerLog($user['id_utilisateur'], "Connexion", "L'utilisateur s'est connecté.");
            header('Location: index.php?action=dashboard');
            exit;
        } else {
            header('Location: index.php?action=login&error=auth_failed');
            exit;
        }
    }

    if ($action === 'creer_compte') {
        $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $role = isset($_POST['role']) ? $_POST['role'] : 'scolarite';

        if (!empty($nom) && !empty($email) && !empty($password)) {
            // [CORRECTION - Exigence 4] : Vérification de doublon d'email avant insertion
            if ($manager->EmailExisteDeja($email)) {
                header('Location: index.php?action=inscription&error=email_exists');
                exit;
            }
            
            $manager->EnregistrerUtilisateur($nom, $email, $password, $role);
            header('Location: index.php?action=login&status=account_created');
            exit;
        } else {
            header('Location: index.php?action=inscription&error=champs_invalides');
            exit;
        }
    }

    // --- TOUTES LES ACTIONS POST SUIVANTES REQUIÈRENT UNE SESSION ---
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?action=login&error=required');
        exit;
    }

    // [AJOUT - Exigence 2] Sauvegarde des modifications d'un utilisateur par l'admin
     // Sauvegarde des modifications d'un utilisateur par l'admin
    if ($action === 'modifier_utilisateur') {
        if ($_SESSION['user_role'] !== 'admin') { die("Accès refusé."); }
        $id_u = intval($_POST['id_utilisateur']);
        $nom_u = trim($_POST['nom']);
        $role_u = $_POST['role'];
        // Récupération de l'email envoyé par le formulaire
        $email_u = isset($_POST['email']) ? trim($_POST['email']) : 'Inconnu';
        
        $manager->ModifierUtilisateur($id_u, $nom_u, $role_u);
        
        // CORRECTION : Remplacement de l'ID par l'adresse email dans les détails du journal de sécurité
        $manager->EnregistrerLog(
            $_SESSION['user_id'], 
            "Modif Utilisateur", 
            "Modification des droits de l'agent : " . htmlspecialchars($email_u) . " (Nouveau rôle : " . strtoupper($role_u) . ")"
        );
        
        header('Location: index.php?action=utilisateurs&status=user_updated');
        exit;
    }


    if (isset($_POST['action_calcul'])) {
        $manager->MettreAJourCyclesDeVie();
        $manager->EnregistrerLog($_SESSION['user_id'], "Calcul DUA", "Mise à jour globale automatique des âges d'archives.");
        header('Location: index.php?status=updated');
        exit;
    }

    if (isset($_POST['action_verser']) && !empty($_POST['documents_selectionnes'])) {
        $manager->CreerBordereauVersement($_POST['documents_selectionnes']);
        header('Location: index.php?status=versed');
        exit;
    }

    if ($action === 'enregistrer') {
        $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
        $date_creation = isset($_POST['date_creation']) ? $_POST['date_creation'] : '';
        $id_categorie = isset($_POST['id_categorie']) ? intval($_POST['id_categorie']) : 0;
        $emplacement = isset($_POST['emplacement_physique']) ? trim($_POST['emplacement_physique']) : 'Bureau Scolarité';

        if (!empty($titre) && !empty($date_creation) && $id_categorie > 0) {
            $manager->AjouterDocument($titre, $date_creation, $id_categorie, $emplacement);
            header('Location: index.php?status=created');
            exit;
        } else {
            header('Location: index.php?action=ajouter&error=champs_invalides');
            exit;
        }
    }
}

// 2. ROUTAGE D'AFFICHAGE DES PAGES (GET)
if ($action === 'login') {
    if (isset($_SESSION['user_id'])) { header('Location: index.php?action=dashboard'); exit; }
    require_once 'views/login_view.php';
    exit;
}

if ($action === 'inscription') {
    if (isset($_SESSION['user_id'])) { header('Location: index.php?action=dashboard'); exit; }
    require_once 'views/register_view.php';
    exit;
}

if ($action === 'deconnexion') {
    if (isset($_SESSION['user_id'])) { $manager->EnregistrerLog($_SESSION['user_id'], "Déconnexion", "L'utilisateur s'est déconnecté."); }
    session_destroy();
    header('Location: index.php?action=login');
    exit;
}

// --- PROTECTION SÉCURITÉ GLOBALE GET ---
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?action=login&error=required');
    exit;
}

// [AJOUT - Exigence 2] Page d'administration des utilisateurs et logs
if ($action === 'utilisateurs') {
    if ($_SESSION['user_role'] !== 'admin') {
        header('Location: index.php?action=dashboard&error=unauthorized');
        exit;
    }
    $utilisateurs = $manager->ObtenirTousLesUtilisateurs();
    $logs = $manager->ObtenirLogsActivites();
    require_once 'views/admin_utilisateurs_view.php';
    exit;
}

// [AJOUT - Exigence 3] Page de la liste des bordereaux
if ($action === 'bordereaux') {
    $listeBordereaux = $manager->ObtenirTousLesBordereaux();
    require_once 'views/bordereaux_liste_view.php';
    exit;
}

// [AJOUT - Exigence 3] Page de détail d'un bordereau
if ($action === 'detail_bordereau') {
    $id_b = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $bordereau = $manager->ObtenirBordereauParId($id_b);
    if (!$bordereau) { die("Bordereau introuvable."); }
    $documents = $manager->ObtenirDocumentsParBordereau($id_b);
    require_once 'views/bordereau_detail_view.php';
    exit;
}

if ($action === 'ajouter') {
    $categories = $manager->ObtenirToutesLesCategories();
    require_once 'views/ajouter_document_view.php';
} else {
    $listeDocuments = $manager->ObtenirTousLesDocuments();
    require_once 'views/dashboard_view.php';
}
?>
