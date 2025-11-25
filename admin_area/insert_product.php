

<style>
.card-img-top {
  width: 80%;          /* تخلي الصورة بعرض الكارد */
  height: 100px;        /* كل الصور نفس الارتفاع */
  object-fit: contain;  /* يخلي الصورة داخل الإطار بدون تشويه */
  background: #f9f9f9;  /* لون خلفية خفيف يبان لو الصورة أصغر من الإطار */
  padding: 5px;         /* مسافة صغيرة حول الصورة */
}


</style>
<?php
include('../includes/connect.php');

if(isset($_POST['insert_product'])){
    $product_title=$_POST['product_title'];
    $description=$_POST['description'];
    $product_keywords=$_POST['product_keywords'];
    $product_category=$_POST['product_category'];
    $product_brands=$_POST['product_brands'];
    $product_price=$_POST['product_price'];
    $product_status="true";

    // accessing image
    $product_image1=$_FILES['product_image1']['name'];
    $product_image2=$_FILES['product_image2']['name'];
    $product_image3=$_FILES['product_image3']['name'];

    //accessing image tmp name
    $temp_image1=$_FILES['product_image1']['tmp_name'];
    $temp_image2=$_FILES['product_image2']['tmp_name'];
    $temp_image3=$_FILES['product_image3']['tmp_name'];

    //checking empty condition
    if($product_title==''or  $description==''or $product_keywords==''or 
     $product_category==''or   $product_brands=='' or  $product_price=='' or
     $product_image1=='' or $product_image2=='' or $product_image3==''){
        echo "<script>alert('please fill all the available fields')</script>";
        exit();
     }
     else{

        move_uploaded_file($temp_image1,"./product_images/$product_image1");
        move_uploaded_file($temp_image2,"./product_images/$product_image2");
        move_uploaded_file($temp_image3,"./product_images/$product_image3");

        //insert query
        $insert_product="insert into products
        (product_title,product_description,product_keywords,
        category_id,brands_id,
        product_image1,product_image2,product_image3,
        product_price,date,status) values
        ('$product_title','$description','$product_keywords',
        '$product_category','$product_brands',
        '$product_image1','$product_image2','$product_image3',
        '$product_price',NOW(),' $product_status')";
         $result_query=mysqli_query($con,$insert_product);
         if($result_query){
            echo "<script>alert('Successfully inserted the product ')</script>";

         }
    }  




}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Product-Admin DDashbord</title>
    <!-- bootstrp css link  -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
rel="stylesheet" 
integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
crossorigin="anonymous">

<!-- font awesome link  -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" 
integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" 
crossorigin="anonymous" 
referrerpolicy="no-referrer" />

<!--   css file -->
<link rel="stylesheet" href="../style.css">

</head>
<body class="bg-light">
    <div class="container mt-3">
        <h1 class="text-center">Insert Products</h1>
        <!-- Form -->
         <form action="" method="post" enctype="multipart/form-data">
             <div class="form outtline mb-4 w-50 m-auto">
                <label for="product_title" class="form-label">Product title</label>
                <input type="text" name="product_title" id="product_title"
                class="form-control" placeholder="Enter product title"
                 autocomplete="off" required="required">
             </div>
        <!-- description -->
             <div class="form outtline mb-4 w-50 m-auto">
                <label for="description" class="form-label">Product description</label>
                <input type="text" name="description" id="description"
                class="form-control" placeholder="Enter product description"
                 autocomplete="off" required="required">
             </div>

                     <!-- keywords -->
                     <div class="form outtline mb-4 w-50 m-auto">
                <label for="keywords" class="form-label">Product keywords</label>
                <input type="text" name="product_keywords" id="product_keywords"
                class="form-control" placeholder="Enter product keywords"
                 autocomplete="off" required="required">
             </div>
             <!-- categories -->
              <div class="form-outline mb-4 w-50 m-auto">
                <select name="product_category" id="" 
                class="form-select">
                <option value="">Select a Category</option>
                   <?php
                   $select_query="select *from categories";
                   $result_query=mysqli_query($con,$select_query);
                   
                   while($row=mysqli_fetch_assoc($result_query)){
                    $category_title=$row['category_title'];
                    $category_id=$row['category_id'];
                    echo "<option value='$category_id'>$category_title</option>";
                   }
                   ?>


                </select>
              </div>
                   <!-- Brands -->
                   <div class="form-outline mb-4 w-50 m-auto">
                <select name="product_brands" id="" 
                class="form-select">
                <option value="">Select a brands</option>
           <?php
                   $select_query="select *from brands";
                   $result_query=mysqli_query($con,$select_query);
                   
                   while($row=mysqli_fetch_assoc($result_query)){
                    $brands_title=$row['brands_title'];
                    $brands_id=$row['brands_id'];
                    echo "<option value='$brands_id'>$brands_title</option>";
                   }
                   ?>

                </select>
              </div>
              
                     <!-- image 1 -->
                     <div class="form outtline mb-4 w-50 m-auto">
                <label for="product_image1" class="form-label">Product image 1</label>
                <input type="file" name="product_image1" id="product_image1"
                class="form-control" 
                 autocomplete="off" required="required">
             </div>

             
                     <!-- image 2-->
                     <div class="form outtline mb-4 w-50 m-auto">
                <label for="product_image2" class="form-label">Product image 2</label>
                <input type="file" name="product_image2" id="product_image2"
                class="form-control" 
                 autocomplete="off" required="required">
             </div>
             
                     <!-- image 3-->
                     <div class="form outtline mb-4 w-50 m-auto">
                <label for="product_image3" class="form-label">Product image 3</label>
                <input type="file" name="product_image3" id="product_image3"
                class="form-control" 
                 autocomplete="off" required="required">
             </div>
                         <!-- price -->
                         <div class="form outtline mb-4 w-50 m-auto">
                <label for="price" class="form-label">Product price</label>
                <input type="text" name="product_price" id="product_price"
                class="form-control" placeholder="Enter product price"
                autocomplete="nope" required="required">
             </div>
                <!-- price -->
                <div class="form outtline mb-4 w-50 m-auto">
               <input type="submit" name="insert_product" class="btn btn-info mb-3" value="Insert products ">
            </div>
         </form>
    </div>

    
</body>
</html>