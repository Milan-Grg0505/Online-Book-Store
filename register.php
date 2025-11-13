<?php

include 'config.php';

if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
   $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));

   if(empty($name)){
      $message[] = "Name is required";
    }
    elseif(empty($email)){
      $message[] = "Email is required";
    }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $message[] = "Invalid email format";
    }

    elseif(empty($_POST['password'])){
      $message[]="password is required";
    }
    elseif(strlen($_POST['password']) < 8){
      $message[]= "password must be upto 8 characters";
    }
    elseif($_POST['cpassword'] != $_POST['password']){
      $message[]="password doesnot match";
    }else{

   //$user_type = $_POST['user_type'];
      

      $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

      if(mysqli_num_rows($select_users) > 0){
         $message[] = 'user already exist!';
      }else{
            mysqli_query($conn, "INSERT INTO `users`(name, email, password, user_type) VALUES('$name', '$email', '$cpass', 'user')") or die('query failed');
            $message[] = 'registered successfully!';
            header('location:login.php');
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
      <h3>Sign Up</h3>
      <label for="username">Username:</label>
      <input type="text" name="name" placeholder="Enter Your Name" class="box">
      <label for="email">Email:</label>
      <input type="text" name="email" placeholder="Enter your Email" class="box">
      <label for="password">Password</label>
      <input type="password" name="password" placeholder="Enter Your Password" class="box">
      <label for="Cpassword">Confirm Password:</label>
      <input type="password" name="cpassword" placeholder="Confirm Your Password" class="box">

      <input type="submit" name="submit" value="register now" class="btn">
      <p>already have an account? <a href="login.php">login now</a></p>
   </form>

</div>

<!-- </body>
</html> -->