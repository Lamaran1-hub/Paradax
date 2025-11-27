<?php
require '../config.php';
$products = $pdo->query("SELECT * FROM products")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- site metas -->
    <title>Paradaxe - Catalogue produit</title>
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
                    <a href="/ODC">Accueil</a>
                    <a href="catalog.php">Catalogue</a>

                    <a href="cart.php">Panier</a>
                </div>
                <span class="toggle_icon" onclick="openNav()"><img src="../static/img/toggle-icon.png"></span>
                <a href="/ODC" class="logo"><img src="../static/img/logo.png"></a></a>
                <form class="form-inline ">
                    <div class="login_text">
                        <ul>
                            <li>
                                <a href="cart.php">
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
    <!-- product section start -->
    <div class="product_section layout_padding">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <h1 class="product_taital">Catalogue de produits</h1>
                </div>
            </div>
            <div class="product_section_2 layout_padding">
                <div class="row">
                    <?php foreach ($products as $product): ?>
                    <a href="item.php?id=<?php echo htmlspecialchars($product['id']); ?>"
                        title="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="col-lg-3 col-sm-6">
                            <div class="product_box">
                                <img src="../auth/<?= htmlspecialchars($product['photo']); ?>" class="image_1">
                                <div class="btn_main">
                                    <div class="buy_bt">
                                        <h5 class="text-light">
                                            <b><?php echo htmlspecialchars($product['name']); ?></b>
                                        </h5>
                                        <h5 class="text-light">
                                            Prix: <?php echo number_format($product['price'], 0, '', ' '); ?> FG
                                        </h5>
                                        <a href="add_to_cart.php?id=<?php echo $product['id']; ?>"
                                            class="btn btn-block btn-outline-warning">Ajouter au panier</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
                <div class="seemore_bt"><a href="#">Voir plus</a></div>
            </div>
        </div>
    </div>
    <!-- product section end -->
    <!-- footer section start -->
    <div class="footer_section layout_padding">
        <div class="container">
            <div class="footer_logo"><a><img src="../static/img/footer-logo.png"></a></div>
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
                        <div class="footer_logo_1"><a href="#"><img src="../static/img/footer-logo.png"></a></div>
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
    <style>
    .product_box {
        width: 100%;
        background-color: #ffffff;
        height: auto;
        border: 1px solid #7d7d7c;
        border-radius: 5px;
        padding: 0px !important;
        margin-bottom: 20px !important;
    }

    .image_1 {
        width: 100%;
        text-align: center;
        margin: 0px !important;
        padding: 0px !important;
        height: 200px;
    }
    </style>
</body>

</html>