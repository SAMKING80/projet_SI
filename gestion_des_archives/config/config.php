<?php
// Configuration des accès à la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'scolarite_archives');
define('DB_USER', 'root');
define('DB_PASS', ''); // Mettez votre mot de passe si existant

try {
    // Connexion PDO avec options de sécurité et de gestion d'erreurs
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion critique à la base de données : " . $e->getMessage());
}
?>
