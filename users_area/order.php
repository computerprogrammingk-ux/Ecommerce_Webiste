
<?php
include('../includes/connect.php');
include('../admin_area/functions/common_function.php');

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
}

$get_ip_address = getIPAddress();
$total_price = 0;
$count_products = 0;
$invoice_number = mt_rand();
$status = 'pending';

$cart_query = "SELECT * FROM cart_details WHERE ip_address='$get_ip_address'";
$result_cart = mysqli_query($con, $cart_query);

// نبدأ نحسب السعر وندخل الطلبات المعلقة
while ($row_cart = mysqli_fetch_array($result_cart)) {
    $product_id = $row_cart['product_id'];
    $quantity = ($row_cart['quantity'] > 0) ? $row_cart['quantity'] : 1;
    $count_products += $quantity;

    // جلب سعر المنتج
    $product_query = "SELECT * FROM products WHERE product_id=$product_id";
    $result_product = mysqli_query($con, $product_query);
    $row_product = mysqli_fetch_array($result_product);
    $product_price = $row_product['product_price'];

    $subtotal_product = $product_price * $quantity;
    $total_price += $subtotal_product;

    // إدخال كل منتج إلى جدول الطلبات المعلقة
    $insert_pending = "INSERT INTO orders_pending 
        (user_id, invoice_number, product_id, quantity, order_status)
        VALUES ($user_id, $invoice_number, $product_id, $quantity, '$status')";
    mysqli_query($con, $insert_pending);
}

// بعد الانتهاء، ندخل الطلب النهائي في جدول user_orders
$insert_order = "INSERT INTO user_orders 
    (user_id, amount_due, invoice_number, total_products, order_date, order_status)
    VALUES ('$user_id', '$total_price', '$invoice_number', '$count_products', NOW(), '$status')";
$result_order = mysqli_query($con, $insert_order);

if ($result_order) {
    echo "<script>alert('Orders are submitted successfully')</script>";
    echo "<script>window.open('profile.php','_self')</script>";
}

// أخيرًا، نفرغ السلة
$empty_cart = "DELETE FROM cart_details WHERE ip_address='$get_ip_address'";
mysqli_query($con, $empty_cart);
?>


