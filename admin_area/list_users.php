<h3 class="text-center text-success">All Userss</h3>
<table class="table table-bordered mt-5">
    <thead class="bg-info">
        <?php

        $get_users="select *from user_table";
        $result=mysqli_query($con,$get_users);
       // $row_count=mysqli_fetch_assoc($result);
        $row_count = mysqli_num_rows($result);


        if($row_count==0){
            echo "<h2 class='text-danger text-center mt-5'>No Users yet</h2>";
        }
        else{
            echo "<tr class='text-center'>
            <th>sl on</th>
            <th>username</th>
            <th>User email</th>
            <th>User image</th>
            <th>User address</th>
            <th>User mobile</th>
             <th>Delete</th>
            </tr>
            </thead>
            <tbody class='bg-secondary text-light'>";

            $number=0;
            while($row_data=mysqli_fetch_assoc($result)){
                $user_id=$row_data['user_id'];
                $eusernam=$row_data['username'];
                $user_email=$row_data['user_email'];
                $user_image1=$row_data['user_image'];
                $user_address=$row_data['user_address'];
                $user_mobile=$row_data['user_mobile'];
                $number++;

              echo "<tr>
             <td>$number</td>
            <td> $eusernam</td>
            <td>$user_email</td>
            <td> <img src='../users_area/user_images/$user_image1' alt='$eusernam' class='product_img'/></td>
            <td>$user_address</td>
              <td>$user_mobile</td>
        
           
            <td><a href='home.php?delete_users=$user_id' 
            type='button' class='text-light' data-toggle='modal'
             data-target='#exampleModal'><i class='fa-solid fa-trash'></i></a></td>";
   
         

            }
        }

        ?>
     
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
            <a href="home.php?list_users" class="text-light text-decoration-none">No</a></button>
        <button type="button" class="btn btn-primary"> 
            <a href='home.php?delete_users=<?php echo  $user_id; ?>'  
         class="text-light text-decoration-none" >Yes</a></button>
      </div>
    </div>
  </div>
</div>