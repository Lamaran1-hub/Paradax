<?php session_start(); 
require '../config.php';

$product_id = $_GET['id'];

// Récupérer les informations du produit
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

// Récupérer les avis pour ce produit
$stmt = $pdo->prepare("SELECT * FROM reviews WHERE product_id = ?");
$stmt->execute([$product_id]);
$reviews = $stmt->fetchAll();

?>


<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <!-- site metas -->
      <title>Paradaxe - Produit <?= htmlspecialchars($product['name']); ?></title>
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
               <a class="logo"><img src="../static/img/logo.png"></a></a>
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
      <!-- about section start -->
      <div class="about_section layout_padding">
         <div class="container">
            <div class="about_section_main">
               <div class="row">
                  <div class="col-md-6">
                     <div><img src="../auth/<?= htmlspecialchars($product['photo']); ?>"></div>
                     <div class="mt-5 border-2 comment">
                     	<h3 class="p-2">Commentaires</h3>

                     <?php foreach ($reviews as $review): ?>
                        <div>
                           <p>Note : <?= str_repeat("★", $review['rating']); ?> </p>
                           <p>Commentaire : <?= htmlspecialchars($review['comment']); ?> </p>
                           <p>Date : <?= htmlspecialchars($review['created_at']); ?> </p>
                           <p>
                              <a href="../product/update_reviews.php?id=<?php echo htmlspecialchars($review['id']); ?>&product_id=<?php echo htmlspecialchars($product['id']); ?>" class="text-uppercase btn btn-outline-info"><b>Modifier</b></a> - 

                              <a href="../product/del_reviews.php?id=<?php echo htmlspecialchars($review['id']); ?>&product_id=<?php echo htmlspecialchars($product['id']); ?>" class="text-uppercase btn btn-outline-danger"><b>Supprimer</b></a>
                           </p>
                           <hr>
                        </div>
                     <?php endforeach; ?>

                     </div>
                     <div>
                     	<form action="add_review.php" method="POST" class="form-group">
						    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>" class="form-control">
						    <label class="form-label">Note :</label>
						    <select name="rating" class="custom-select">
						        <option value="1">1 étoile</option>
						        <option value="2">2 étoiles</option>
						        <option value="3">3 étoiles</option>
						        <option value="4">4 étoiles</option>
						        <option value="5">5 étoiles</option>
						    </select> <br>
						    <label class="form-label">Commentaire :</label>
						    <textarea name="comment" required class="form-control textarea mb-2"></textarea>
						    <div class="form-group">
						    	<button type="submit" class="btn btn-outline-warning">Envoyer</button>
						    </div>
						</form>
                     </div>		
                  </div>
                  <div class="col-md-6">
                     <div class="about_taital_main">
                        <h1 class="about_taital"><?= htmlspecialchars($product['name']); ?></h1>

                        <h2><?php echo number_format($product['price'], 0, '', ' '); ?> FG</h2>

                        <h3>
                           Le produit sera envoyé dan 1-3 jours ouvrables 
                        </h3>
                        <p>
                           <h4 class="text-danger"><?= htmlspecialchars($product['stock']); ?> en stock (peut etre commandé)</h4>
                        </p>
                        <p class="about_text">
                        	<?= htmlspecialchars($product['description']); ?>
                        </p>
                        <div class="readmore_bt"><a href="add_to_cart.php?id=<?php echo $product['id']; ?>">Payer !</a></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- about section end -->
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
                     <div class="footer_logo_1"><a href="index.html"><img src="../static/img/footer-logo.png"></a></div>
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
      <style>
         .comment
         {
            background: #dfdfdf94;
            color: #333;
            border-radius: 3px;
         }
      </style>
      <script>
         function openNav() {
           document.getElementById("mySidenav").style.width = "100%";
         }
         
         function closeNav() {
           document.getElementById("mySidenav").style.width = "0";
         }
      </script> 
   </body>
</html>