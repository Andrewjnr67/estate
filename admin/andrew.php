<?php
 session_start();

 ?>
<?php include('includes/header.php'); ?>

<h4>welcome <?php


 echo $_SESSION['user_fname'];
?></h4>






 
<?php include('includes/footer.php'); ?>