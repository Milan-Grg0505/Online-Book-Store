<?php

include 'config.php';


if(isset($_POST['delete_message'])){
  $delete_id = $_POST['update_delete'];
 
  // unlink('uploaded_img/'.$fetch_delete_image['image']);
  $sql = mysqli_query($conn, "DELETE FROM `message` WHERE id = '$delete_id'") or die('query failed');
  // header('location:admin_viewMessage.php');
    if($sql){
    $message[] = "message deleted";
    }else{
      $message[] = "message deletion failed";

    }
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
        <p>Message List</p>
          <table cellspacing = "0" class="list-table">
            <thead>
              <tr>
                <th>S.No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Number</th>
                <th>Message</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              <?php
                
                include 'config.php';
                $sql = "SELECT * FROM message";
                $result = mysqli_query($conn,$sql);

                $i = 1;

                if(mysqli_num_rows($result) > 0){
                  while($row=mysqli_fetch_assoc($result)){
                    $id = $row['id'];
                    $name=$row['name'];
                    $email = $row['email'];
                    $number = $row['number'];
                    $message = $row['message'];
                    echo 
                    ' <tr>
                      <td>'. $i.'</td>
                      <td>'. $name .'</td>
                      <td>'. $email .'</td>
                      <td>'. $number .'</td>
                      <td>'. $message .'</td>
                   
                      <td> 
                    
                        <form action="" method="post">
                        <input type="hidden" value="'.$id.'" name ="update_delete">
                          <button class="table-btn delete-btn" name="delete_message">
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
                    echo "no data found";
                  }
              ?>
          </tbody>
        </table>
      </div>
    </main>
    

  
</body>
</html>