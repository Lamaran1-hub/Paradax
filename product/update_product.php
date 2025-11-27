<?php
require '../config.php';

if (isset($_GET['id'])) {
   $product_id = $_GET['id'];

   // Récupérer les informations du produit actuel
   $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
   $stmt->execute([$product_id]);
   $product = $stmt->fetch();

   if (!$product) {
      echo "Produit non trouvé.";
      exit();
   }
} else {
   echo "ID du produit manquant.";
   exit();
}

// Mettre à jour le produit si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $name = $_POST['name'];
   $description = $_POST['description'];
   $price = $_POST['price'];
   $stock = $_POST['stock'];

   $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ? WHERE id = ?");
   $stmt->execute([$name, $description, $price, $stock, $product_id]);

   echo "Produit mis à jour avec succès.";
   header("Location: ../auth/dashboard.php"); // Redirige vers la liste des produits
   exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- site metas -->
    <title>Paradaxe - Tableau de bord</title>
    <!-- bootstrap css -->
    <link rel="stylesheet" type="text/css" href="../static/css/index.css">
</head>

<body>
    <!-- header section start -->
    <div class="header_section">
        <div class="container-fluid">
            <nav class="navbar navbar-light bg-light justify-content-between">
                <div id="mySidenav" class="sidenav">
                    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                    <a href="/">Accueil</a>
                    <a href="product/catalog.php">Catalogue</a>
                    <?php if (isset($_SESSION['user_id'])) { ?>
                    <a href="auth/dashboard.php">
                        Dashboard
                    </a>
                    <?php } else { ?>
                    <a href="auth/login.html">
                        Compte
                    </a>
                    <?php } ?>
                    <a href="product/cart.php">Panier</a>
                </div>
                <span class="toggle_icon" onclick="openNav()"><img src="../static/img/toggle-icon.png"></span>
                <a class="logo" href="index.html"><img src="../static/img/logo.png"></a></a>
                <form class="form-inline ">
                    <div class="login_text">
                        <ul>
                            <li>
                                <?php if (isset($_SESSION['user_id'])) { ?>
                                <a href="auth/dashboard.php">
                                    <img src="../static/img/user-icon.png">
                                </a>
                                <?php } else { ?>
                                <a href="auth/login.html">
                                    <img src="../static/img/user-icon.png">
                                </a>
                                <?php } ?>
                            </li>
                            <li>
                                <a href="product/cart.php">
                                    <img src="../static/img/bag-icon.png">
                                </a>
                            </li>
                        </ul>
                    </div>
                </form>
            </nav>
        </div>
    </div>
    <!-- header section end -->
    <div class="container">
        <div class="row">
            <div class="col">
                <p>
                <p>
                <h3 class="text-center text-uppercase">Management des produits</h3>
                <P class="text-center">
                    <u><a href="logout.php">Déconnexion</a></u>
                </p>
                </p>
                <h2 class="text-center text-uppercase">Ajout produit</h2>
                <form action="" method="POST">
                    <div class="form-group">
                        <input type="text" placeholder="Nom de produit" class="form-control" name="name" required
                            value="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="form-group">
                        <input type="hidden" name="user" required value="<?= $_SESSION['user_id'] ?>">
                    </div>
                    <div class="form-group">
                        <textarea name="description" class="textarea form-control" placeholder="description produit"
                            required>
                            <?php echo htmlspecialchars($product['description']); ?>
                        </textarea>
                    </div>
                    <div class="form-group">
                        <input type="number" name="price" step="0.01" class="form-control" required placeholder="Prix"
                            value="<?php echo htmlspecialchars($product['price']); ?>">
                    </div>
                    <div class="form-group">
                        <input type="number" placeholder="Quantité en stock" name="stock" class="form-control" required
                            value="<?php echo htmlspecialchars($product['stock']); ?>">
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Mettre à jour le produit" class="form-control bbgg text-light">
                    </div>
                </form>
                </p>
            </div>
        </div>
    </div>
    </div>
    <!-- footer section start -->
    <div class="footer_section layout_padding">
        <div class="container">
            <div class="footer_logo"><a href="index.html"><img src="../static/img/footer-logo.png"></a></div>
            <div class="contact_section_2">
                <div class="row">
                    <div class="col-sm-4">
                        <h3 class="address_text">Contactez-nous</h3>
                        <div class="address_bt">
                            <ul>
                                <li>
                                    <a href="#">
                                        <i class="fa fa-map-marker" aria-hidden="true"></i><span
                                            class="padding_left10">Adresse : Ratoma Cyber</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fa fa-phone" aria-hidden="true"></i><span
                                            class="padding_left10">Téléphone : +610 00 00 00</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="fa fa-envelope" aria-hidden="true"></i><span
                                            class="padding_left10">Email : odc@gmail.com</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="footer_logo_1"><a href="index.html"><img src="../static/img/footer-logo.png"></a>
                        </div>
                        <p class="dummy_text">Nos produits artisanaux, créés avec soin et passion, ajoutent une touche
                            unique et authentique à votre quotidien. Parfaits pour un cadeau ou pour se faire plaisir,
                            ils célèbrent l’art du fait main.</p>
                    </div>
                    <div class="col-sm-4">
                        <div class="main">
                            <h3 class="address_text">Produits</h3>
                            <p class="ipsum_text">Parfaits pour un cadeau ou pour se faire plaisir, ils célèbrent l’art
                                du fait main.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="social_icon">
                <ul>
                    <li>
                        <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                    </li>
                    <li>
                        <a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                    </li>
                    <li>
                        <a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a>
                    </li>
                    <li>
                        <a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <script>
    function openNav() {
        document.getElementById("mySidenav").style.width = "100%";
    }

    function closeNav() {
        document.getElementById("mySidenav").style.width = "0";
    }
    </script>
    <style type="text/css">
    .bbgg {
        background: #252525;
    }
    </style>
</body>

</html>