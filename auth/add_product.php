<?php session_start(); 
require '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $user_id = $_POST['user'];
    
    
    // Gérer l'upload de la photo
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $photo = $_FILES['photo'];
        
        // Définir le dossier de destination
        $uploadDir = 'uploads/';
        // Créer un nom de fichier unique
        $photoName = uniqid() . '-' . basename($photo['name']);
        $uploadFile = $uploadDir . $photoName;

        // Vérifier que le fichier est une image et de taille acceptable
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($photo['type'], $allowedTypes) && $photo['size'] <= 2 * 1024 * 1024) { // Limite de 2 Mo
            if (move_uploaded_file($photo['tmp_name'], $uploadFile)) {
                // Insertion du produit dans la base de données
                $stmt = $pdo->prepare("INSERT INTO products (user_id, name, description, price, stock, photo) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $name, $description, $price, $stock, $uploadFile]);

                echo "Produit ajouté avec succès.";
            } else {
                echo "Erreur lors du téléchargement de la photo.";
            }
        } else {
            echo "Le fichier doit être une image (JPEG, PNG, GIF) et de taille inférieure à 2 Mo.";
        }
    } else {
        echo "Veuillez sélectionner une photo.";
    }
}
?>
