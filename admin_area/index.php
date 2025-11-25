
<?php 

include('../includes/connect.php');

if (isset($_POST['login_admin'])) {
    $admin_name = $_POST['admin_name'];
    $admin_email = $_POST['admin_email'];
    $admin_password = $_POST['admin_password'];

    if (!empty($admin_name) && !empty($admin_email) && !empty($admin_password)) {
        $select_query = "SELECT * FROM admin_table WHERE admin_name = '$admin_name' AND admin_email = '$admin_email'";
        $result = mysqli_query($con, $select_query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $stored_hashed_password = $row['admin_password'];

               if(($admin_password)==$stored_hashed_password){
                echo "<script>alert('تم تسجيل الدخول بنجاح');</script>";
                
              
            echo "<script>window.open('home.php','_self')</script>";
            } else {
                echo "<script>alert('كلمة المرور غير صحيحة');</script>";
            }
        } else {
            echo "<script>alert('بيانات الدخول غير صحيحة');</script>";
        }
    } else {
        echo "<script>alert('جميع الحقول مطلوبة');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Users</title>
    
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .payment_img{
        width: 90%;
        margin:auto;
        display:block;
    }
</style>
</head>
<body class="bg-light">
<div class="container mt-3">
    <h1 class="text-center">Contact Admin</h1>
    <div class="row">
        <!-- الصورة على اليسار -->
        <div class="col-md-6 d-flex justify-content-center align-items-center">
        
                <img src="../images/admin22.jpg" alt="" class="payment_img">
            
        </div>

        <!-- الفورم على اليمين -->
        <div class="col-md-6">
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-outline mb-4">
                    <label for="admin_name" class="form-label">Admin Name</label>
                    <input type="text" name="admin_name" id="admin_name"
                           class="form-control" placeholder="Enter admin name"
                           autocomplete="non_admin_name" required>
                </div>

                <div class="form-outline mb-4">
                    <label for="admin_email" class="form-label">Admin Email</label>
                    <input type="email" name="admin_email" id="admin_email"
                           class="form-control" placeholder="Enter admin email"
                           autocomplete="off"
                           required>
                </div>

                <div class="form-outline mb-4">
                    <label for="admin_password" class="form-label">Admin Password</label>
                    <input type="password" name="admin_password" id="admin_password"
                           class="form-control" placeholder="Enter admin password"
                           autocomplete="off" required>
                </div>

                <div class="form-outline mb-4 text-center">
                    <input type="submit" name="login_admin"
                           class="btn btn-info mb-3" value="Lgin Admin">
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
