<?php
session_start();

$product_id = $_GET['id'];
$quantity = $_GET['quantity'] ?? 1;

// Initialiser le panier si nécessaire
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Ajouter ou mettre à jour le produit dans le panier
if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id] -= $quantity;
} else {
    $_SESSION['cart'][$product_id] = $quantity;
}

header("Location: cart.php");
exit();
?>
