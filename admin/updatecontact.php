<?php

require_once 'connect.php';
$id = $_GET['adminid']; 
$stmt2 = $DB_con->prepare("SELECT * from contact WHERE id=$id");
                                $stmt2->execute();
                                $userRow2=$stmt2->fetch(PDO::FETCH_ASSOC);
								$name=$userRow2['name'];
								$email=$userRow2['email'];
                                $subject=$userRow2['subject'];
                                $message=$userRow2['message'];
               

?>


<?php include('includes/header.php'); ?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>
                    Edit User
                    <a href="andrew.php" class="btn btn-danger float-end">Back</a>
                </h4>
            </div>
            <div class="card-body">
            <div class="col-lg-6 col-md-6 col-xs-12"> 
<div class="contact-form section-bg" style="background-image: url(assets/images/contact-1-720x480.jpg)">
<form method="post" action="updatecontactaction.php" enctype= "multipart/form-data">
    <div class="form-group">
      <label for="fullName">Full Name:</label>
      <input type="text" name="name" value="<?php echo $name; ?>" class="form-control"  placeholder="Enter your full name" required>
      <input type="hidden" name="id" value="<?php echo $id; ?>" class="form-control">
    </div>
    <div class="form-group">
      <label for="email">Email:</label>
      <input type="email" name="email" value="<?php echo $email; ?>" class="form-control"  placeholder="Enter your email address" required>
    </div>
    <div class="form-group">
      <label for="phoneNumber">subject:</label>
      <input type="text" name="subject" value="<?php echo $subject; ?>" class="form-control"  placeholder="Enter your Subject" required>
    </div>
   
    <div class="form-group">
      <label for="additionalInfo">message:</label>
      <textarea class="form-control" id="additionalInfo" rows="3" name="message" value="<?php echo $message; ?>" placeholder="Enter any additional message"></textarea>
    </div>
    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
  </form>
</div>

</div>
            </div>
        </div>
    </div>
</div>


<?php include('includes/footer.php'); ?>



