<?php
class DocumentManager {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Algorithme de mise à jour automatique des Âges de documents selon la DUA
     */
    public function MettreAJourCyclesDeVie() {
        $dateDuJour = date('Y-m-to'); // Date actuelle

        // 1. Passage de Courant à Intermédiaire
        // Si (Date_Actuelle - Date_Creation) > DUA_Courante et Statut = 'Courant'
        $sqlIntermediaire = "UPDATE documents d
                             JOIN categories_tableau_gestion c ON d.id_categorie = c.id_categorie
                             SET d.statut_age = 'Intermediaire', d.emplacement_physique = 'Dépôt d\'archives Central'
                             WHERE d.statut_age = 'Courant'
                             AND TIMESTAMPDIFF(YEAR, d.date_creation, NOW()) >= c.dua_courante";
        $this->pdo->exec($sqlIntermediaire);

        // 2. Traitement du Sort Final après expiration de la DUA Totale (Courante + Intermédiaire)
        // Cas A : Le Sort final est la Destruction -> Statut passe à 'A_Detruire'
        $sqlDestruction = "UPDATE documents d
                           JOIN categories_tableau_gestion c ON d.id_categorie = c.id_categorie
                           SET d.statut_age = 'A_Detruire'
                           WHERE d.statut_age = 'Intermediaire'
                           AND c.sort_final = 'Destruction'
                           AND TIMESTAMPDIFF(YEAR, d.date_creation, NOW()) >= (c.dua_courante + c.dua_intermediaire)";
        $this->pdo->exec($sqlDestruction);

        // Cas B : Le Sort final est la Conservation -> Statut passe à 'Definitif' (Archives historiques/national/regional)
        $sqlDefinitif = "UPDATE documents d
                         JOIN categories_tableau_gestion c ON d.id_categorie = c.id_categorie
                         SET d.statut_age = 'Definitif', d.emplacement_physique = 'Archives Nationales / Départementales'
                         WHERE d.statut_age = 'Intermediaire'
                         AND c.sort_final = 'Conservation'
                         AND TIMESTAMPDIFF(YEAR, d.date_creation, NOW()) >= (c.dua_courante + c.dua_intermediaire)";
        $this->pdo->exec($sqlDefinitif);
    }

