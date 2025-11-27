<?php
require '../config.php';

if (isset($_GET['id']) && isset($_GET['product_id'])) {
    $review_id = $_GET['id'];
    $product_id = $_GET['product_id'];

    // Supprimer l'avis
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$review_id]);

    echo "Avis supprimé avec succès.";
    header("Location: ../product/item.php?id=" . $product_id); // Redirige vers la page du produit
    exit();
} else {
    echo "ID de l'avis ou du produit manquant.";
}
?>
