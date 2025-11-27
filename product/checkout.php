<?php
session_start();
require '../config.php';

$prenom = $_POST['prenom'];
$nom = $_POST['nom'];
$quartier = $_POST['quartier'];
$numero = $_POST['numero'];
$total = $_POST['total'];

if (empty($_SESSION['cart'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']?? 1;

// Insérer la commande
$stmt = $pdo->prepare("INSERT INTO orders (user_id, total, numero, quartier, nom, status) VALUES (?, ?, ?,?,?, 'payée')");
$stmt->execute([$user_id, $total, $numero, $quartier, $nom]);
$order_id = $pdo->lastInsertId();

// Insérer les éléments de commande
foreach ($_SESSION['cart'] as $product_id => $quantity) {
    $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->execute([$order_id, $product_id, $quantity, $product['price']]);
}

unset($_SESSION['cart']); // Vider le panier après la commande
header("Location: confirmation.php");
exit();
?>
