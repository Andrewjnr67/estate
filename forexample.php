<?php
require_once 'connect.php';
$name = trim($_POST['name']);
$lname = trim($_POST['lname']);

$email = trim($_POST['email']);
$pnum = trim($_POST['pnum']);
$address = trim($_POST['address']);
$occupation = trim($_POST['occupation']);
$income = trim($_POST['income']);
$information = trim($_POST['information']);

// $uppercase = preg_match('@[A-Z]@', $pass1);
//    $lowercase = preg_match('@[a-z]@', $pass1);
//    $number    = preg_match('@[0-9]@', $pass1);
//    $specialChars = preg_match('@[^\w]@',$pass1);



if($name=="") {
  
    ?>
<script>
alert(" provide  name! ");
history.back()</script>
<?php
exit();

}

if($lname=="") {
  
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



else if($pnum=="") {

?>
<script>
alert(" provide phone number! ");
history.back()</script>
<?php
exit();

}

else if($occupation=="") {

?>
<script>
alert(" provide occupation! ");
history.back()</script>
<?php
exit();

}

else if($income=="") {

?>
<script>
alert(" provide income! ");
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
           $stmt = $DB_con->prepare("INSERT INTO tenants( name, lastname, email,pnum,address,occupation,income,information,date) 
                                                       VALUES( :name, :lastname, :email,:pnum,:address,:occupation,:income,:information,:date)");
              

		   $stmt->bindparam(":name", $name);
           $stmt->bindparam(":lastname", $lname);
           $stmt->bindparam(":email", $email);
           $stmt->bindparam(":pnum", $pnum);
           $stmt->bindparam(":address", $address); 
           $stmt->bindparam(":occupation", $occupation); 
           $stmt->bindparam(":income", $income); 
           $stmt->bindparam(":information", $information); 
           $stmt->bindparam(":date", $date);      
           
           if ( $stmt->execute() ){
            $output='<!DOCTYPE html>
            <html>
            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <title></title>
            </head>
                <body style="color: #000; font-size: 16px; text-decoration: none; font-family: Helvetica Neue, Helvetica, Arial, sans-serif; background-color: #efefef;">        
                    <div id="wrapper" style="max-width: 800px; margin: auto auto; padding: 20px;">            
                        <div id="logo" style="">
                            <center><h1 style="margin: 0px;"><a href="{SITE_ADDR}" target="_blank"><img style="max-height: 75px;" src="https://mac321.com"></a></h1></center>
                        </div>
                            
                        <div id="content" style="font-size: 16px; padding: 25px; background-color: #0D4F8B;
                            moz-border-radius: 10px; -webkit-border-radius: 10px; border-radius: 10px; -khtml-border-radius: 10px;
                            border-color: #ca9939; border-width: 4px 1px; border-style: solid;">
            
                            <h1 style="font-size: 22px; color:#fff"><center>New Admin Account registration on Abseeds courses admin System</center></h1>              
                            <p style="color:#fff">Hello '.$fname." ".$lname.'</p> 
                            <p style="color:#fff">You have been added as an admin on the Abseeds courses admin System.   </p>
                         
                             <p style="color:#fff"> Email address: '. $email.'<br></p>
                             <p style="color:#fff"> Password: '.$password2.'<br></p>
                             <br><br>
              
                 
                             <p style="color:#fff"> Sincerely,<br>
                              The Abseeds courses Team</p>                             
                          </div>
                      </div>
                  </body>
              </html>';
               
              $body = $output; 
              $subject = "Admin Account Creation - mac321.com";
                    $email_to = $email;
              $fromserver = "noreply@mac321.com"; 
              require("PHPMailer/PHPMailerAutoload.php");
              $mail = new PHPMailer();
              //$mail->IsSMTP();
              $mail->Host = "mail.mac321.com"; // Enter your host here
              $mail->SMTPAuth = true;
              $mail->Username = "ihesieneandrew3@gmail.com "; // Enter your email here
              $mail->Password = "Saintgee69$"; //Enter your password here
              $mail->Port = 25;
              $mail->IsHTML(true);
              $mail->From = "noreply@mac321.com";
              $mail->FromName = "M.A.C";
              $mail->Sender = $fromserver; // indicates ReturnPath header
              $mail->Subject = $subject;
              $mail->Body = $body;
              $mail->AddAddress($email_to);
              $mail->Send();           
			
			         		 ?>
      <script>
	  alert(" Profile has been sucessfully created ");
    location.replace("login.php"); </script>
	  
      <?php
			
		            
            }
    

?>