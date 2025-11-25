<h3 class="text-center text-success">All Orders</h3>
<table class="table table-bordered mt-5">
    <thead class="bg-info">
        <?php

        $get_orders="select *from user_orders";
        $result=mysqli_query($con,$get_orders);
        $row_count= mysqli_num_rows($result);
        if($row_count==0){
            echo "<h2 class='text-danger text-center mt-5'>No ordders yet</h2>";
        }
        else{
            echo "<tr class='text-center'>
            <th>sl on</th>
            <th>Due Amount</th>
            <th>Invoice number</th>
            <th>Total products</th>
            <th>Order Date</th>
            <th>status</th>
            <th>Delete</th>
            </tr>
            </thead>
            <tbody class='bg-secondary text-light'>";

            $number=0;
            while($row_data=mysqli_fetch_assoc($result)){
                $order_id=$row_data['order_id'];
                $user_id=$row_data['user_id'];
                $amount_due=$row_data['amount_due'];
                $invoice_number=$row_data['invoice_number'];
                $total_products=$row_data['total_products'];
                $order_date=$row_data['order_date'];
                $order_status=$row_data['order_status'];
                $number++;

              echo "<tr>
             <td>$number</td>
            <td>$amount_due</td>
            <td>$invoice_number</td>
            <td>$total_products</td>
            <td>$order_date</td>
            <td>$order_status</td>
              <td><a href='home.php?delete_orders= $order_id' class='text-light'> <i class='fa-solid fa-trash'></i></a></td>
        </tr>";

            }
        }

        ?>
        <!-- <tr class="text-center">
        <th>sl on</th>
        <th>Due Amount</th>
        <th>Invoice number</th>
        <th>Total products</th>
        <th>Order Date</th>
        <th>status</th>
        <th>Delete</th>
        </tr> -->
    <!-- </thead>
    <tbody class="bg-secondary text-light">
        <tr  class="text-center "> -->
            <!-- <td>1</td>
            <td>a</td>
            <td>b</td>
            <td>n</td>
            <td>i</td>
            <td>m</td>
            <td>p</td>
        </tr> -->
    </tbody>
</table>