

<?php
include('../includes/connect.php');
 //include('C:\wamp\www\project2\admin_area\functions\common_function.php');
 include('../admin_area/functions/common_function.php');
@session_start();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User -Login</title>

    <!--  bootstrp css link -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
rel="stylesheet" 
integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
crossorigin="anonymous">
	
<!-- font awesome link  -->
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" 
integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" 
crossorigin="anonymous" 
referrerpolicy="no-referrer" /> -->

</head> 

<style>
    body{
        overflow-x:hidden;
    }
</style>
<body>
    
<div class="container-fluid m-3">
    <h2 class="text-center"> User Login</h2>
    <div class="row d-flex align-items-center justify-content-center">
        <div class="col-lg-12 col-xl-6">
            <form action="" method="post" enctype="multipart/form-data">
               <!-- usernam field -->
            <div class="form-outline mb-4">
                    <label for="user_username" class="form_label">username</label>
                    <input type="text" id="user_username" class="form-control"
                    placeholder="Enter your username" 
                    required name="user_username"autocomplete="new-username" >
                    

                </div>

                 <!-- password field -->
         <div class="form-outline mb-4">
                <label for="user_password" class="form-label">Password</label>
                <input type="password" id="user_password" class="form-control"
             placeholder="Enter your password"  autocomplete="new-password"
             required name="user_password">
             </div>

 
                <div class="mt-4 pt-2">
                    <input type="submit"value="Login" class="bg-info py-2 px-3 border-0"
                    name="user_login">
                    <p class="small fw-bold mt-2 pt-1">Don't have an account?
                        <a  href="user_registration.php" class="text-danger">Register</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>

<?php

if(isset($_POST['user_login'])){
    $user_username=$_POST['user_username'];
    $user_password=$_POST['user_password'];
   $select_query="select *from user_table where username='$user_username'";
   $result=mysqli_query($con,$select_query);
   $rows_count=mysqli_num_rows($result);
   $rows_data=mysqli_fetch_assoc($result);
   $user_ip=getIPAddress();

    //cart item
    $select_query_cart="select *from cart_details where ip_address='$user_ip'";
    $select_cart=mysqli_query($con, $select_query_cart);
    $rows_count_cart=mysqli_num_rows($select_cart);
   if($rows_count>0){
      $_SESSION['username']=$user_username;
    if(md5($user_password) == $rows_data['user_password']){
        // echo "<script>alert('Login successfull')</script>";
        if($rows_count==1 and $rows_count_cart==0){
            $_SESSION['username']=$user_username;
            echo "<script>alert('Login successfull 1')</script>"; 
            echo "<script>location.href='profile.php';</script>";

        }
        else{
            $_SESSION['username']=$user_username;
            echo "<script>alert('Login successfull 2')</script>";  
            echo "<script>location.href='payment.php';</script>";

        } }
    else{
        echo "<script>alert('Invalid Credentails 1')</script>";
    }

   }
   else{
    echo "<script>alert('Invalid Credentails 2')</script>";
   }
}
?>