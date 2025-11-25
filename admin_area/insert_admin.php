
<?php

include('../includes/connect.php');
if (isset($_POST['insert_admin'])) {
    $admin_name = $_POST['admin_name'];
    $admin_email = $_POST['admin_email'];
    $admin_password = $_POST['admin_password'];


    if (!empty($admin_name) && !empty($admin_email) && !empty($admin_password)) {

       $hashed_password = md5($admin_password);
       //select query
    $selec_query="select*from admin_table where admin_name='$admin_name' 
    or admin_email='$admin_email'";
    $result=mysqli_query($con,$selec_query);
    $rows_count=mysqli_num_rows($result);
    if($rows_count>0){
        echo "<script>alert('Username and email already exist')</script>";
 
    }
   
        else{

        
        $stmt =("INSERT INTO admin_table (admin_name,admin_email,admin_password) VALUES 
        ('$admin_name','$admin_email','$hashed_password')");
        $rseult=mysqli_query($con,$stmt);

    
        if ($rseult) {
            echo "<script>alert('Admin added successfully'</script>,";
            echo "<script>window.open('home.php','_self')</script>";

        } else {
           
            echo "<script>alert('An error occurred while adding the admin.')</script>";
        }
        }
    
    
    
}
else {
    echo "<script>alert('Please fill in all the fields.')</script>";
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
</head>
<body class="bg-light">
    <div class="container mt-3">
        <h1 class="text-center">Add Admin</h1>
        
        <!-- Form -->
        <form action="insert_admin.php" method="post" enctype="multipart/form-data">
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="admin_name" class="form-label">Admin Name</label>
                <input type="text" name="admin_name" id="admin_name"
                       class="form-control" placeholder="Enter admin name"
                       autocomplete="off" required>
            </div>

            <div class="form-outline mb-4 w-50 m-auto">
                <label for="admin_email" class="form-label">Admin Email</label>
                <input type="email" name="admin_email" id="admin_email"
                       class="form-control" placeholder="Enter admin email"
                       autocomplete="off" required>
            </div>

            <div class="form-outline mb-4 w-50 m-auto">
                <label for="admin_password" class="form-label">Admin Password</label>
                <input type="password" name="admin_password" id="admin_password"
                       class="form-control" placeholder="Enter admin password"
                       autocomplete="off" required>
            </div>

            <div class="form-outline mb-4 w-50 m-auto text-center">
                <input type="submit" name="insert_admin"
                       class="btn btn-info mb-3" value="Add Admin">
            </div>
        </form>
    </div>
</body>
</html>
