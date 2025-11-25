
<?php
if(isset($_GET['edit_brands'])){
    $edit_brands=$_GET['edit_brands'];
    $get_brands="Select *from brands where brands_id=$edit_brands";
    $result=mysqli_query($con,$get_brands);
    $row=mysqli_fetch_assoc($result);
    $brands_title=$row['brands_title'];
    //echo $category_title;

}

if(isset($_POST['edit_brands'])){
    $brands_title=$_POST['brands_title'];
    $update_query="update brands set brands_title='$brands_title' where brands_id=$edit_brands";
    $result_cat=mysqli_query($con,$update_query);
    if($result_cat){
        echo "<script>alert('Brand is been updated successfully')</script>";
        echo "<script>window.open('home.php?view_categories.php','_self')</script>";
    }
}
?>

<div class="container mt-3">
    <h1 class="text-center">Edit Brand</h1>
    <form action="" method="post" class="text-center">
        <div class="form-outline mb-4 w-50 m-auto">
            <label for="brands_title" class="form-lable">Brand Title</label>
            <input type="text" name="brands_title" id="brands_title" class="form-control" required
            value="<?php echo $brands_title; ?>">
        </div>
        <input type="submit" value="Update Brand" class="btn btn-info px-3 mb-3" name="edit_brands">
    </form>
</div>