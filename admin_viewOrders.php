<?php
include 'config.php';

  if(isset($_POST['submit'])){
    $update_id = $_POST['id'];
    $update_status = $_POST['status'];

    $update_query=mysqli_query($conn, "UPDATE orders SET payment_status = '$update_status' WHERE id ='$update_id'");
    $message[] ="status changed";
    
  }

  if(isset($_POST['delete_orders'])){
    $delete_id = $_POST['update_delete'];
   
    // unlink('uploaded_img/'.$fetch_delete_image['image']);
    $result = mysqli_query($conn, "DELETE FROM `orders` WHERE id = '$delete_id'") or die('query failed');
    if($result){
      $message[] = "Order deleted successfully";
    }else{
      $message[]="order deletion failed";
    }
    // header('location:admin_viewOrders.php');
  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin View User</title>
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard-container">
  <?php include 'admin_sidebar.php'; ?>
  <main>
    <?php include 'admin_navbar.php'; ?>
      <div class="dashboard-product-table">
        <p>Order List</p>
          <table cellspacing = "0" class="list-table">
            <thead>
              <tr>
                <th>S.No</th>
                <th>Name</th>
                <th>Number</th>
                <th>Email</th>
                <th>Method</th>
                <th>Address</th>
                <th>Total_products</th>
                <th>Total_price</th>
                <th>Placed_on</th>
                <th>Status</th>
                <th>Action</th>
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
                    $address = $row['address'];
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
                      <td>'. $address .'</td>
                      <td>'. $total_products .'</td>
                      <td>'. $total_price .'</td>
                      <td>'. $placed_on .'</td>

                      <td> <form action="" method="post">
                      <select name="status">
                        <option value="pending"';
                         echo $status == 'pending' ?  "selected": "";
                         
                        echo '>pending</option><option value="completed"';

                        echo $status == 'completed' ?  "selected": "";  
                        echo '>completed</option></select>

                          <input type="hidden" name="id" value="'.$id.'">
                           <input type ="submit" class="table-btn edit-btn" name="submit" value="Update">  

                          </form>
                        </td>

                      
                   
                      <td> 
                     
                         <form action="" method="post">
                        <input type="hidden" value="'.$id.'" name ="update_delete">
                          <button class="table-btn delete-btn" name="delete_orders">
                            Delete
                          </button>
                        </form>
                     
                      </td>

                     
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
    </main>
</div>
</body>
</html>