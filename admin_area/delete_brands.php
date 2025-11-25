


<?php


if(isset($_GET['delete_brands'])){
    $delete_brands=$_GET['delete_brands'];

    $delete_query="delete from brands where brands_id=$delete_brands";
    $result=mysqli_query($con,$delete_query);

    if($result){
        echo "<script>alert('Brand is been delete successfully')</script>";
        echo "<script>window.open('home.php?view_categories.php','_self')</script>";
    }
}
?>