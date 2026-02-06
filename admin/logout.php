<?php
 

           session_destroy();
           unset($_SESSION['user_session']);
		   unset($_SESSION['user_fname']);
		   unset($_SESSION['email']);
		  
		   
		   
	
	?>
             <script> location.replace("login.php"); </script>
        <?php
?>