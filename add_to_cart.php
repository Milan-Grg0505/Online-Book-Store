<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($_SESSION['user_id'])){
   header('location:login.php');
}


if(isset($_POST['delete_product'])){
  $delete_id = $_POST['update_delete'];
  mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$delete_id'") or die('query failed');
  $message[]= "product deleted";
  // header('location:add_to_cart.php');
}


if(isset($_POST['update_price'])){
  $cart_id = $_POST['update_id'];
   $cart_quantity = $_POST['product_quantity'];
   mysqli_query($conn, "UPDATE `cart` SET quantity = '$cart_quantity' WHERE id = '$cart_id'") or die('query failed');
   $message[] = 'cart quantity updated!';
}


if(isset($_POST['clear_cart'])){
  mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
  $message[] = "cart is empty";
}


?>

<?php include 'include_HTMLheader.php'; ?>

<?php include 'header.php'; ?>

<div class="heading">
   <p> <a href="home.php">Home</a> / Your Cart </p>
</div>

<div class="cart-container">

  <div class="cart-table">

        <table cellspacing = "0" border="1px" class="list-table">
          <thead>
            <tr>
              <th>Image</th>
              <th>Product</th>
              <th>Price</th>
              <th>Ouantity</th>
              <th>Total</th>
              <th>Action</th>
            </tr>
          </thead>

            <tbody>
              <?php
                
                include 'config.php';
                $sql = "SELECT * FROM cart WHERE user_id = '$user_id'";
                $result = mysqli_query($conn,$sql);

                $sub_total = 0;

                if(mysqli_num_rows($result) > 0){
                  while($row=mysqli_fetch_assoc($result)){
                    $id = $row['id'];
                    $image = $row['image'];
                    $name=$row['name'];
                    $price = $row['price'];
                    $quantity = $row['quantity'];
                    $total = $price * $quantity;
                    $sub_total += $total;
                    
                    echo 
                    ' <tr>
                    <td><img src ="images/'. $image.'" class= "table-img-fit"></td>
                      <td>'. $name .'</td>
                      <td>'. $price .'</td>
                      <td>
                        <form action="" method="post">
                          <div class="quantity-box">
                            <input type="button" class="decrement" value="-">
                            <input type="number" value="'.$quantity.'" min="1" name="product_quantity" class="display_quantity">
                            <input type="button" class="increment" value="+">

                            <input type="hidden" value="'.$id.'" name="update_id">
                            <button type="submit" name="update_price" class="update_price">
                              <i class="fa-solid fa-circle-check"></i>
                      
                            </button>
                          </div>
                        </form>
                      </td>
                      <td>'. $total .'</td>


                      

                      <td> 
                      <form action="" method="post">
                        <input type="hidden" value="'.$id.'" name ="update_delete">
                          <button class="table-btn delete-btn" name="delete_product">
                            Delete
                          </button>
                        </form>
                      </td>

                     
                    </tr> 
                    
                    ';
                    

                  }
                }
                  else{
                    echo '<tr>
                      <td colspan="6">
                        no data found
                      </td>
                    </tr>';
                  }
              ?>
          </tbody>
        </table>
      </div>
  <div class="cart-btn-container">
    <div class="left-btn">
      <a href="shop.php" class="cart-red-btn">Continue Shopping
      </a>
    </div>

    <div class="right-btn">
      <form action="" method="post">
      <input type="submit" name="clear_cart" value = "clear cart">
      </form>
    </div>
  </div>

  <div class="cart-total">
  <h2>Cart Totals</h2>
  <table>
    <tr>
      <td>Subtotal</td>
      <td>Rs.<?php echo $sub_total; ?></td>
    </tr>
  </table>
  <a href="checkout.php" class="cart-red-btn">CheckOut</a>

</div>
</div>

<?php include 'footer.php' ?>

<script src="js/quantity.js"></script>
