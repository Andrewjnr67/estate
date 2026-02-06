<?php

require_once 'connect.php';
$id = $_GET['adminid']; 
$stmt2 = $DB_con->prepare("SELECT * from tenants WHERE id=$id");
                                $stmt2->execute();
                                $userRow2=$stmt2->fetch(PDO::FETCH_ASSOC);
								$name=$userRow2['name'];
								$email=$userRow2['email'];
                                $pnum=$userRow2['pnum'];
                                $address=$userRow2['address'];
                                $occupation=$userRow2['occupation'];
                                $income=$userRow2['income'];
                $information=$userRow2['information'];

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
            <form method="post" action="clients-edit.php" enctype= "multipart/form-data">
    <div class="form-group">
      <label for="fullName">Full Name:</label>
      <input type="text" name="name" value="<?php echo $name; ?>" class="form-control" id="fullName" placeholder="Enter your full name" required>
      <input type="hidden" name="id" value="<?php echo $id; ?>" class="form-control">
    </div>
    <div class="form-group">
      <label for="email">Email:</label>
      <input type="email" name="email" value="<?php echo $email; ?>" class="form-control" id="email" placeholder="Enter your email address" required>
    </div>
    <div class="form-group">
      <label for="phoneNumber">Phone Number:</label>
      <input type="tel" name="pnum" value="<?php echo $pnum; ?>" class="form-control" id="phoneNumber" placeholder="Enter your phone number" required>
    </div>
    <div class="form-group">
      <label for="address">Address:</label>
      <input type="text" name="address" value="<?php echo $address; ?>" class="form-control" id="address" placeholder="Enter your address" required>
    </div>
    <div class="form-group">
      <label for="occupation">Occupation:</label>
      <input type="text" name="occupation" value="<?php echo $occupation; ?>" class="form-control" id="occupation" placeholder="Enter your occupation">
    </div>
    <div class="form-group">
      <label for="monthlyIncome">Monthly Income:</label>
      <input type="number" name="income" value="<?php echo $income; ?>" class="form-control" id="monthlyIncome" placeholder="Enter your monthly income">
    </div>
    <div class="form-group">
      <label for="additionalInfo">Additional Information:</label>
      <textarea class="form-control" id="additionalInfo" rows="3" name="information" value="<?php echo $information; ?>" placeholder="Enter any additional information"></textarea>
    </div>
    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
  </form>
            </div>
        </div>
    </div>
</div>


<?php include('includes/footer.php'); ?>