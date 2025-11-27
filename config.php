<?php
$host = 'localhost';        // Hôte de la base de données (par exemple : localhost)
$dbname = 'marketplace';     // Nom de la base de données
$username = 'root';          // Nom d'utilisateur de la base de données
$password = 'bestbest';      // Mot de passe de la base de données

try {
    // Créer une instance PDO pour la connexion à la base de données
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Configurer PDO pour afficher les erreurs
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
