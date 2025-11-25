
<?php
include('includes/connect.php');
//include('C:\wamp\www\project2\admin_area\functions\common_function.php');
include('./admin_area/functions/common_function.php');
session_start();

?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ecommerce website using PHP and MySQL.</title>
</head>
<!--  bootstrp css link -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
rel="stylesheet" 
integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
crossorigin="anonymous">
	
<!-- font awesome link  -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" 
integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" 
crossorigin="anonymous" 
referrerpolicy="no-referrer" />

<!--   css file -->
<link rel="stylesheet"href="style.css">

<body>
	
	<div class="container-fluid p-0">

<nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">
  <img src="admin_area/product_images/store.jpg" alt="" class="logo">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
           <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="./admin_area/index.php">admin</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="display_all.php">Products</a>
        </li>
        
        <?php
        if(isset($_SESSION['username'])){
          echo " <li class='nav-item'>
          <a class='nav-link' href='./users_area/profile.php'>My Account </a>
        </li>";
        }
        else{
          echo " <li class='nav-item'>
          <a class='nav-link' href='./users_area/user_registration.php'>Register </a>
        </li>";
        }
        ?>
      
            <li class="nav-item">
          <a class="nav-link" href="./users_area/contact.php">Contact</a>
        </li>
             
    <li class="nav-item">
     <a class="nav-link" href="cart.php">
    <i class="fa-solid fa-cart-shopping"></i> 
    <sup><?php cart_item(); ?></sup>
  </a>
</li>

<li class="nav-item">
          <a class="nav-link" href="#">Total price :<?php total_cart_price(); ?></a>
        </li>
  
      </ul>
      <form class="d-flex" action="search_product.php" method="get">
        <input class="form-control me-2" type="search" placeholder="Search"
         aria-label="Search" name="search_data">
      <input type="submit" value="search"class="btn btn-outline-light" name="search_data_product">
      </form>
    </div>
  </div>
</nav>
   <!-- calling cart function -->
    <?php
    cart();
    ?>
<!-- secondd child -->

 <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">

    <ul class="navbar-nav me-auto">

    
        <?php
        if(!isset($_SESSION['username'])){
          echo " <li class='nav-item'>
          <a class='nav-link' href='#'>Welcome Guest</a>
        </li>";
        }else{
          echo " <li class='nav-item'>
          <a class='nav-link' href=''> Welcome ".$_SESSION['username']."</a>
        </li>";
        }


        if(!isset($_SESSION['username'])){
          echo " <li class='nav-item'>
          <a class='nav-link' href='./users_area/user_login.php'>Login</a>
        </li>";
        }else{
          echo " <li class='nav-item'>
          <a class='nav-link' href='./users_area/logout.php'>Logout</a>
        </li>";
        }
        ?>

    </ul>

 </nav>



 <!-- third child -->

  <div class="bg-light">

    <h3 class="text-center">E-Commerce Store</h3>

    <p class="text-center">Communications is at the heart of e-commerce and community</p>

  </div>

  <!-- fourth child -->
    <div class="row px-3">
        <div class="col-md-10">
             <!-- prodducts -->

         <div class="row">
             <!-- fetchin product -->
 <?php
getproducts();
get_unique_categories();
get_unique_brands();
// $ip = getIPAddress();
//cart();  
// echo 'User Real IP Address - '.$ip;  

   ?>
          
     <!-- row end  -->
</div>
   <!-- col end -->


</div>
     <div class="col-md-2 bg-secondary p-0">
      <!-- brands to be displayed -->

     <ul class="navbar-nav me-auto text-center">
          <li class="nav-item bg-info">
          <a href="#" class="nav-link text-light"><h4>Delivery Brands</h4></a>
    </li>
<?php

getbrands();

?>
     
         </ul>
         <!-- categories to be displayed -->
         <ul class="navbar-nav me-auto text-center">
          <li class="nav-item bg-info">
          <a href="#" class="nav-link text-light"><h4>Categories</h4></a>
          </li>
          <?php

           getcategory();

?>
         
         </ul>

        </div>
        </div>

   <!-- last chikd-->
      <!-- include footer -->
       <?php include('./includes/footer.php');?>


</div>
        

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        
        
        
</body>

</html>