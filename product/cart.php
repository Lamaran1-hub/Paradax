<?php
session_start();
require '../config.php';

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
   echo "<h1 align='center'>VOTRE PANIER EST VIDE.</h1>";
   exit();
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <!-- basic -->
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <!-- site metas -->
   <title>Paradaxe - Panier</title>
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
   <!-- Cart Page Start -->
   <div class="container-fluid py-5">
      <div class="container py-5">
         <div class="table-responsive">
            <?php if (!empty($cart)) {  ?>

               <table class="table">
                  <thead>
                     <tr>
                        <th scope="col">Produit</th>
                        <th scope="col">Nom</th>
                        <th scope="col">Prix</th>
                        <th scope="col">Quantté</th>
                        <th scope="col">Total</th>
                     </tr>
                  </thead>

                  <?php
                  foreach ($cart as $product_id => $quantity) {
                     $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                     $stmt->execute([$product_id]);
                     $product = $stmt->fetch();

                     $subtotal = $product['price'] * $quantity;
                     $total += $subtotal;
                  ?>
                     <tbody>
                        <tr>
                           <th scope="row">
                              <div class="d-flex align-items-center">
                                 <img src="../auth/<?= htmlspecialchars($product['photo']); ?>"
                                    class="img-fluid me-5 rounded-circle" style="width: 80px; height: 80px;" alt=""
                                    alt="">
                              </div>
                           </th>
                           <td>
                              <p class="mb-0 mt-4"><?= htmlspecialchars($product['name']); ?></p>
                           </td>
                           <td>
                              <p class="mb-0 mt-4"><?php echo number_format($product['price'], 0, '', ' '); ?> FG</p>
                           </td>
                           <td>
                              <div class="input-group quantity mt-4" style="width: 100px;">
                                 <div class="input-group-btn">
                                    <?php if ($quantity >= 2): ?>
                                       <a href="minus_to_cart.php?id=<?php echo $product['id']; ?>">
                                          <button class="btn btn-sm btn-minus rounded-circle bg-light border">
                                             <i class="fa fa-minus">-</i>
                                          </button>
                                       </a>
                                    <?php endif; ?>

                                 </div>
                                 <input type="text" class="form-control form-control-sm text-center border-0"
                                    value="<?= $quantity; ?>">
                                 <div class="input-group-btn">
                                    <a href="add_to_cart.php?id=<?php echo $product['id']; ?>">
                                       <button class="btn btn-sm btn-plus rounded-circle bg-light border">
                                          <i class="fa fa-plus">+</i>
                                       </button>
                                    </a>
                                 </div>
                              </div>
                           </td>
                           <td>
                              <p class="mb-0 mt-4"><?= number_format($subtotal, 0, '', ' '); ?> FG</p>
                           </td>
                        </tr>
                     </tbody>

                  <?php };  ?>
               </table>
            <?php  }; ?>
            <div class="row">
               <div class="col-md-4"></div>
                  <div class="col-md-4">
                     <form action="checkout.php" method="POST" class="forms">
                        <h3 class="text-center text-uppercase">Veuillez renseigner votre adresse de livraison</h3>
                        <!-- Prénom, Nom, Pays/Region, Quartier,  -->
                        <div class="form-group">
                           <input type="text" class="form-control" placeholder="Prénom" name="prenom" required>
                        </div>
                        <div class="form-group">
                           <input type="text" class="form-control" placeholder="Nom" name="nom" required>
                        </div>
                        <div class="form-group">
                           <input type="text" class="form-control" placeholder="Pays/Region" nom="region" required>
                        </div>
                        <div class="form-group">
                           <input type="text" class="form-control" placeholder="Quartier" name="quartier" required>
                        </div>
                        <div class="form-group">
                           <input type="text" class="form-control" placeholder="Numéro de paiement" name="numero"
                              required>
                        </div>
                        <div class="form-group">
                           <input type="hidden" value="<?= $total; ?>" name="total">
                        </div>
                        <div class="form-groupe">
                           <button type="submit" class="btn btn-dark form-control">Passer la commande</button>
                        </div>
                  </div>
                  <div class="col-md-4"></div>
                  </div>
            </form>
         </div>
      </div>
   </div>
   <!-- Cart Page End -->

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
                  <div class="footer_logo_1"><a href="/ODC"><img src="../static/img/footer-logo.png"></a></div>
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
      .forms {
         border: 2px solid #f5f5f5;
         padding: 5px;
         border-radius: 3px;
      }
   </style>
</body>

</html>