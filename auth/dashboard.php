<?php session_start();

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
               <a href="/ODC">Accueil</a>
            </div>
            <span class="toggle_icon" onclick="openNav()"><img src="../static/img/toggle-icon.png"></span>
            <a href="/ODC" class="logo"><img src="../static/img/logo.png"></a></a>
            <form class="form-inline ">
               <div class="login_text">
                  <ul>
                     <li>
                        <?php if (isset($_SESSION['user_id'])) { ?>
                           <a href="dashboard.php">
                              <img src="../static/img/user-icon.png">
                           </a>
                        <?php } else { ?>
                           <a href="login.html">
                              <img src="../static/img/user-icon.png">
                           </a>
                        <?php } ?>
                     </li>
                  </ul>
               </div>
            </form>
         </nav>
      </div>
   </div>
   <!-- header section end -->
   <div class="container">
      <div class="table-wrapper">
         <div class="table-title">
            <div class="row">
               <div class="col-sm-6">

               </div>
            </div>
            <p>
               <a href="#forms" class="btn btn-info bbgg">Ajouter un produit</a>
            </p>
            <table class="table table-striped table-hover">
               <thead>
                  <tr>
                     <th>
                        #
                     </th>
                     <th>Nom</th>
                     <th>Prix</th>
                     <th>Stock</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <?php foreach ($products as $product): ?>
                  <?php if ($_SESSION['user_id'] == $product['user_id']): ?>
                     <tbody>
                        <tr>
                           <td><?php echo htmlspecialchars($product['id']); ?></td>
                           <td><?php echo htmlspecialchars($product['name']); ?></td>
                           <td><?php echo htmlspecialchars(number_format($product['price']), 0, '', ' '); ?> FG</td>
                           <td><?php echo htmlspecialchars($product['stock']); ?></td>
                           <td class="d-flex">
                              <a href="../product/update_product.php?id=<?php echo $product['id']; ?>"
                                 class="btn btn-warning">Modifier</a> -
                              <a href="../product/del_product.php?id=<?php echo $product['id']; ?>"
                                 class="btn btn-danger"
                                 onclick="return confirm('Vous voulez vraiment supprimer l\'article ?')">Supprimer</a>
                              -
                              <a href="../product/item.php?id=<?php echo htmlspecialchars($product['id']); ?>"
                                 class="btn btn-info bbgg">Voir</a>
                           </td>
                        </tr>
                     </tbody>
                  <?php endif ?>
               <?php endforeach; ?>
            </table>
         </div>
      </div>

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
               <form action="add_product.php" method="POST" id="forms" enctype="multipart/form-data">
                  <div class="form-group">
                     <input type="text" placeholder="Nom de produit" class="form-control" name="name" required>
                  </div>
                  <div class="form-group">
                     <input type="hidden" name="user" required value="<?= $_SESSION['user_id'] ?>">
                  </div>
                  <div class="form-group">
                     <textarea name="description" class="textarea form-control" placeholder="description produit"
                        required></textarea>
                  </div>
                  <div class="form-group">
                     <input type="number" name="price" step="0.01" class="form-control" required
                        placeholder="Prix">
                  </div>
                  <div class="form-group">
                     <input type="number" placeholder="Quantité en stock" name="stock" class="form-control"
                        required>
                  </div>
                  <div class="form-group">
                     <input type="file" name="photo" id="photo" accept="image/*" required class="form-control">
                  </div>
                  <div class="form-group">
                     <input type="submit" value="Ajouter le panier" class="form-control bbgg text-light">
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
         <div class="footer_logo"><a href="#"><img src="../static/img/footer-logo.png"></a></div>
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