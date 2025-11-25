
<?php
include('../includes/connect.php');
 //include('C:\wamp\www\project2\admin_area\functions\common_function.php');
 include('../admin_area/functions/common_function.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>payment page</title>

       <!--  bootstrp css link -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
rel="stylesheet" 
integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
crossorigin="anonymous">

<style>
    .payment_img{
        width: 90%;
        margin:auto;
        display:block;
    }
</style>
</head>
<body>

     <!-- php code to access user id -->
      <?php
      $user_ip=getIPAddress();
      $get_user="select *from user_table where user_ip='$user_ip'";
      $result=mysqli_query($con,$get_user);
      //$run_query=mysqli_fetch_array($result);
    //  $user_id=$run_query['user_id'];
    $row     = mysqli_fetch_assoc($result);        // قد تكون null
$user_id = isset($row['user_id']) ? (int)$row['user_id'] : 0;
      ?>
    <div class="container">
        <h2 class="text-center text-info">Payment options</h2>
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-md-6">
            <a href="https://www.paypal.com" target="_blank">
                <img  src="../images/upi.jpg" alt="" class="payment_img"></a>
            </div>
            <div class="col-md-6">
            <a href="order.php?user_id=<?php echo $user_id ;?>"><h2 class="text-center"> Pay offline </h2></a>
            </div>
        </div>
    </div>
</body>
</html>