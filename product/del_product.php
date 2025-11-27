<?php
require '../config.php';

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Supprimer les éléments de commande associés
    $stmt = $pdo->prepare("DELETE FROM order_items WHERE product_id = ?");
    $stmt->execute([$product_id]);

    // Supprimer les avis associés (si vous en avez)
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE product_id = ?");
    $stmt->execute([$product_id]);

    // Supprimer le produit
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    
    echo "Produit supprimé avec succès.";
    header("Location: ../auth/dashboard.php"); // Redirige vers la liste des produits
    exit();
} else {
    echo "ID du produit manquant.";
}
?>
