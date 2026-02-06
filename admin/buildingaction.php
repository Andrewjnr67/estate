<?php
require_once 'connect.php';
$name = trim($_POST['name']);

$price = trim($_POST['price']);
$room = trim($_POST['room']);
$sole = trim($_POST['sole']);
$bedroom = trim($_POST['bedroom']);
$bathroom = trim($_POST['bathroom']);
$floor = trim($_POST['floor']);
$zip = trim($_POST['zip']);
$city = trim($_POST['city']);
$title = trim($_POST['title']);
$description = trim($_POST['description']);
$filename = $_FILES['file']['name'];
$image1 = $_FILES['image1']['name'];
$image2 = $_FILES['image2']['name'];
$image3 = $_FILES['image3']['name'];
$image4 = $_FILES['image4']['name'];


// Location
$target_file = 'upload/'.$filename;
$target_file_name = 'upload/'.rand().$filename;	
    
$target_file1 = 'upload/'.$image1;
$target_file_name1 = 'upload/'.rand().$image1;	

$target_file2 = 'upload/'.$image2;
$target_file_name2 = 'upload/'.rand().$image2;

$target_file3 = 'upload/'.$image3;
$target_file_name3 = 'upload/'.rand().$image3;

$target_file4 = 'upload/'.$image4;
$target_file_name4 = 'upload/'.rand().$image4;
    
   // file extension
$file_extension = pathinfo(
    $target_file, PATHINFO_EXTENSION);	
    
     $file_extension = strtolower($file_extension);

     $file_extension1 = pathinfo(
        $target_file1, PATHINFO_EXTENSION);	
        
         $file_extension1 = strtolower($file_extension1);
     

         $file_extension2 = pathinfo(
            $target_file2, PATHINFO_EXTENSION);	
            
             $file_extension2 = strtolower($file_extension2);

             $file_extension3 = pathinfo(
                $target_file3, PATHINFO_EXTENSION);	
                
                 $file_extension3 = strtolower($file_extension3);

                 $file_extension4 = pathinfo(
                    $target_file4, PATHINFO_EXTENSION);	
                    
                     $file_extension4 = strtolower($file_extension4);
        // Valid image extension
$valid_extension = array("png","jpeg","jpg","pdf", "gif");    

if(!in_array($file_extension, $valid_extension)||
   !in_array($file_extension1, $valid_extension)||
   !in_array($file_extension2, $valid_extension)||
   !in_array($file_extension3, $valid_extension)||
   !in_array($file_extension4, $valid_extension)) {
?>

<script>
alert("Your uploaded passport file must be either png, jpeg or jpeg format");
history.back()</script>
<?php
exit();
}


if(move_uploaded_file(  $_FILES['file']['tmp_name'], $target_file_name)&&
move_uploaded_file(  $_FILES['image1']['tmp_name'], $target_file_name1)&&
move_uploaded_file(  $_FILES['image2']['tmp_name'], $target_file_name2)&&
move_uploaded_file(  $_FILES['image3']['tmp_name'], $target_file_name3)&&
move_uploaded_file(  $_FILES['image4']['tmp_name'], $target_file_name4)) {

     $image1= $target_file_name1;
     $image = $target_file_name;
     $image2 = $target_file_name2;
     $image3 = $target_file_name3;
     $image4 = $target_file_name4;
  
}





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








    $date=date('Y-m-d H:i:s');
    //             // password encryption
    //             $pass1 = password_hash($pass1, PASSWORD_DEFAULT);
    //             // password encrypt stops
        $status=1;
            $stmt = $DB_con->prepare("INSERT INTO building( name,room,city,image,image1,image2,image3,image4,sole,title,price,bedroom,bathroom,floor,zip,date, description) 
                                                        VALUES( :name,:room,:city,:image,:image1,:image2,:image3,:image4,:sole,:title,:price,:bedroom,:bathroom,:floor,:zip,:date, :description)");
                


    
                
                
                
                
                
                
        
            $stmt->bindparam(":name", $name);
            $stmt->bindparam(":room", $room); 
            $stmt->bindparam(":city", $city); 
            $stmt->bindparam(":sole", $sole); 
            $stmt->bindparam(":title", $title); 
            $stmt->bindparam(":bedroom", $bedroom); 
            $stmt->bindparam(":bathroom", $bathroom);
            $stmt->bindparam(":floor", $floor); 
            $stmt->bindparam(":zip", $zip);  
            $stmt->bindparam(":image",  $image); 
            $stmt->bindparam(":image2",  $image2);
            $stmt->bindparam(":image3",  $image3);  
            $stmt->bindparam(":image4",  $image4); 
            $stmt->bindparam(":price",  $price); 
            $stmt->bindparam(":date",  $date);

            $stmt->bindparam(":image1",  $image1); 
              
            $stmt->bindparam(":description", $description);       
           
if ( $stmt->execute() ){
             
			
			         	 ?>
      <script>

       
	  alert(" Building  Added  sucessfully ! ");
      location.replace("viewbuilding.php");</script>
      <?php
			
		            
            }
    

?>