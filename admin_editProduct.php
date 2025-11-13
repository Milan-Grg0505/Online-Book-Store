<?php

include 'config.php';


$id = $_GET['id'];
$name=$price=$image=$description="";

$old_data = mysqli_query($conn,"Select * from products where id = '$id'") or die("query failed");
if(mysqli_num_rows($old_data)){
   $fetch_old_data=mysqli_fetch_assoc($old_data);
    $name = $fetch_old_data['name'];
    $price = $fetch_old_data['price'];
    $image = $fetch_old_data['image'];
    $description= $fetch_old_data['description'];
 
}

if(isset($_POST['update_product'])){


  $update_name = $_POST['update_name'];
  $update_price = $_POST['update_price'];
  $update_description = mysqli_real_escape_string($conn,$_POST['description']);

  if(empty($update_name)){
    $message[] = "Name is required";
  }
  elseif(empty($update_price)){
    $message[] = "price is required";
  }elseif ($price < 0) {
    $message[] = "price should be greater than 0";
  }
  elseif(empty($_POST['description'])){
    $message[]="description is required";
  }else{
    $update_product= mysqli_query($conn, "UPDATE `products` SET name = '$update_name', price = '$update_price', description ='$update_description' WHERE id = '$id'") or die('query failed');

    if($update_product){
      $message[] = "product updated successfully";
    }else{
      $message[]="product updation failed";
    }

  $update_image = $_FILES['update_image']['name'];
  $update_image_tmp_name = $_FILES['update_image']['tmp_name'];
  $update_image_size = $_FILES['update_image']['size'];
  $update_folder = 'uploaded_img/'.$update_image;
  // $update_old_image = $_POST['update_old_image'];

 

    if(!empty($update_image)){
      if($update_image_size > 2000000){
          $message[] = 'image file size is too large';
      }else{
          mysqli_query($conn, "UPDATE `products` SET image = '$update_image' WHERE id = '$id'") or die('query failed');
          move_uploaded_file($update_image_tmp_name, $update_folder);
          unlink('uploaded_img/'.$image);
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
      
      <h3>Edit Product</h3>
      <input type="text" name="update_name" class="box" placeholder="Enter Product Name" value="<?php echo $name; ?>">
      <input type="number" min="0" name="update_price" class="box" placeholder="Enter Product Price" value="<?php echo $price; ?>">
      <input type="file" name="update_image" accept="image/jpg, image/jpeg, image/png" class="box">
      <textarea name="description" id="" class="box"><?php echo $description; ?></textarea>
      <input type="submit" value="Edit product" name="update_product" class="btn">
   </form>

  

</section>
  </main>
</div>
</body>
</html>