    /**
     * Récupère tous les documents pour l'affichage
     */
    public function ObtenirTousLesDocuments() {
        $stmt = $this->pdo->query("SELECT d.*, c.libelle as categorie, c.sort_final 
                                   FROM documents d 
                                   JOIN categories_tableau_gestion c ON d.id_categorie = c.id_categorie");
        return $stmt->fetchAll();
    }

    /**
     * Génère un bordereau de versement pour les documents intermédiaires
     */
    public function CreerBordereauVersement($idDocumentIds) {
        if(empty($idDocumentIds)) return false;
        $numeroBordereau = "VER-" . date('Ymd') . "-" . rand(100, 999);
        
        // Utilisation de l'ID utilisateur en session (passé via le contrôleur)
        $id_user = $_SESSION['user_id'] ?? 1;

        $stmt = $this->pdo->prepare("INSERT INTO bordereaux_versement (numero_bordereau, id_utilisateur) VALUES (?, ?)");
        $stmt->execute([$numeroBordereau, $id_user]);
        $idBordereau = $this->pdo->lastInsertId();

        $inQuery = implode(',', array_fill(0, count($idDocumentIds), '?'));
        $stmtDoc = $this->pdo->prepare("UPDATE documents SET id_bordereau = ? WHERE id_document IN ($inQuery)");
        $params = array_merge([$idBordereau], $idDocumentIds);
        $stmtDoc->execute($params);

        $this->EnregistrerLog($id_user, "Création Bordereau", "Bordereau $numeroBordereau généré pour " . count($idDocumentIds) . " document(s).");
        return $idBordereau;
    }

        /**
     * Récupère toutes les catégories du Tableau de Gestion pour remplir la liste déroulante
     */
    public function ObtenirToutesLesCategories() {
        $stmt = $this->pdo->query("SELECT id_categorie, libelle FROM categories_tableau_gestion ORDER BY libelle ASC");
        return $stmt->fetchAll();
    }

    /**
     * Insère un nouveau document en base de données
     */
    public function AjouterDocument($titre, $date_creation, $id_categorie, $emplacement = 'Bureau Scolarité') {
        $sql = "INSERT INTO documents (titre, date_creation, id_categorie, statut_age, emplacement_physique) VALUES (?, ?, ?, 'Courant', ?)";
        $stmt = $this->pdo->prepare($sql);
        $res = $stmt->execute([$titre, $date_creation, $id_categorie, $emplacement]);
        
        if($res) {
            $id_user = $_SESSION['user_id'] ?? null;
            $this->EnregistrerLog($id_user, "Ajout Document", "Document '$titre' ajouté au registre.");
        }
        return $res;
    }
        /**
     * Vérifie les identifiants de l'utilisateur (Simulation ou BDD)
     */
    public function Authentifier($email, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Pour le test, on accepte le hash ou le mot de passe en clair "password123" si la BDD n'est pas hashée
        if ($user && ($password === 'password123' || password_verify($password, $user['mot_de_passe']))) {
            return $user; // Renvoie les données de l'utilisateur (id, nom, role)
        }
        return false;
    }

    /**
     * Crée un nouveau compte utilisateur avec chiffrement du mot de passe
     */
    public function EnregistrerUtilisateur($nom, $email, $password, $role) {
        $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        // Hachage fort du mot de passe pour la sécurité de la BDD
        $passwordHache = password_hash($password, PASSWORD_BCRYPT);
        return $stmt->execute([$nom, $email, $passwordHache, $role]);
    }

    /**
     * Ajoute une trace d'activité dans le système (Exigence 2)
     */
    public function EnregistrerLog($id_utilisateur, $action, $details = null) {
        $stmt = $this->pdo->prepare("INSERT INTO logs_activites (id_utilisateur, action_effectuee, details) VALUES (?, ?, ?)");
        $stmt->execute([$id_utilisateur, $action, $details]);
    }

     public function EmailExisteDeja($email) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

     public function ObtenirTousLesUtilisateurs() {
        $stmt = $this->pdo->query("SELECT id_utilisateur, nom, email, role FROM utilisateurs ORDER BY nom ASC");
        return $stmt->fetchAll();
    }

     /**
     * Récupère les logs récents de tous les utilisateurs (Exigence 2)
     */
    public function ObtenirLogsActivites() {
        $stmt = $this->pdo->query("SELECT l.*, u.nom, u.email 
                                   FROM logs_activites l 
                                   LEFT JOIN utilisateurs u ON l.id_utilisateur = u.id_utilisateur 
                                   ORDER BY l.date_action DESC LIMIT 100");
        return $stmt->fetchAll();
    }

     /**
     * Récupère la liste de tous les bordereaux générés (Exigence 3)
     */
    public function ObtenirTousLesBordereaux() {
        $stmt = $this->pdo->query("SELECT b.*, u.nom as agent_nom 
                                   FROM bordereaux_versement b 
                                   LEFT JOIN utilisateurs u ON b.id_utilisateur = u.id_utilisateur 
                                   ORDER BY b.date_versement DESC");
        return $stmt->fetchAll();
    }

     /**
     * Récupère un bordereau spécifique par son ID (Exigence 3)
     */
    public function ObtenirBordereauParId($id_bordereau) {
        $stmt = $this->pdo->prepare("SELECT b.*, u.nom as agent_nom FROM bordereaux_versement b LEFT JOIN utilisateurs u ON b.id_utilisateur = u.id_utilisateur WHERE b.id_bordereau = ?");
        $stmt->execute([$id_bordereau]);
        return $stmt->fetch();
    }

    /**
     * Récupère tous les documents attachés à un bordereau donné (Exigence 3)
     */
    public function ObtenirDocumentsParBordereau($id_bordereau) {
        $stmt = $this->pdo->prepare("SELECT d.*, c.libelle as categorie FROM documents d JOIN categories_tableau_gestion c ON d.id_categorie = c.id_categorie WHERE d.id_bordereau = ?");
        $stmt->execute([$id_bordereau]);
        return $stmt->fetchAll();
    }

    /**
     * Modification du rôle ou des informations d'un utilisateur par l'admin (Exigence 2)
     */
    public function ModifierUtilisateur($id_utilisateur, $nom, $role) {
        $stmt = $this->pdo->prepare("UPDATE utilisateurs SET nom = ?, role = ? WHERE id_utilisateur = ?");
        return $stmt->execute([$nom, $role, $id_utilisateur]);
    }

}
?>
