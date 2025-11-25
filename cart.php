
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
  <title>Ecommerce website-Cart details</title>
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

<style>
    .cart_img{
    width: 80px;
    height: 80px;
     object-fit:contain;
}
</style>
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
          <a class="nav-link" href="display_all.php">Products</a>
        </li>

            <!-- <li class="nav-item">
          <a class="nav-link" href="./users_area/user_registration.php">Register</a>
        </li> -->

           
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
    <sup><?php cart_item(); ?></sup></a>
      </li>
     </ul>
     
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
     
  <div class="bg-light">

<h3 class="text-center">E-Commerce Store</h3>

<p class="text-center">Communications is at the heart of e-commerce and community</p>
</div>

  <!-- fourh child-table -->
   <div class="container">
    <div class="row">
        <form action="" method="post">
        <table class="table table-bordered text-center">
         <!-- <thead>
            <tr>  
                <th>product Titel</th>
                <th>product Image</th>
                <th>Quantity</th>
                <th>Total price</th>
                <th>Remove</th>
                <th colspan="2">Operations</th>
            </tr>
            </thead> -->
            <tbody>
                <!-- php code to display dynamic data  -->
               <?php  

//global $con;
$get_ip_add= getIPAddress();
$total_price=0;
$cart_query="select *from cart_details where ip_address='$get_ip_add'";
// $result=mysqli_query($con,$cart_query);
// $result_count=mysqli_fetch_array($result);
// if($result_count>0){
  $result = mysqli_query($con, $cart_query);
  $result_count = mysqli_num_rows($result);
  if($result_count > 0){
  
echo "       <thead>
            <tr>  
                <th>product Titel</th>
                <th>product Image</th>
                <th>Quantity</th>
                <th>Total price</th>
                <th>Remove</th>
                <th colspan='2'>Operations</th>
            </tr>
            </thead>";

while($row=mysqli_fetch_array($result)){
  $product_id=$row['product_id'];
  $select_products="select *from products where product_id='$product_id'";
  $result_products=mysqli_query($con,$select_products);
   while($row_product_price=mysqli_fetch_array($result_products)){
    $product_price=array($row_product_price['product_price']);
    $price_table=$row_product_price['product_price'];
    $product_title=$row_product_price['product_title'];
    $product_image1=$row_product_price['product_image1'];
    $product_value=array_sum($product_price);
    $total_price+=$product_value;

               ?>
                <tr>
                    <td><?php  echo $product_title?></td>
                    <td>
                    <!-- <img src="/images/<?php// echo $product_image1?>" alt="" class="cart_img"> -->
                  <img src="./admin_area/product_images/<?php echo $product_image1?>" alt="" class="cart_img">
                    </td>
                    <td><input type="text" name="qty"
                     class="form-input w-50"></td>
                     <?php
                     $get_ip_add= getIPAddress();
                     if(isset($_POST['update_cart'])){
                        $quantities=$_POST['qty'];             
                        $update_cart="update cart_details set quantity=$quantities where
                         ip_address='$get_ip_add'";
                         $result_products_quantity=mysqli_query($con,$update_cart);
                       $total_price=$total_price*$quantities;

                     }

                     ?>
                    <td><?php echo $price_table?> /-</td>

                    <td><input type="checkbox" name="removeitem[]" value="<?php echo $product_id ?>"></td>
                    <td>
                     
                      <input type="submit" value="Update cart"
                        class="bg-info px-3 py-2 border-0 mx-3"
                        name="update_cart">

                        <input type="submit" value="Remove cart"
                        class="bg-info px-3 py-2 border-0 mx-3"
                        name="remove_cart">

                    </td>
                </tr>
                <?php }}} 
                else{
                  echo "<h2 class='text-center text-danger'>Cart is empty </h2>";
                }
                ?>
            </tbody>
        </table>
        <!-- subtotal -->
         <div class="d-flex mb-5">
           <?php
           $get_ip_add= getIPAddress();
         //  $total_price=0;
           $cart_query="select *from cart_details where ip_address='$get_ip_add'";
           $result=mysqli_query($con,$cart_query);
           $result_count=mysqli_fetch_array($result);
           if($result_count>0){
            echo "<h4 class='px-3'>Subtotal: <strong class='text-info'> $total_price /-</strong></h4>
                     
                <input type='submit' value='Continue shopping'
                        class='bg-info px-3 py-2 border-0 mx-3'
                        name='continue_shopping'>  
                 <button class='bg-secondary p-3 py-2 border-0 '> 
                  <a href='./users_area/checkout.php' class='text-light text-decoration-none'>Checkout</a></button>";
           }
           else{        
                echo " <input type='submit' value='Continue shopping' 
      class='bg-info px-3 py-2 border-0 mx-3'
         name='continue_shopping'>";
           }

           if(isset($_POST['continue_shopping'])){
            echo"<script>window.open('index.php','_self')</script>";
           }
           ?>
             
        </div>
    </div>
   </div>
</form>
  <!-- function to remove item -->
   <?php
   function remove_cart_item(){
    global $con;
    // if(isset($_POST['remove_cart'])){
    //   foreach($_POST['removeitem'] as $remove_id){
      if(isset($_POST['remove_cart']) && isset($_POST['removeitem'])){
        foreach($_POST['removeitem'] as $remove_id){
      
        echo $remove_id;
        $delete_query="Delete from cart_details where product_id=$remove_id";
        $run_delete=mysqli_query($con,$delete_query);
        if($run_delete){
          echo "<script>window.open('cart.php','_self')</script>";
        }
      }
    }
   }
   echo $remove_item=remove_cart_item();
   ?>




 <!-- third child -->
<!-- 
  <div class="bg-light">

    <h3 class="text-center">Hidden Store</h3>

    <p class="text-center">Communications is at the heart of e-commerce and community</p>
  </div>
 -->


   <!-- last chikd-->
      <!-- include footer -->
       <?php include('./includes/footer.php');?>


</div>
        

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        
        
        
</body>

</html>