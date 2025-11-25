<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Orders</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>   

<?php
@session_start();
include('../includes/connect.php'); // تأكد من تضمين الاتصال بقاعدة البيانات

if (!isset($_SESSION['username'])) {
    echo "<h3 class='text-center text-danger mt-5'>Please log in to see your orders.</h3>";
    exit();
}

$username = $_SESSION['username'];

// جلب user_id بناءً على اسم المستخدم
$get_user = "SELECT * FROM user_table WHERE username='$username'";
$result = mysqli_query($con, $get_user);
$row_fetch = mysqli_fetch_assoc($result);
$user_id = $row_fetch['user_id'];
?>

<div class="container mt-5">
    <!-- <h3 class="text-success text-center mb-4">My Pending Orders</h3> -->
    <table class="table table-bordered text-center">
        <thead class="bg-info text-white">
            <tr>
                <th>Sl No</th>
                <th>Invoice Number</th>
                <th>Product ID</th>
                <th>Quantity</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody class="bg-light">
        <?php
        $get_pending_orders = "SELECT * FROM orders_pending WHERE user_id=$user_id ";
        // $get_orddders="select *from user_orders where user_id=$user_id and 
        // order_status='pending'";
        $result_pending = mysqli_query($con, $get_pending_orders);
        $number = 1;

        while ($row = mysqli_fetch_assoc($result_pending)) {
            $invoice_number = $row['invoice_number'];
            $product_id = $row['product_id'];
            $quantity = $row['quantity'];
            $order_status = $row['order_status'];

            echo "<tr>
                    <td>$number</td>
                    <td>$invoice_number</td>
                    <td>$product_id</td>
                    <td>$quantity</td>
                    <td class='text-" . ($order_status == 'pending' ? 'danger' : 'success') . "'>$order_status</td>
                  </tr>";

            $number++;
        }

        if ($number === 1) {
            echo "<tr><td colspan='5' class='text-center text-muted'>No pending orders found.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

</body>
</html>
