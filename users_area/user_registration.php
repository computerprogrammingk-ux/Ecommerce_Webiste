
<?php
include('../includes/connect.php');
//include('C:\wamp\www\project2\admin_area\functions\common_function.php');
include('../admin_area/functions/common_function.php');
//\functions\common_function.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User -registration</title>

    <!--  bootstrp css link -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
rel="stylesheet" 
integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
crossorigin="anonymous">
	
<!-- font awesome link  -->
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" 
integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" 
crossorigin="anonymous" 
referrerpolicy="no-referrer" />

</head> -->
<body>
    
<div class="container-fluid m-3">
    <h2 class="text-center"> New User Registration</h2>
    <div class="row d-flex align-items-center justify-content-center">
        <div class="lg-12 col-xl-6">
            <form action="" method="post" enctype="multipart/form-data">
               <!-- usernam field -->
            <div class="form-outline mb-4">
                    <label for="user_username" class="form_lable">username</label>
                    <input type="text" id="user_username" class="form-control"
                    placeholder="Enter your username" autocomplete="off"
                     require="required" name="user_username">
                </div>

                 <!-- email field -->
              <div class="form-outline mb-4">
                    <label for="user_email" class="form_lable">Email</label>
                    <input type="email" id="user_email" class="form-control"
                    placeholder="Enter your email" outocomplete="off"
                     require="required" name="user_email">
                </div>

                 <!-- image field -->
               <div class="form-outline mb-4">
                    <label for="user_image" class="form_lable">User Image</label>
                    <input type="file" id="user_image" class="form-control"
                     require="required" name="user_image">
                </div>
               
                 <!-- password field -->
              <div class="form-outline mb-4">
                    <label for="user_password" class="form_lable">Password</label>
                    <input type="password" id="user_password" class="form-control"
                    placeholder="Enter your password" outocomplete="off"
                     require="required" name="user_password">
                </div>

                <!-- confirm password field -->
              <div class="form-outline mb-4">
                    <label for="conf_user_password" class="form_lable"> Confirm Password</label>
                    <input type="password" id="conf_user_password" class="form-control"
                    placeholder="Confirm password" outocomplete="off"
                     require="required" name="conf_user_password">
                </div>

                 <!-- address field -->
              <div class="form-outline mb-4">
                    <label for="user_address" class="form_lable">Address</label>
                    <input type="text" id="user_address" class="form-control"
                    placeholder="Enter your address" outocomplete="off"
                     require="required" name="user_address">
                </div>

                
                 <!-- contact field -->
              <div class="form-outline mb-4">
                    <label for="user_contact" class="form_lable">Contact</label>
                    <input type="text" id="user_contact" class="form-control"
                    placeholder="Enter your mobile number" outocomplete="off"
                     require="required" name="user_contact">
                </div>
 
                <div class="mt-4 pt-2">
                    <input type="submit"value="Register" class="bg-info py-2 px-3 border-0"
                    name="user_register">
                    <p class="small fw-bold mt-2 pt-1">Already have an account? 
                        <a  href="user_login.php" class="text-danger"> Login</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>

<!-- code php -->
 <?php
 if(isset($_POST['user_register'])){
    $user_username=$_POST['user_username'];
    $user_email=$_POST['user_email'];
    $user_password=$_POST['user_password'];
  //  $hash_password=password_hash($user_password,PASSWORD_DEFAULT);
    $hash_password=md5($user_password);
    $conf_user_password=$_POST['conf_user_password'];
    $user_address=$_POST['user_address'];
    $user_contact=$_POST['user_contact'];
    $user_image=$_FILES['user_image']['name'];
    $user_image_tmp=$_FILES['user_image']['tmp_name'];
    $user_ip=getIPAddress();

    //select query
    $selec_query="select*from user_table where username='$user_username' 
    or user_email='$user_email'";
    $result=mysqli_query($con,$selec_query);
    $rows_count=mysqli_num_rows($result);
    if($rows_count>0){
        echo "<script>alert('Username and email already exist')</script>";
 
    }
    else if($user_password!=$conf_user_password){
        echo "<script>alert('password do not match')</script>"; 
    }

   else{
     //insert query
     move_uploaded_file($user_image_tmp,"./user_images/$user_image");
     $insert_query="insert into user_table 
  (username,user_email,user_password,user_image,user_ip,user_address,user_mobile)
  values('$user_username','$user_email','$hash_password','$user_image','$user_ip','$user_address','$user_contact')"; 
      $sql_execute=mysqli_query($con,$insert_query);
   
     if($sql_execute){
        echo "<script>alert('Data inserted successfull')</script>";
     }
     else{
        die(mysqli_error($con));
     }}

     //selecting cart items

     $select_cart_item="select *from cart_details where ip_address='$user_ip'";
     $result_cart=mysqli_query($con,$select_cart_item);
     $rows_count=mysqli_num_rows($result_cart);
     if($rows_count>0){
        $_SESSION['username']=$user_username;
        echo "<script>alert('You have items in your cart')</script>";
        echo "<script>window.open('checkout.php','_self')</script>";
      }else{
        echo "<script>window.open('../index.php','_self')</script>";
      }


 }
 ?>