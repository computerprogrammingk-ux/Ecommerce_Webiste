
<?php 
 if(isset($_GET['edit_products'])){
    $edit_id=$_GET['edit_products'];
    //echo $edit_id;

    $get_data="select *from products where product_id=$edit_id";
    $result=mysqli_query($con,$get_data);
    $row=mysqli_fetch_assoc($result);
    $product_title=$row['product_title'];
    $product_description=$row['product_description'];
    $product_keywords=$row['product_keywords'];
    $product_price=$row['product_price'];
    $category_id=$row['category_id'];
    $brands_id=$row['brands_id'];
    $product_image1=$row['product_image1'];
    $product_image2=$row['product_image2'];
    $product_image3=$row['product_image3'];

// fetching category name
$select_category="select *from categories where category_id=$category_id";
$result_category=mysqli_query($con,$select_category);
$row_category=mysqli_fetch_assoc($result_category);
$categor_title=$row_category['category_title'];
//echo $categor_title;

// fetching brands name
$select_brands="select *from brands where brands_id=$brands_id";
$result_brands=mysqli_query($con,$select_brands);
$row_brands=mysqli_fetch_assoc($result_brands);
$brands_title=$row_brands['brands_title'];
// echo $brands_title;


 }
?>


<div class="container mt-5">
<h1 class="text-center">Edit Products</h1>
<form action="" method="post" enctype="multipart/form-data">
    <div class="form-outline w-50 m-auto mb-4">
        <lable class="form-lable" for="product_title">Product Title</lable>
        <input type="text" id="product_title" name="product_title"
        class="form-control" require="required" value="<?php echo $product_title;?>">
    </div>

    <div class="form-outline w-50 m-auto mb-4">
        <lable class="form-lable" for="product_desc">Product Description</lable>
        <input type="text" id="product_desc" name="product_desc"
        class="form-control" require="required" value="<?php echo  $product_description;?>">
    </div>

    
    <!-- <div class="form-outline w-50 m-auto mb-4">
        <lable class="form-lable" for="product_keywords">Product Keywords</lable>
        <input type="text" id="product_keywords" name="product_keywords"
        class="form-control" require="required"  value="<?php echo  $product_keywords;?>">
    </div> -->

    <div class="form-outline w-50 m-auto mb-4">
  <label class="form-label" for="product_keywords">Product Keywords</label>
  <input type="text" id="product_keywords" name="product_keywords" class="form-control" required value="<?php echo $product_keywords; ?>">
</div>



    <div class="form-outline w-50 m-auto mb-4">
             <select name="product_category" class="form-select">
             <lable class="form-lable" for="product_category">Product Categories</lable>
              <option value="<?php echo $category_id; ?>"><?php echo  $product_title; ?></option> 
             <?php

               $select_category_all="select *from categories ";
               $result_category_all=mysqli_query($con,$select_category_all);
              // $row_category_all=mysqli_fetch_assoc($result_category_all);
              while($row_category_all=mysqli_fetch_assoc($result_category_all)){
                $categor_title=$row_category_all['category_title'];
                $category_id=$row_category_all['category_id'];
                echo " <option value='$category_id'>$categor_title</option>";
              }
               //$categor_title_all=$row_category_all['category_title'];
               ?>
             </select>
    </div>

    <div class="form-outline w-50 m-auto mb-4">
             <select name="product_brands" class="form-select">
             <lable class="form-lable" for="product_brands">Product Brands</lable>
             <!-- <option value="<?php// echo $brands_title; ?>"><?php //echo $brands_title; ?></option> -->
             <option value="<?php echo $brands_id; ?>"><?php echo $brands_title; ?></option>

               <?php
               $select_brands_all="select *from brands ";
               $result_brands_all=mysqli_query($con,$select_brands_all);
              while($row_brands_all=mysqli_fetch_assoc($result_brands_all)){
                $brands_title=$row_brands_all['brands_title'];
                $brands_id=$row_brands_all['brands_id'];
                echo " <option value=' $brands_id'>$brands_title</option>";
              }
              
               ?>
              
             </select>
             </div>
   
    <div class="form-outline w-50 m-auto mb-4">
        <lable class="form-lable" for="product_image1">Product Image1</lable>
        <div class="d-flex">
        <input type="file" id="product_image1" name="product_image1"
        class="form-control w-90 m-auto" require="required">
        <img src="./product_images/<?php echo $product_image1;?>" alt="" class="product_img">
        </div>
    </div>
    <div class="form-outline w-50 m-auto mb-4">
        <lable class="form-lable" for="product_image2">Product Image2</lable>
        <div class="d-flex">
        <input type="file" id="product_image2" name="product_image2"
        class="form-control w-90 m-auto" require="required">
        <img src="./product_images/<?php echo $product_image2;?>" alt="" class="product_img">
        </div>
    </div>

    <div class="form-outline w-50 m-auto mb-4">
        <lable class="form-lable" for="product_image3">Product Image3</lable>
        <div class="d-flex">
        <input type="file" id="product_image3" name="product_image3"
        class="form-control w-90 m-auto" require="required">
        <img src="./product_images/<?php echo $product_image3;?>" alt="" class="product_img">
        </div>
    </div>

    <div class="form-outline w-50 m-auto mb-4">
        <lable class="form-lable" for="product_price">Product Price</lable>
        <input type="text" id="product_price" name="product_price"
        class="form-control" required value="<?php echo  $product_price;?>">
    </div>

  <div class="w-50 m-auto">
    <input type="submit" name="edit_products"  value="Update product" class="btn btn-info px-3 mb-3">
  </div>

