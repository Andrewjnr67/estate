<?php
session_start();
require_once 'connect.php';
$email = trim($_POST['email']);
$pass1 = trim($_POST['pass1']);



if($email=="") {
  
  ?>
<script>
alert(" provide email ! ");
history.back()</script>
<?php
exit();

}


else if($pass1=="") {
  
  ?>
<script>
alert(" provide password! ");
history.back()</script>
<?php
exit();

}

else
{
    $date=date('Y-m-d H:i:s');


    $stmt = $DB_con->prepare("SELECT * FROM users WHERE email=:email   LIMIT 1");
    $stmt->execute(array(':email'=>$email));
    $userRow=$stmt->fetch(PDO::FETCH_ASSOC);
    if($stmt->rowCount() > 0)
    {
        if(password_verify($pass1, $userRow['password']))
      {
          $_SESSION['user_session'] = $userRow['id'];
          $_SESSION['user_fname'] = $userRow['fname'];
        





          ?>
      
         <script>

alert(" login good ");
location.replace("admin/andrew.php"); </script>
<?php
 exit();
}

    
else{ 
  ?>
 <script>
    alert(" Wrong Password ");
   location.replace("login.php"); </script>
   <?php
}
}
}


?>



