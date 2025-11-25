<?php

if(isset($_GET['delete_users'])){
    $delete_id=$_GET['delete_users'];
   //echo  $delete_id;

   $delete_user="Delete from user_table where user_id= $delete_id";
   $result_user=mysqli_query($con,$delete_user);

   if($result_user){
    echo "<script>alert('Product user successfully')</script>";
    echo "<script>window.open('home.php','_self')</script>";

   }

}
?>