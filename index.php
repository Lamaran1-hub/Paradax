<!-- CODE PHP  -->
<?php
session_start(); 
// require 'config.php';
// $products = $pdo->query("SELECT * FROM products LIMIT 8")->fetchAll(); 
?>
<!-- CODE HTML -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Paradaxe</title>
      <link rel="stylesheet" type="text/css" href="static/css/index.css">
   </head>
   <body>
      <div class="header_section">
         <div class="container-fluid">
            <nav class="navbar navbar-light bg-light justify-content-between">
               <div id="mySidenav" class="sidenav">
                  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                  <a href="/ODC">Accueil</a>
                  <a href="product/catalog.php">Catalogue</a>
                           <?php if (isset($_SESSION['user_id'])) { ?>
                           <a href="auth/dashboard.php">
                              Dashboard
                           </a>
                          <?php }else { ?>
                           <a href="auth/login.html">
                              Compte
                           </a>
                           <?php } ?>
                  <a href="product/cart.php">Panier</a>
               </div>
               <span class="toggle_icon" onclick="openNav()"><img src="static/img/toggle-icon.png"></span>
               <a class="logo" href="/ODC"><img src="static/img/logo.png"></a></a>
               <form class="form-inline ">
                  <div class="login_text">
                     <ul>
                        <li>
                           <?php if (isset($_SESSION['user_id'])) { ?>
                           <a href="auth/dashboard.php">
                              <img src="static/img/user-icon.png">
                           </a>
                          <?php }else { ?>
                           <a href="auth/login.html">
                              <img src="static/img/user-icon.png">
                           </a>
                           <?php } ?>
                        </li>
                        <li>
                           <a href="product/cart.php">
                              <img src="static/img/bag-icon.png">
                           </a>
                        </li>
                     </ul>
                  </div>
               </form>
            </nav>
         </div>
      </div>
      <!-- header section end -->


      <!-- banner section start -->
      <div class="banner_section layout_padding">
         <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
               <div class="carousel-item active">
                  <div class="container">
                     <div class="row">
                        <div class="col-sm-6">
                           <h1 class="banner_taital">Artisanaux <br>Uniques</h1>
                           <p class="banner_text">Nos produits artisanaux, faits main avec soin, apportent authenticité et qualité à votre quotidien. Conçus avec des matériaux durables, ils sont parfaits pour offrir ou pour ajouter une touche unique chez vous.</p>
                           <div class="read_bt"><a href="product/catalog.php">Shoppez !</a></div>
                        </div>
                        <div class="col-sm-6">
                           <div class="banner_img"><img src="static/img/banner.jpg"></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- banner section end -->
      <!-- product section start -->
      <div class="product_section layout_padding">
         <div class="container">
            <div class="row">
               <div class="col-sm-12">
                  <h1 class="product_taital">Nos produits</h1>
                  <p class="product_text">Découvrez nos produits artisanaux, façonnés avec passion pour apporter une authenticité unique à chaque instant. Conçus pour embellir votre quotidien ou faire des cadeaux mémorables, ils incarnent le savoir-faire et la durabilité du fait main.</p>
               </div>
            </div>
            <div class="product_section_2 layout_padding">
               <div class="row">
                  <?php foreach ($products as $product): ?>
                  <a href="product/item.php?id=<?php echo htmlspecialchars($product['id']); ?>" title="<?php echo htmlspecialchars($product['name']); ?>">
                  <div class="col-lg-3 col-sm-6">
                     <div class="product_box">
                        <img src="auth/<?= htmlspecialchars($product['photo']); ?>" class="image_1">
                        <div class="btn_main">
                           <div class="buy_bt">
                              <h5 class="text-light">
                                 <b><?php echo htmlspecialchars($product['name']); ?></b>
                              </h5>
                              <h5 class="text-light">
                                 Prix: <?php echo number_format($product['price'], 0, '', ' '); ?> FG
                              </h5>
                                 <a href="product/add_to_cart.php?id=<?php echo $product['id']; ?>" class="btn btn-block btn-outline-warning">Ajouter au panier</a>
                           </div>
                        </div>
                     </div>
                  </div>
                  </a>
                <?php endforeach; ?>
               </div>
               <div class="seemore_bt"><a href="product/catalog.php">Voir plus</a></div>
            </div>
         </div>
      </div>
      <!-- product section end -->
      <!-- about section start -->
      <div class="about_section layout_padding">
         <div class="container">
            <div class="about_section_main">
               <div class="row">
                  <div class="col-md-6">
                     <div class="about_taital_main">
                        <h1 class="about_taital">A propos de notre boutique</h1>
                        <p class="about_text">Chaque kit, pensé dans le respect des traditions et des techniques artisanales, témoigne d’un travail minutieux et d'une attention portée aux moindres finitions. Que ce soit pour offrir un cadeau qui se démarque ou pour apporter une touche de charme et d’élégance à votre quotidien, nos produits répondent aux attentes de ceux qui recherchent des objets durables et authentiques. Faites le choix de l’artisanat et de la durabilité, pour un mode de vie plus responsable et plus raffiné.</p>
                        <div class="readmore_bt"><a href="product/catalog.php">Commandez maintenant</a></div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div><img src="static/img/art.webp" class="image_3"></div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- about section end -->
      <!-- customer section start -->
      <div class="customer_section layout_padding">
         <div class="container">
            <div class="row">
               <div class="col-sm-12">
                  <h1 class="customer_taital">Ce que disent les clients</h1>
               </div>
            </div>
            <div id="main_slider" class="carousel slide" data-ride="carousel">
               <div class="carousel-inner">
                  <div class="carousel-item active">
                     <div class="client_section_2">
                        <div class="client_main">
                           <div class="client_left">
                              <div class="client_img"><img src="static/img/client-img.png"></div>
                           </div>
                           <div class="client_right">
                              <h3 class="name_text">Mandè</h3>
                              <p class="dolor_text"><i>J'ai récemment acheté un kit artisanal et je suis absolument ravie de ma découverte ! Chaque produit est soigneusement fabriqué à la main, et on ressent vraiment l'amour et la passion qui se cachent derrière. La qualité est exceptionnelle, et les ingrédients naturels font toute la différence sur ma peau. Je l'ai offert à ma sœur pour son anniversaire, et elle a été tout aussi enchantée. Je recommande vivement ces produits à tous ceux qui recherchent quelque chose d'authentique et de durable !</i></p>
                           </div>
                        </div>
                     </div>
                  </div>
                  
               </div>
            </div>
         </div>
      </div>
      <!-- customer section end -->

      <!-- footer section start -->
      <div class="footer_section layout_padding">
         <div class="container">
            <div class="footer_logo"><a href="index.html"><img src="static/img/footer-logo.png"></a></div>
            <div class="contact_section_2">
               <div class="row">
                  <div class="col-sm-4">
                     <h3 class="address_text">Contactez-nous</h3>
                     <div class="address_bt">
                        <ul>
                           <li>
                              <a href="#">
                              <i class="fa fa-map-marker" aria-hidden="true"></i><span class="padding_left10">Adresse : Ratoma Cyber</span>
                              </a>
                           </li>
                           <li>
                              <a href="#">
                              <i class="fa fa-phone" aria-hidden="true"></i><span class="padding_left10">Téléphone : +610 00 00 00</span>
                              </a>
                           </li>
                           <li>
                              <a href="#">
                              <i class="fa fa-envelope" aria-hidden="true"></i><span class="padding_left10">Email : odc@gmail.com</span>
                              </a>
                           </li>
                        </ul>
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <div class="footer_logo_1"><a href="index.html"><img src="static/img/footer-logo.png"></a></div>
                     <p class="dummy_text">Nos produits artisanaux, créés avec soin et passion, ajoutent une touche unique et authentique à votre quotidien. Parfaits pour un cadeau ou pour se faire plaisir, ils célèbrent l’art du fait main.</p>
                  </div>
                  <div class="col-sm-4">
                     <div class="main">
                        <h3 class="address_text">Produits</h3>
                        <p class="ipsum_text">Parfaits pour un cadeau ou pour se faire plaisir, ils célèbrent l’art du fait main.</p>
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
      <!-- CODE JS -->
      <script>
         function openNav() {document.getElementById("mySidenav").style.width = "100%";}
         function closeNav() {document.getElementById("mySidenav").style.width = "0";}
      </script> 
      <!-- CODE DE STYLE CSS -->
      <style>
         .product_box {
             width: 100%;background-color: #ffffff;
             height: auto;border: 1px solid #7d7d7c;
             border-radius: 5px;padding: 0px!important;
             margin-bottom: 20px!important;
         }
         .image_1 {
             width: 100%;text-align: center;
             margin:0px!important;padding:0px!important;
             height: 200px;
         }  
      </style>
   </body>
</html>