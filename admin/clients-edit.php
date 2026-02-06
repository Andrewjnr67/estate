<?php
// session_start();
//$id=$_SESSION['user_session'];
require_once 'connect.php';
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$pnum = trim($_POST['pnum']);
$id = trim($_POST['id']);
$address = trim($_POST['address']);
$occupation = trim($_POST['occupation']);
$income = trim($_POST['income']);
$information = trim($_POST['information']);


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




$status=1;
$stmt = $DB_con->prepare("UPDATE tenants SET name=:name,email=:email,pnum=:pnum,address=:address,occupation=:occupation,income=:income,information=:information WHERE id=:id");


$stmt->bindparam(":name", $name);

$stmt->bindparam(":email", $email);
$stmt->bindparam(":pnum", $pnum);
$stmt->bindparam(":address", $address);
$stmt->bindparam(":occupation", $occupation);
$stmt->bindparam(":income", $income);
$stmt->bindparam(":information", $information);
$stmt->bindparam(":id", $id);

if ( $stmt->execute() ){


            ?>
<script>
alert(" Profile has been sucessfully updated ");
location.replace("viewclients.php");
</script>
<?php

  
}


?>
