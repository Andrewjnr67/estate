<?php
require_once 'connect.php';
$name = trim($_POST['name']);
//$image = trim($_POST['image']);
$price = trim($_POST['price']);
$room = trim($_POST['room']);
$sole = trim($_POST['sole']);
$title = trim($_POST['title']);
$id = trim($_POST['id']);
$description = trim($_POST['description']);
$filename = $_FILES['file']['name'];






// $uppercase = preg_match('@[A-Z]@', $pass1);
//    $lowercase = preg_match('@[a-z]@', $pass1);
//    $number    = preg_match('@[0-9]@', $pass1);
//    $specialChars = preg_match('@[^\w]@',$pass1);


// Location
$target_file = 'upload/'.$filename;
$target_file_name = 'upload/'.rand().$filename;	
    
    
   // file extension
$file_extension = pathinfo(
    $target_file, PATHINFO_EXTENSION);	
    
     $file_extension = strtolower($file_extension);
     
        // Valid image extension
$valid_extension = array("png","jpeg","jpg","pdf", "gif");    

if(!in_array($file_extension, $valid_extension)) {
?>

<script>
alert("Your uploaded passport file must be either png, jpeg or jpeg format");
history.back()</script>
<?php
exit();
}


if(move_uploaded_file(  $_FILES['file']['tmp_name'], $target_file_name)  ) {

     $image= $target_file_name;
  
}





if($name=="") {
  
    ?>
<script>
alert(" provide  name! ");
// history.back()</script>
<?php
exit();

}




else if($room=="") {

?>
<script>
alert(" provide info! ");
history.back()</script>
<?php
exit();

}

else if($price=="") {

?>
<script>
alert(" provide price! ");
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







    // $date=date('Y-m-d H:i:s');
    //             // password encryption
    //             $pass1 = password_hash($pass1, PASSWORD_DEFAULT);
    //             // password encrypt stops
        $status=1;
        $stmt = $DB_con->prepare("UPDATE building SET name=:name ,price=:price,room=:room,sole=:sole,title=:title,image=:image,description=:description WHERE id=:id");
                                                        
                


    
                
                
                
                
                
                
        
            $stmt->bindparam(":name", $name);
            
            $stmt->bindparam(":price", $price);
            $stmt->bindparam(":sole", $sole);
            $stmt->bindparam(":title", $title);
            $stmt->bindparam(":room", $room);   
            $stmt->bindparam(":image", $image); 
            $stmt->bindparam(":description", $description); 
            $stmt->bindparam(":id", $id);      
           
if ( $stmt->execute() ){
             
			
			         	 ?>
      <script>

       
	  alert(" Building updated  sucessfully ! ");
      location.replace("viewbuilding.php");
	  </script>
      <?php
			
		            
            }
    

?>