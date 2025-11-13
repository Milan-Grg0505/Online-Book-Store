<?php

include 'config.php';



if(isset($_POST['delete_product'])){
  $delete_id = $_POST['update_delete'];
  $delete_image_query = mysqli_query($conn, "SELECT image FROM `products` WHERE id = '$delete_id'") or die('query failed');
  $fetch_delete_image = mysqli_fetch_assoc($delete_image_query);
  // unlink('uploaded_img/'.$fetch_delete_image['image']);
 $update_item= mysqli_query($conn, "DELETE FROM `products` WHERE id = '$delete_id'") or die('query failed');
  // header('location:admin_viewProducts.php');
  if($update_item){
    $message[]="product deleted successfully";
  }else{
    $message[]="product deletion failed";
  }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin View Product</title>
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
        <p>Product List</p>
          <table cellspacing = "0" class="list-table">
            <thead>
              <tr>
                <th>S.No</th>
                <th>Name</th>
                <th>Price</th>
                <th>Date</th>
                <th>Image</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              <?php
                
                include 'config.php';
                $sql = "SELECT * FROM products";
                $result = mysqli_query($conn,$sql);

                $i = 1;

                if(mysqli_num_rows($result) > 0){
                  while($row=mysqli_fetch_assoc($result)){
                    $id = $row['id'];
                    $name=$row['name'];
                    $price = $row['price'];
                    $date = $row['date'];
                    $image = $row['image'];
                    
                    echo 
                    ' <tr>
                      <td>'. $i.'</td>
                      <td>'. $name .'</td>
                      <td>'. $price .'</td>
                      <td>'. $date .'</td>

                      <td><img src ="images/'. $image.'" class= "table-img-fit"></td>

                      <td> 
                      <div class="flex">
                      <a href="admin_editProduct.php?id='.$id.'" class="table-btn edit-btn">Edit</a>
                        <form action="" method="post">
                         <input type="hidden" value="'.$id.'" name ="update_delete">
                          <button class="table-btn delete-btn" name="delete_product">
                            Delete
                          </button>
                        </form>
                      </div>
                      </td>

                     
                    </tr> 
                    
                    ';
                    $i++;
                    

                  }
                }
                  else{
                    echo'<tr>
                    <td colspan="6">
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