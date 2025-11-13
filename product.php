<?php
  include "config.php";

  session_start();

$user_id = $_SESSION['user_id'];

if(!isset($_SESSION['user_id'])){
   header('location:login.php');
}

$id = $_GET['id'];

$fetch_products = mysqli_query($conn,"SELECT * FROM products where id = '$id'");
if(mysqli_num_rows($fetch_products) > 0){
  while($row = mysqli_fetch_assoc($fetch_products)){
    $name = $row['name'];
    $price= $row['price'];
    $image= $row['image'];
    $description= $row['description'];
  }
}

// Handle the "add to cart" form submission
if(isset($_POST['add_to_cart'])){

   // Get product details from the form submission
   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = $_POST['product_quantity'];

   // Check if the product is already in the user's cart
   $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

   // If the product is already in the cart, show a message
   if(mysqli_num_rows($check_cart_numbers) > 0){
      $message[] = 'already added to cart!';
   } else {
      // Otherwise, add the product to the cart
      mysqli_query($conn, "INSERT INTO `cart`(user_id, name, price, quantity, image) VALUES('$user_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
      $message[] = 'product added to cart!';
   }
}

?>



<!-- Include the HTML header -->
<?php include 'include_HTMLheader.php'; ?>
   
<!-- Include the site header -->
<?php include 'header.php'; ?>

<div class="heading">
   
   <p> <a href="home.php">Home</a> / Products </p>
</div>

      


<div class="product-description-container">

  <div class="product-description-left">
      <div class="product-description-left-image">
       <img class="image" src="uploaded_img/<?php echo $image; ?>" alt="">
      </div>
  </div>

  <div class="product-description-right">
    <div class="name"><?php echo $name; ?></div>
    <div class="price">Rs.<?php echo $price; ?>/-</div>
    <div class="description"><?php echo $description; ?></div>

  <form action="" method="post">
    <div class="plus-minus-box">
      <div class="quantity-box">
        <input type="button" class="decrement" value='-'>
        <input type="number" value="1" min="1" name="product_quantity" class="display_quantity">
        <input type="button" class="increment" value='+'>
      </div>

      <div class="cart-btn">
        <input type="hidden" name="product_name" value="<?php echo $name; ?>">
        <input type="hidden" name="product_price" value="<?php echo $price; ?>">
        <input type="hidden" name="product_image" value="<?php echo $image; ?>">
        <button class="add-to-cart" type="submit" name="add_to_cart">ADD TO CART</button>
      </div>
    </div>
  </form>
    
  </div>

 
</div>

<?php include 'footer.php'; ?>

<script src="js/quantity.js"></script>