<?php

require_once 'connect.php';
$id = $_GET['adminid']; 
$stmt2 = $DB_con->prepare("SELECT * from building WHERE id=$id");
                                $stmt2->execute();
                                $userRow2=$stmt2->fetch(PDO::FETCH_ASSOC);
								$name=$userRow2['name'];
								$price=$userRow2['price'];
                                $image=$userRow2['image'];
                                $room=$userRow2['room'];
                $description=$userRow2['description'];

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
            <form method="post" action="updatebuildingaction.php" enctype= "multipart/form-data">
                    <div class="row">
                        <div class="col-md-12">
                        <div class="mb-3">
                            <label for="">Name</label>
                            <input type="text" name="name" value="<?php echo $name; ?>" class="form-control">
                            <input type="hidden" name="id" value="<?php echo $id; ?>" class="form-control">
                        </div>
                        </div>

                        <div class="col-md-12">
                        <div class="mb-3">
                        <label for="">price</label>
                        <input type="text" name="price" value="<?php echo $price; ?>" class="form-control">
                    </div>
                        </div>
                        
                        <div class="col-md-12">
                        <div class="mb-3">
                        <label for="">null</label>
                        <input type="text" name="sole" class="form-control">
                    </div>
                        </div>
                        

                        <div class="col-md-6">
                        <div class="mb-3">
                        <label for="">images</label>
                        <input type="file" name="file" value="<?php echo $image; ?>" class="form-control" /> 
                    </div> 
                        </div>


                        <div class="col-md-12">
                        <div class="mb-3">
                        <label for="">room</label>
                        <input type="text" name="room" value="<?php echo $room; ?>" class="form-control">

                        <div class="col-md-12">
                        <div class="mb-3">
                        <label for="">title</label>
                        <input type="text" name="title" class="form-control">




                        <div class="col-md-6">
                        <div class="mb-3">
                        <label for="">Description:</label>
                        <textarea name="description" value="<?php echo $description; ?>" class="form-control" required></textarea>
                    </div> 
                        </div>

                           

                            
            
                   
               

                        
                        <div class="col-md-6">
                        <div class="mb-3 text-end">
                            <br>
                        <button type="submit" name="submit" class="btn btn-primary btn-lg">Save</button>
                    </div>

                        </div>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>


<?php include('includes/footer.php'); ?>