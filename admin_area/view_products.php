
    <h3 class="text-center text-success">All products</h3>
    <table class="table table-bordered mt-5">
        <thead class="bg-info">
        <tr class="text-center">
            <th>Product ID</th>
            <th>Product Title</th>
            <th>Product Image</th>
            <th>Product_price</th>
            <th>Total sold</th>
            <th>Status</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        </thead>
        <tbody class="bg-secondary text-light">
            <?php
            $get_product="select *from products";
            $result=mysqli_query($con,$get_product);
            $number=0;
            while($row=mysqli_fetch_assoc($result)){
                $product_id=$row['product_id'];
                $product_title=$row['product_title'];
                $product_image1=$row['product_image1'];
                $product_price=$row['product_price'];
                //$product_price=$row['product_price'];
                $status=$row['status'];
                $number++;
            //     echo "<tr class='text-center'>
            //     <td>$number</td>
            //     <td>$product_title</td>
            //     <td><img src='./product_images/$product_image1' class='product_img'></td>
            //     <td>$product_price</td>
            //     <td>0</td>
            //     <td>$status</td>
            //     <td><a href='' class='text-light'><i class='fa-solid fa-pen-to-square'></i></a></td>
            //     <td><a href='' class='text-light'><i class='fa-solid fa-trash'></i></a></td>
            // </tr>";

            
            ?>
            <tr class='text-center'>
                <td> <?php echo $number ?></td>
                <td><?php echo $product_title ?></td>
                <td><img src='./product_images/<?php echo$product_image1?>' class='product_img'></td>
                <td> <?php echo $product_price?></td>
                <td><?php 
               $get_count="select *from orders_pending where product_id=$product_id";
               $result_count=mysqli_query($con,$get_count);
               $row_count=mysqli_num_rows($result_count);
               echo  $row_count;

                ?>
                </td>
                <td> <?php echo $status ?></td>
                <td><a href='home.php?edit_products=<?php echo $product_id?>' class='text-light'><i class='fa-solid fa-pen-to-square'></i></a></td>
                
            <td><a href='home.php?delete_products=<?php echo $product_id?>' 
               type='button' class='text-light' data-toggle='modal'
              data-target='#exampleModal'><i class='fa-solid fa-trash'></i></a></td>
   
         
            </tr><?php }?>
        </tbody>
    </table>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
 aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-body">
        <h4>Are you sure you want to delete this?</h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <a href="home.php?view_product" class="text-light text-decoration-none">No</a></button>
        <button type="button" class="btn btn-primary"> 
            <a href='home.php?delete_product=<?php echo  $product_id; ?>'  
         class="text-light text-decoration-none" >Yes</a></button>
      </div>
    </div>
  </div>
</div>