<?php

include 'config.php';
session_start();


if(isset($_POST['submit'])){

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));


   if(empty($email)){
      $message[] = "Email is Required";
   }

   elseif (empty($_POST['password'])){
      $message[] = "password is required";
    } else{
      
   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');
    


   if(mysqli_num_rows($select_users) > 0){

      $row = mysqli_fetch_assoc($select_users);

      if($row['user_type'] == 'admin'){

         // $_SESSION['isAdmin']= true;
         $_SESSION['admin_name'] = $row['name'];
         $_SESSION['admin_email'] = $row['email'];
         $_SESSION['admin_id'] = $row['id'];
         header('location:admin_dashboard.php');

      }elseif($row['user_type'] == 'user'){

         $_SESSION['user_name'] = $row['name'];
         $_SESSION['user_email'] = $row['email'];
         $_SESSION['user_id'] = $row['id'];
         header('location:home.php');

      }

   }else{
      $message[] = 'incorrect email or password!';

      }
   }
}


?>

<?php include 'include_HTMLheader.php'; ?>

<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>
   
<div class="form-container">

   <form action="" method="post">
      <h3>Sign In</h3>
      <div class="form-label">
      <label for="Email">Email:</label>
      <input type="email" name="email" placeholder="Enter Your Email" class="box">
      </div>
      <label for="Password">Password:</label>
      <input type="password" name="password" placeholder="Enter Your Password" class="box">
      <input type="submit" name="submit" value="Login" class="btn">
      <p>don't have an account? <a href="register.php">Sign Up</a></p>
   </form>

</div>

