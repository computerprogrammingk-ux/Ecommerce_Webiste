<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    
    <!-- bootstrp css link  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
    rel="stylesheet" 
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
    crossorigin="anonymous">


<!-- 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" 
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" 
    crossorigin="anonymous"> -->

    <!-- font awesome link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" 
    integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" 
    crossorigin="anonymous" 
    referrerpolicy="no-referrer" />

    <style>
        body{
            overflow:hidden;
        }
    </style>
</head>
<body>
    
<div class="container-fluid mt-3">
    <h2 class="text-center mt-5">Admin Registration</h2>
    <div class="row d-flex justify-content-center align-items-center">
        <div class="col-lg-6 col-xl-5">
            <img src="../images/admin3.jpg" alt="Admin Registration" class="img_fluid">
        </div>
        <div class="col-lg-6 col-xl-4">
            <form action="" method="post">
                <div class="form-outline mb-4">
                    <label for="username" class="form-lable">Username</label>
                    <input type="text" id="username" 
                    name="username" placeholder="Enter your  username" 
                    required="required" class="form-control">
                </div>

                <div class="form-outline mb-4">
                    <label for="email" class="form-lable">Email</label>
                    <input type="email" id="email" 
                    name="email" placeholder="Enter your  email" 
                    required="required"  class="form-control">
                </div>

                <div class="form-outline mb-4">
                    <label for="password" class="form-lable">Password</label>
                    <input type="password" id="password" 
                    name="password" placeholder="Enter your  password" 
                    required="required" class="form-control">
                </div>

                <div class="form-outline mb-4">
                    <label for="confirm_password" class="form-lable"> Confirm Password</label>
                    <input type="password" id="password" 
                    name="confirm_password" placeholder="Enter your confirm password" 
                    required="required" class="form-control">
                </div>

                <div>
                    <input type="submit" class="bg-info py-2 border-0 " name="admin_registation" value="Register">
                    <p class="small fw-bold mt-2 pt-1">Don't you already have an account? <a href="admin_login.php" class="link-danger">Login</a></p>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>