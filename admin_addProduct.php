<?php

include 'config.php';



// $admin_id = $_SESSION['admin_id'];

// if(!isset($_SESSION['admin_id'])){
//    header('location:login.php');
// };

if(isset($_POST['add_product'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $price = $_POST['price'];
   $image = $_FILES['image']['name'];
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;
   $description = mysqli_real_escape_string($conn,$_POST['description']);

   if(empty($name)){
      $message[] = "Name is required";
    }
    elseif(empty($price)){
      $message[] = "price is required";
    }elseif ($price < 0) {
      $message[] = "price should be greater than 0";
    }
    elseif(empty($image)){
      $message[] = "image is required";
    }
    elseif(empty($_POST['description'])){
      $message[]="description is required";
    }else{

 
   
   $select_product_name = mysqli_query($conn, "SELECT name FROM `products` WHERE name = '$name'") or die('query failed');

   if(mysqli_num_rows($select_product_name) > 0){
      $message[] = 'product name already added';
   }else{
      $add_product_query = mysqli_query($conn, "INSERT INTO `products`(name, price, image, description) VALUES('$name', '$price', '$image','$description')") or die('query failed');

      if($add_product_query){
         if($image_size > 2000000){
            $message[] = 'image size is too large';
         }else{
            move_uploaded_file($image_tmp_name, $image_folder);
            $message[] = 'product added successfully!';
         }
      }else{
         $message[] = 'product could not be added!';
         }
      }
   }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="dashboard-container">
  <?php include 'admin_sidebar.php'; ?>
  <main>
    <?php include 'admin_navbar.php'; ?>
    
    <section class="add-products">

   

   <form action="" method="post" enctype="multipart/form-data">
      <h3>Add Product</h3>
      <div class="form-control">
         <label for="name">Product Name:</label>
         <input type="text" name="name" class="box" placeholder="Enter Product Name">
      </div>
      <div class="form-control">
         <label for="price">Product Price:</label>
         <input type="number" name="price" class="box" placeholder="Enter Product Price">
      </div>
      <div class="form-control">
         <label for="file">Choose File:</label>
         <input type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="box">
      </div>
      <div class="form-control">
      <label for="description">Description:</label>
      <textarea name="description" id="" class="box"></textarea>
      </div>
      <input type="submit" value="add product" name="add_product" class="btn">
   </form>


</section>
  </main>