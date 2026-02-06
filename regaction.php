<?php
require_once 'connect.php';
$fname = trim($_POST['fname']);
$lname = trim($_POST['lname']);
// $pnum = trim($_POST['pnum']);
$email = trim($_POST['email']);
$pass1 = trim($_POST['pass1']);
$pass2 = trim($_POST['pass2']);

$uppercase = preg_match('@[A-Z]@', $pass1);
   $lowercase = preg_match('@[a-z]@', $pass1);
   $number    = preg_match('@[0-9]@', $pass1);
   $specialChars = preg_match('@[^\w]@',$pass1);


if($fname=="") {
  
                      ?>
    <script>
    alert(" provide first name! ");
    history.back()</script>
    <?php
    exit();

}

else if($lname=="") {
  
    ?>
<script>
alert(" provide last name! ");
history.back()</script>
<?php
exit();

}



else if($email=="") {
  
    ?>
<script>
alert(" provide email! ");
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

else if($pass2=="") {
  
    ?>
<script>
alert(" confirm password! ");
history.back()</script>
<?php
exit();

}

else if(strlen($pass1) < 8){
    $error[] = "Password must be atleast 8 characters"; 
                   ?>
    <script>
    alert(" Password must be atleast 8 characters! ");
    history.back()</script>
    <?php
  exit();
}

else if($pass1 != $pass2){
   
                   ?>
    <script>
    alert("Password and repeat password must be identical! ");
    history.back()</script>
    <?php
  exit();




}

else if(!$uppercase || !$lowercase || !$number || !$specialChars ) {
    $error[] = "Password should be at least 8 characters in length and should include at least one upper case letter, one number, and one special character"; 
                   ?>
    <script>

    alert(" Password should  include at least one upper case letter, one number, and one special character! ");
    history.back()</script>
    <?php
  exit();
}

else if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error[] = 'Please enter a valid email address !';
                   ?>
    <script>
    alert(" Please enter a valid email address! ");
    history.back()</script>
    <?php
  exit();
}

// TO CHECK IF MORE THAN ONE EMAIL
$stmt = $DB_con->prepare("SELECT  email FROM users WHERE email  =:email");
         $stmt->execute(array( ':email'=>$email));
         $row=$stmt->fetch(PDO::FETCH_ASSOC);
    
         if($row['email']==$email) {
            // $error[] = "sorry email already taken !";
                		 ?>
      <script>
	  alert(" sorry email already taken! ");
	  history.back()</script>
      <?php
	exit();
}

// $stmt = $DB_con->prepare("SELECT  lastname FROM users WHERE lastname  =:lastname");
//          $stmt->execute(array( ':lastname'=>$lname));
//          $row=$stmt->fetch(PDO::FETCH_ASSOC);
    
//          if($row['lastname']==$lname) {
//             // $error[] = "sorry email already taken !";
//                 		 ?>
//       <script>
// 	  alert(" sorry this lastname already taken! ");
// 	  history.back()</script>
//       <?php
// 	exit();
// }



$date=date('Y-m-d H:i:s');
            // password encryption
            $pass1 = password_hash($pass1, PASSWORD_DEFAULT);
            // password encrypt stops
		   $status=1;
           $stmt = $DB_con->prepare("INSERT INTO users( fname, lastname,email,password,date) 
                                                       VALUES( :fname, :lastname,:email,:password,:date)");
              

		   $stmt->bindparam(":fname", $fname);
           $stmt->bindparam(":lastname", $lname);
           $stmt->bindparam(":email", $email);
           $stmt->bindparam(":password", $pass1); 
           $stmt->bindparam(":date", $date);       
           
           if ( $stmt->execute() ){
             
			
			         		 ?>
      <script>
	  alert(" Profile has been sucessfully created ");
    location.replace("login.php"); </script>
	  
      <?php
			
		            
            }
    

?>