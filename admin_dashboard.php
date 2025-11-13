<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <!-- font awesome cdn link  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link rel="stylesheet" href="css/style.css">
</head>
<body>

 <div class="dashboard-container">
  <?php include 'admin_sidebar.php'; ?>
  <main>
    <?php include 'admin_navbar.php'; ?>

      <div class="dashboard-box-container">

        <div class="dashboard-box">
            <p>Amount of Total Pendings</p>
            <?php
              $select_pending=mysqli_query($conn,"SELECT sum(total_price) AS total FROM `orders` WHERE payment_status = 'pending'") or die('query failed');
              if(mysqli_num_rows($select_pending) > 0){
                while($row = mysqli_fetch_assoc($select_pending)){
                  $total_price = $row['total'];
                }
              }

            ?>
            <h2>Rs.<?php echo $total_price; ?></h2>
        </div>

        <div class="dashboard-box">
          <p>Amount of Completed Payments</p>
            <?php

              $select_completed = mysqli_query($conn, "SELECT sum(total_price) AS total FROM orders WHERE payment_status = 'completed'") or die('query failed');
              
              if(mysqli_num_rows($select_completed) > 0){
                while($fecth_completed = mysqli_fetch_assoc($select_completed)){
                  $total_price = $fecth_completed['total'];
                }
              }
            
            ?>
            <h2>Rs.<?php echo $total_price; ?></h2>
        </div>

        <div class="dashboard-box">
            <p>No. of Orders</p>
            <?php
              $select_orders = mysqli_query($conn, "SELECT * FROM orders") or die('query failed');

              $order_numbers = mysqli_num_rows($select_orders);
            ?>
            <h2><?php echo $order_numbers; ?></h2>
        </div>
        <div class="dashboard-box">
          <p>Products Added</p>
          <?php
            $select_products= mysqli_query($conn,"SELECT * FROM `products`");
            $product_number = mysqli_num_rows($select_products);
          
          ?>

          <h2><?php echo $product_number; ?></h2>
        </div>

        <div class="dashboard-box">
            <p>No of Users</p>
            <?php
              $select_user = mysqli_query($conn,"SELECT count(*) AS user_number FROM users WHERE user_type = 'user'");
               $user_number = mysqli_fetch_assoc($select_user);

            
            ?>

            <h2><?php echo $user_number['user_number']; ?></h2>
        </div>

        <div class="dashboard-box">
            <p>No. of Accounts</p>
            <?php
            
            $select_accounts = mysqli_query($conn,"SELECT * FROM users") or die("query failed");

            $total_accounts = mysqli_num_rows($select_accounts);
            
            
            ?>
            <h2><?php echo $total_accounts; ?></h2>
        </div>

      </div>

      <div class="dashboard-product-table">
        <p>Recent Products</p>
        <table cellspacing ="0" class="list-table">
          <thead>
            <tr>
              <th>S.No</th>
              <th>Name</th>
              <th>Price</th>
              <th>Date</th>
            </tr>
          </thead>

          <tbody>
            <?php
            
              $sql = "SELECT * FROM products order by date desc limit 5";
              $result = mysqli_query($conn,$sql);

              $i = 1;

              if(mysqli_num_rows($result) > 0){
                while($row=mysqli_fetch_assoc($result)){
                  // $id = $row['id'];
                
                  $name=$row['name'];
                  $price = $row['price'];
                  $image = $row['image'];
                  $date = $row['date'];
                  echo 
                  ' <tr>
                    <td>'. $i.'</td>
                    <td>'. $name .'</td>
                    <td>'. $price .'</td>
                    <td>'.$date.'</td>
                   
                  </tr>';
                  $i++;

                }
              }
                else{
                  $msg[]= "no data found";
                }
            ?>
          </tbody>
        </table>
      </div>

     

      

  </main>

 </div>
  


</body>
</html>