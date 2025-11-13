<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($_SESSION['user_id'])){
   header('location:login.php');
}


if(isset($_POST['send'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $number = $_POST['number'];
   $msg = mysqli_real_escape_string($conn, $_POST['message']);

   $select_message = mysqli_query($conn, "select * from `message` where name
   = '$name' and email = '$email' and number = '$number' and message 
   = '$msg'") or die('query failed');

   if(mysqli_num_rows($select_message) > 0){

       $message[] = 'message sent already!';
   }else{
       mysqli_query($conn, "insert into `message`(user_id, name, email,
       number, message) values('$user_id', '$name', '$email', '$number', '$msg')") or die('query failed');

       $message[] = 'message sent successfully!';
      }
  
  }
  


?>

<!----- include the html header -->
<?php include 'include_HTMLheader.php'; ?>

<!---- include the site header -->
<?php include 'header.php'; ?>

<div class="heading">
   <p> <a href="home.php">Home</a> / Contact </p>
</div>


<div class="contact-container">

   <div class="contact-description">
      <h2>Contact Us</h2>

      <div class="contact-info">
         <i class="fa-solid fa-location-dot"></i>
         <p>Address goes here, street, Crossroad 123.</p>
      </div>
      <div class="contact-info">
         <i class="fa-regular fa-envelope"></i>
         <p>info@example.com / info@example.com</p>
      </div>
      <div class="contact-info">
         <i class="fa-solid fa-mobile"></i>
         <p>+9779841238890 / +9779861345678</p>
      </div>
   </div>


   <div class="contact">

      <form action="" method="post">
         
         <input type="text" name="name" required placeholder="Name" class="box">
       
         <input type="email" name="email" required placeholder="Email" class="box">
         
         <input type="number" name="number" required placeholder="Number" class="box">
         <textarea name="message" class="box" placeholder="Message" id="" cols="30" rows="10"></textarea>
         <input type="submit" value="send message" name="send" class="btn">
      </form>

   </div>
</div>









<?php include 'footer.php'; ?>

<!-- custom js file link 
<script src="js/script.js"></script>

</body>
</html> -->