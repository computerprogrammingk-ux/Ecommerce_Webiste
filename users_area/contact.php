
<?php
include('../includes/connect.php');
include('../admin_area/functions/common_function.php');

//@session_start();

if (isset($_POST['send'])) {
    $name = $_POST['user_name'];
    $email = $_POST['user_email'];
    $message = $_POST['message'];

   
    if ($name == '' || $email == '' || $message == '') {
        echo "<script>alert('Please fill all the available fields');</script>";
    } else {
       
        $contact_query = "INSERT INTO contact_messages(contact_name, contact_email, message)
                          VALUES('$name', '$email', '$message')";
        $results = mysqli_query($con, $contact_query);

        if ($results) {
            echo "<script>alert('Message has been sent successfully');</script>";
            echo "<script>window.open('../index.php','_self');</script>";
          //  header("Location:../index.php?success=1");  
            exit(); // تأكد من إيقاف تنفيذ الكود بعد إعادة التوجيه
        } else {
            echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
        }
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
        .payment_img {
            width: 90%;
            margin: auto;
            display: block;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-3">
        <h1 class="text-center">Contact Us</h1>
        <hr>
        <div class="row">
            <!-- الصورة على اليسار -->
            <div class="col-md-6 d-flex justify-content-center align-items-center">
                <img src="../images/contact_us2.jpg" alt="" class="payment_img">
            </div>

            <!-- الفورم على اليمين -->
            <div class="col-md-6">
                <!-- تحقق إذا كانت هناك رسالة نجاح -->
                <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div class="alert alert-success">Data inserted successfully!</div>
                <?php endif; ?>

                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-outline mb-4">
                        <label for="user_name" class="form-label">User Name</label>
                        <input type="text" name="user_name" id="user_name"
                               class="form-control" placeholder="Enter your name"
                               autocomplete="non_admin_name" required>
                    </div>

                    <div class="form-outline mb-4">
                        <label for="user_email" class="form-label">Email</label>
                        <input type="email" name="user_email" id="user_email"
                               class="form-control" placeholder="Enter Email"
                               autocomplete="off" required>
                    </div>

                    <div class="form-outline mb-4">
                        <label for="message" class="form-label">Message</label>
                               <textarea name="message" id="message"
                                    class="form-control" placeholder="Enter your message"
                                 rows="5" required></textarea>
                                </div>

                    <div class="form-outline mb-4 text-center">
                        <input type="submit" name="send" class="btn btn-info mb-3" value="Send">
                    </div>

                </form>
            </div>
        </div>
    </div>
</body>
</html>
