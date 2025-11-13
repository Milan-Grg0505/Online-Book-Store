<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($_SESSION['user_id'])){
   header('location:login.php');
};






?>

<?php include 'include_HTMLheader.php'; ?>
   
<?php include 'header.php'; ?>

   <div class="heading">
      
      <p> <a href="home.php">Home</a> / Search</p>
   </div>

   <section class="search-form">
      <form action="" method="post">
         <input type="text" name="search" placeholder="Search Products..." class="box">
         <input type="submit" name="submit" value="search" class="btn">
      </form>
   </section>

   <section class="products" style="padding-top: 0;">

      <div class="box-container">
      <?php
         if(isset($_POST['submit'])){
            $search_item = $_POST['search'];
            $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE name LIKE '%{$search_item}%'") or die('query failed');
            if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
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
            }else{
               echo '<p class="empty">no result found!</p>';
            }
         }else{
            echo '<p class="empty">Search Something!</p>';
         }
      ?>
      </div>
   

   </section>









<?php include 'footer.php'; ?>

<!-- custom js file link  -->
<!-- <script src="js/script.js"></script>

</body>
</html> -->