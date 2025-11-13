<?php
// Include the configuration file for database connection
include 'config.php';

// Start the session
session_start();

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// Redirect to login page if user is not logged in
if(!isset($_SESSION['user_id'])){
   header('location:login.php');
}


?>

<!-- Include the HTML header -->
<?php include 'include_HTMLheader.php'; ?>
   
<!-- Include the site header -->
<?php include 'header.php'; ?>

<section class="home">
   <div class="home-banner">
      <div class="content">
         <h3>Knowledge is <span>Strength.</span></h3>
         <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi, quod? Reiciendis ut porro iste totam.</p>
         <a href="about.php" class="white-btn">discover more</a>
      </div>
   </div>
</section>

<section class="products">
   <h1 class="title">Featured products</h1>
   <div class="box-container">

      <?php  
         // Fetch the latest products from the database
         $select_products = mysqli_query($conn, "SELECT * FROM `products` LIMIT 4") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
      <!-- Display each product in a form -->
       
     <div class="product-card">
         <div class="product-image">
           <a href="product.php?id=<?php echo $fetch_products['id']; ?>"><img class="image" src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt=""></a>
         </div>
         <div class="product-details">
            <div class="name"><?php echo $fetch_products['name']; ?></div>
            <div class="price">Rs.<?php echo $fetch_products['price']; ?>/-</div>
         </div>
      </div>
      <?php
         }
      } else {
         // If no products are found, display a message
         $message[]= '<p class="empty">no products added yet!</p>';
      }
      ?>
   </div>

   <!-- Link to load more products -->
   <!-- <div class="load-more" style="margin-top: 2rem; text-align:center">
   </div> -->
</section>

<section class="about">
   <div class="flex">
      <div class="image">
         <img src="images/about1.webp" alt="">
      </div>
      <div class="content">
         <h3>about us</h3>
         <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Impedit quos enim minima ipsa dicta officia corporis ratione saepe sed adipisci?</p>

         <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quis, tempore.</p>
         
      </div>
   </div>
</section>

<section class="home-contact">
   <div class="content">
      <h3>have any questions?</h3>
      <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Atque cumque exercitationem repellendus, amet ullam voluptatibus?</p>
      <a href="contact.php" class="white-btn">contact us</a>
   </div>
</section>

<!-- Include the footer -->
<?php include 'footer.php'; ?>

<!-- Custom JS file link -->
<!-- <script src="js/script.js"></script>

</body>
</html> -->
