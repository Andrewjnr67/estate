<?php
// session_start();
//$id=$_SESSION['user_session'];
require_once 'connect.php';
$name = trim($_POST['name']);
$subject = trim($_POST['subject']);
$message = trim($_POST['message']);
$id = trim($_POST['id']);
$email = trim($_POST['email']);


if($name=="") {
  
    ?>
<script>
alert(" provide first name! ");
history.back()</script>
<?php
exit();

}

else if($subject=="") {

?>
<script>
alert(" provide last name! ");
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



else if($email=="") {

?>
<script>
alert(" provide email! ");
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


function getAll($tableName)
{
    global $conn;

    $table = validate($tableName);

    $query = "SELECT * FROM $table";
    $result = mysqli_query($conn, $query);
    return $result;

}





$stmt = $DB_con->prepare("UPDATE contact SET name=:name,subject=:subject,message=:message,email=:email WHERE id=:id");


$stmt->bindparam(":name", $name);
$stmt->bindparam(":subject", $subject);
$stmt->bindparam(":message", $message);
$stmt->bindparam(":email", $email);
$stmt->bindparam(":id", $id);

if ( $stmt->execute() ){


            ?>
<script>
alert(" Profile has been sucessfully been changed ");
location.replace("viewcontact.php");
</script>
<?php

  
}


?>
