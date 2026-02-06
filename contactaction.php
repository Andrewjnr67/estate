<?php
require_once 'connect.php';
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$subject = trim($_POST['subject']);
$message = trim($_POST['message']);




if($name=="") {
  
                      ?>
    <script>
    alert(" provide  name! ");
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



else if($subject=="") {
  
    ?>
<script>
alert(" provide subject! ");
history.back()</script>
<?php
exit();

}

else if($message=="") {
  
    ?>
<script>
alert(" provide message! ");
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
$stmt = $DB_con->prepare("SELECT  email FROM contact WHERE email  =:email");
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
           
            // password encrypt stops
		   $status=1;
           $stmt = $DB_con->prepare("INSERT INTO contact( name,email,subject,message,date) 
                                                       VALUES( :name,:email,:subject,:message,:date)");
              

		   $stmt->bindparam(":name", $name);
           $stmt->bindparam(":email", $email);
           $stmt->bindparam(":subject", $subject);
           $stmt->bindparam(":message", $message); 
           $stmt->bindparam(":date", $date);       
           
           if ( $stmt->execute() ){
             
			
			         		 ?>
      <script>
	  alert("  sucessfully created ");
      history.back()</script>
	  </script>
      <?php
			
		            
            }
    

?>