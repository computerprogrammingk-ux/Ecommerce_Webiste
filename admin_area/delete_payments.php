<?php

if(isset($_GET['delete_payments'])){
    $delete_id=$_GET['delete_payments'];
  // echo  $delete_id;

   $delete_payment="Delete from user_payments where payment_id=$delete_id";
   $result_payment=mysqli_query($con,$delete_payment);

   if($result_payment){
    echo "<script>alert('Product user successfully')</script>";
    echo "<script>window.open('home.php?list_payments','_self')</script>";

   }

}
?>