</form>
</div>

<!-- editing products -->

<?php

// if(isset($_POST['edit_products'])){
//     $product_title=$_POST['product_title'];
//     $product_desc=$_POST['product_desc'];
//     $product_keywords=$_POST['product_keywords'];
//     $product_category=$_POST['product_category'];
//     $product_brands=$_POST['product_brands'];
//     $product_price=$_POST['product_price'];

//     $product_image1=$_FILES['product_image1']['name'];
//     $product_image2=$_FILES['product_image2']['name'];
//     $product_image3=$_FILES['product_image3']['name'];

//     $temp_image1=$_FILES['product_image1']['tmp_name'];
//     $temp_image2=$_FILES['product_image2']['tmp_name'];
//     $temp_image3=$_FILES['product_image3']['tmp_name'];

//     //checking  fields empty or not 
//     if($product_title=='' ||  $product_desc=='' ||$product_keywords==''||
//     $product_category=='' || $product_brands=='' ||  $product_price=='' or
//     $product_image1=='' || $product_image2=='' || $product_image3==''){

//     echo "<script>alert('please fill all fileds and continue the process')</script>";
//    }

//     //   if($product_title=='' || $product_desc=='' || $product_keywords=='' || 
//     //   $product_category=='' || $product_brands=='' || $product_price==''){
//     //     echo "<script>alert('Please fill all required fields.')</script>";
//     // }
    
    
   
//     else{
//         move_uploaded_file($temp_image1,"product_images/$product_image1");
//         move_uploaded_file($temp_image2,"product_images/$product_image2");
//         move_uploaded_file($temp_image3,"product_images/$product_image3");

//         //query to update products

//       //   $update_products="update products set 
//       //   product_title='$product_title',
//       //   product_description='$product_desc',
//       //   product_keywords='$product_keywords',
//       //  category_id=$product_category,
//       //  brands_id=$product_brands,
//       //   product_image1='$product_image1',
//       //   product_image2='$product_image2',
//       //   product_image3='$product_image3',
//       //   product_price='$product_price',
//       //   date=NOW() where product_id=$edit_id";

//       // $update_products = "UPDATE products SET 
//       // product_title='$product_title',
//       // product_description='$product_desc',
//       // product_keywords='$product_keywords',
//       // category_id=$product_category,
//       // brands_id=$product_brands,
//       // product_image1='$product_image1',
//       // product_image2='$product_image2',
//       // product_image3='$product_image3',
//       // product_price='$product_price',
//       // date=NOW() WHERE product_id=$edit_id";

//       $update_products = "UPDATE products SET 
//       product_title='$product_title',
//       product_description='$product_desc',
//       product_keywords='$product_keywords',
//       category_id=$product_category,
//       brands_id=$product_brands,
//       product_image1='$product_image1',
//       product_image2='$product_image2',
//       product_image3='$product_image3',
//       product_price='$product_price',
//       date=NOW()
//       WHERE product_id=$edit_id";


//         $result_update=mysqli_query($con,$update_products);
//         if($result_update){
//             echo "<script>alert('product updated successfully ')</script>";
//             echo "<script>window.open('../insert_product.php','_self')</script>";

//         }




        
//     }



// }


if(isset($_POST['edit_products'])){
  $product_title = $_POST['product_title'];
  $product_desc = $_POST['product_desc'];
  $product_keywords = $_POST['product_keywords'];
  $product_category = $_POST['product_category'];
  $product_brands = $_POST['product_brands'];
  $product_price = $_POST['product_price'];

  // الصور الجديدة (لو تم رفعها)
  $new_image1 = $_FILES['product_image1']['name'];
  $new_image2 = $_FILES['product_image2']['name'];
  $new_image3 = $_FILES['product_image3']['name'];

  $temp_image1 = $_FILES['product_image1']['tmp_name'];
  $temp_image2 = $_FILES['product_image2']['tmp_name'];
  $temp_image3 = $_FILES['product_image3']['tmp_name'];

  // تحقق من الحقول الأساسية فقط (بدون الصور)
  if($product_title=='' || $product_desc=='' || $product_keywords=='' ||
     $product_category=='' || $product_brands=='' || $product_price=='') {
      echo "<script>alert('Please fill all required fields.')</script>";
  } else {
      // لو تم رفع صور جديدة نستبدل، إذا لا نحتفظ بالقديمة
      if($new_image1 != ''){
          move_uploaded_file($temp_image1, "product_images/$new_image1");
      } else {
          $new_image1 = $product_image1;
      }

      if($new_image2 != ''){
          move_uploaded_file($temp_image2, "product_images/$new_image2");
      } else {
          $new_image2 = $product_image2;
      }

      if($new_image3 != ''){
          move_uploaded_file($temp_image3, "product_images/$new_image3");
      } else {
          $new_image3 = $product_image3;
      }

      // تحديث المنتج
      $update_products = "UPDATE products SET 
          product_title='$product_title',
          product_description='$product_desc',
          product_keywords='$product_keywords',
          category_id=$product_category,
          brands_id=$product_brands,
          product_image1='$new_image1',
          product_image2='$new_image2',
          product_image3='$new_image3',
          product_price='$product_price',
          date=NOW()
          WHERE product_id=$edit_id";

      $result_update = mysqli_query($con, $update_products);

      if($result_update){
          echo "<script>alert('Product updated successfully')</script>";
          echo "<script>window.open('home.php?view_products','_self')</script>";
      } else {
          echo "<script>alert('Failed to update product')</script>";
          echo mysqli_error($con); // لمساعدتك على تتبع الخطأ إن وجد
      }
  }
}

?>