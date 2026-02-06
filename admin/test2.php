<?php
require_once 'connect.php';
$name = trim($_POST['name']);
//$image = trim($_POST['image']);
$price = trim($_POST['price']);
$room = trim($_POST['room']);
$sole = trim($_POST['sole']);
$title = trim($_POST['title']);
$description = trim($_POST['description']);
$filename = $_FILES['file']['name'];
$filename1 = $_FILES['file']['image1']['name'];
$filename2 = $_FILES['file']['image2']['name'];
$filename3 = $_FILES['file']['image3']['name'];










// Location
$target_file = 'upload/' . $filename;
$target_file_name = 'upload/' . rand() . $filename;
$target_file1 = 'upload/' . $filename1;
$target_file_name1 = 'upload/' . rand() . $filename1;
$target_file2 = 'upload/' . $filename2;
$target_file_name2 = 'upload/' . rand() . $filename2;
$target_file3 = 'upload/' . $filename3;
$target_file_name3 = 'upload/' . rand() . $filename3;
			
    
    
$file_extension = pathinfo($target_file, PATHINFO_EXTENSION);
$file_extension1 = pathinfo($target_file1, PATHINFO_EXTENSION);
$file_extension2 = pathinfo($target_file2, PATHINFO_EXTENSION);
$file_extension3 = pathinfo($target_file3, PATHINFO_EXTENSION);
$valid_extension = array("png", "jpeg", "jpg", "pdf", "gif");   

if(!in_array($file_extension, $valid_extension) ||
    !in_array($file_extension1, $valid_extension) ||
    !in_array($file_extension2, $valid_extension) ||
    !in_array($file_extension3, $valid_extension)) {
?>

<script>
alert("Your uploaded passport file must be either png, jpeg or jpeg format");
history.back()</script>
<?php
exit();
}


if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file_name) &&
    move_uploaded_file($_FILES['file']['image1']['tmp_name'], $target_file_name1) &&
    move_uploaded_file($_FILES['file']['image2']['tmp_name'], $target_file_name2) &&
    move_uploaded_file($_FILES['file']['image3']['tmp_name'], $target_file_name3)) 


// $uppercase = preg_match('@[A-Z]@', $pass1);
//    $lowercase = preg_match('@[a-z]@', $pass1);
//    $number    = preg_match('@[0-9]@', $pass1);
//    $specialChars = preg_match('@[^\w]@',$pass1);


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








    // $date=date('Y-m-d H:i:s');
    //             // password encryption
    //             $pass1 = password_hash($pass1, PASSWORD_DEFAULT);
    //             // password encrypt stops
        $status=1;
            $stmt = $DB_con->prepare("INSERT INTO building( name,room,image,image1,image2,image3,sole,title,price, description) 
                                                        VALUES( :name,:room,:image,:image1,:image2,:image3,:price,:sole,:title, :description)");
                


    
                
                
                
                
                
                
        
            $stmt->bindparam(":name", $name);
            $stmt->bindparam(":room", $room); 
            $stmt->bindparam(":sole", $sole); 
            $stmt->bindparam(":title", $title); 
            $stmt->bindParam(":image", $image); 
            $stmt->bindParam(":image1", $image1);
            $stmt->bindParam(":image2", $image2);
            $stmt->bindParam(":image3", $image3);
           
            
            $stmt->bindparam(":price", $price);   
            $stmt->bindparam(":description", $description);       
           
if ( $stmt->execute() ){
             
			
			         	 ?>
      <script>

       
	  alert(" Building  Added  sucessfully ! ");
      location.replace("viewbuilding.php");</script>
      <?php
			
		            
            }
    
        
?>