<?php

include 'config.php';


if(isset($_POST['delete_user'])){
  $delete_id = $_POST['update_user'];
 
  // unlink('uploaded_img/'.$fetch_delete_image['image']);
 $result =  mysqli_query($conn, "DELETE FROM `users` WHERE id = '$delete_id'") or die('query failed');
  if($result){
    $message[]="user deleted succesfully";
  }else{
    $message[]="user deletion failed";
  }
    // header('location:admin_viewUsers.php');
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
        <p>User List</p>
          <table cellspacing = "0" class="list-table">
            <thead>
              <tr>
                <th>S.No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              <?php
                
                include 'config.php';
                $sql = "SELECT * FROM users";
                $result = mysqli_query($conn,$sql);

                $i = 1;

                if(mysqli_num_rows($result) > 0){
                  while($row=mysqli_fetch_assoc($result)){
                    $id = $row['id'];
                    $name=$row['name'];
                    $email = $row['email'];
                    echo 
                    ' <tr>
                      <td>'. $i.'</td>
                      <td>'. $name .'</td>
                      <td>'. $email .'</td>
                   
                      <td> 
                      <div class="flex">
                        <a href="admin_editUsers.php?id='.$id.'" class="table-btn edit-btn">Edit</a>
                        <form action="" method="post">
                        <input type="hidden" value="'.$id.'" name ="update_user">
                          <button class="table-btn delete-btn" name="delete_user">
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
                    <td colspan="4">
                      no data found
                    </td>
                  </tr>';
                  }
              ?>
          </tbody>
        </table>
      </div>
    </main>

    
  
</body>
</html>