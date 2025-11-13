   <?php

   include 'config.php';

   session_start();

   $user_id = $_SESSION['user_id'];

   if(!isset($user_id)){
      header('location:login.php');
   }

   ?>

<?php include 'include_HTMLheader.php'; ?>
      
   <?php include 'header.php'; ?>

   <div class="heading">
   <p> <a href="home.php">Home</a> / Orders </p>
</div>

<!-- <section class="placed-orders">

   <h1 class="title">placed orders</h1>

   <div class="box-container">

      <?php
         $order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE user_id = '$user_id'") or die('query failed');
         if(mysqli_num_rows($order_query) > 0){
            while($fetch_orders = mysqli_fetch_assoc($order_query)){
      ?>
      <div class="box">
         <p> placed on : <span><?php echo $fetch_orders['placed_on']; ?></span> </p>
         <p> name : <span><?php echo $fetch_orders['name']; ?></span> </p>
         <p> number : <span><?php echo $fetch_orders['number']; ?></span> </p>
         <p> email : <span><?php echo $fetch_orders['email']; ?></span> </p>
         <p> address : <span><?php echo $fetch_orders['address']; ?></span> </p>
         <p> payment method : <span><?php echo $fetch_orders['method']; ?></span> </p>
         <p> your orders : <span><?php echo $fetch_orders['total_products']; ?></span> </p>
         <p> total price : <span>Rs.<?php echo $fetch_orders['total_price']; ?>/-</span> </p>
         <p> payment status : <span style="color:<?php if($fetch_orders['payment_status'] == 'pending'){ echo 'red'; }else{ echo 'green'; } ?>;"><?php echo $fetch_orders['payment_status']; ?></span> </p>
         </div>
      <?php
       }
      }else{
         echo '<p class="empty">no orders placed yet!</p>';
      }
      ?>
   </div>

</section> -->

<div class="order-container">
<table cellspacing = "0" border="1px" class="list-table">
            <thead>
              <tr>
                <th>S.No</th>
                <th>Name</th>
                <th>Number</th>
                <th>Email</th>
                <th>Method</th>
                <th>Total_products</th>
                <th>Total_price</th>
                <th>Placed_on</th>
                <th>Status</th>
              </tr>
            </thead>

            <tbody>
              <?php
                
                include 'config.php';
                $sql = "SELECT * FROM orders";
                $result = mysqli_query($conn,$sql);

                $i = 1;

                if(mysqli_num_rows($result) > 0){
                  while($row=mysqli_fetch_assoc($result)){
                    $id = $row['id'];
                    // $user_id = $row['user_id'];
                    $name=$row['name'];
                    $number=$row['number'];
                    $email = $row['email'];
                    $method = $row['method'];
                    $total_products = $row['total_products'];
                    $total_price = $row['total_price'];
                    $placed_on = $row['placed_on'];
                    $status = $row['payment_status'];
                    echo 
                    ' <tr>
                      <td>'. $i.'</td>
                      <td>'. $name .'</td>
                      <td>'. $number .'</td>
                      <td>'. $email .'</td>
                      <td>'. $method .'</td>
                      <td>'. $total_products .'</td>
                      <td>'. $total_price .'</td>
                      <td>'. $placed_on .'</td>

                      <td> '.$status.'</td>

                     
                    </tr> 
                    
                    ';
                    $i++;
                    

                  }
                }
                  else{
                     echo'<tr>
                      <td colspan="11">
                        no data found
                      </td>
                    </tr>';
                  }
              ?>
          </tbody>
        </table>
</div>










   <?php include 'footer.php'; ?>

   <!-- custom js file link  -->
   <!-- <script src="js/script.js"></script>

   </body>
   </html> -->