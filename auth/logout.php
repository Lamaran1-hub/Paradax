<?php
session_start(); // Démarrer la session
session_unset(); // Détruire toutes les variables de session
session_destroy(); // Détruire la session
header("Location: /ODC/index.php"); // Rediriger vers la page de connexion
exit();
?>
