<?php

include 'config.php';


$id = $_GET['id'];
$name=$email=$role="";

$old_data = mysqli_query($conn,"Select * from users where id = '$id'") or die("query failed");


if(mysqli_num_rows($old_data)){
   $fetch_old_data=mysqli_fetch_assoc($old_data);
    $name = $fetch_old_data['name'];
    $email = $fetch_old_data['email'];

    $role= $fetch_old_data['user_type'];
 
}

if(isset($_POST['update_product'])){


  $update_name = $_POST['name'];
  $update_email = $_POST['email'];

  $update_role = $_POST['role'];
  if(empty($name)){
    $message[] = "Name is required";
  }
  elseif(empty($email)){
    $message[] = "Email is required";
  }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $message[] = "Invalid email format";
  }else{


  $sql = mysqli_query($conn, "UPDATE `users` SET name = '$update_name', email = '$update_email',  user_type ='$update_role' WHERE id = '$id'") or die('query failed');

  if($sql){
  $message[] = "updated successfully";
  }else{
    $message[] = "update failed";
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

   

    <form action="" method="post">
    <h3>Edit Users</h3>
    <label for="username">Username:</label>
    <input type="text" name="name" placeholder="enter your name" class="box" value="<?php echo $name; ?>">
    <label for="username">Email:</label>
    <input type="email" name="email" placeholder="enter your email" class="box" value="<?php echo $email; ?>">

    <label for="role" class="role">Role:</label>
    <select name="role" class="select">
      <option value="admin" <?php echo $role == 'admin' ? "selected": ""; ?>>Admin</option>
      <option value="user" <?php echo $role == 'user' ? "selected": ""; ?>>User</option>
    </select>
    <br>

    <input type="submit" name="submit" value="Edit Users" class="btn">
 
  </form>
</section>
  </main>

</body>
</html>