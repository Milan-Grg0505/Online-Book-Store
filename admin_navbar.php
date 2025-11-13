
<?php

session_start();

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
<section class="navbar">

<ul>
  <li>
      <i class="fa-solid fa-user" id='user-btn'></i>
  </li>

  <li>
    <a href="logout.php">
      <i class="fa-solid fa-right-from-bracket"></i>
    </a>
  </li>
</ul>

<div class="account-box">
  <p>Username : <span><?php echo $_SESSION['admin_name']; ?></span></p>
  <p>Email : <span><?php echo $_SESSION['admin_email']; ?></span></p>
         
</div>

</section>

<script src="js/drop_Down.js"></script>

