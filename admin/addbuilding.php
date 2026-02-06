<?php include('includes/header.php'); ?>

<?php 
require_once 'connect.php';
?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>
                    Add Building
                    <a href="andrew.php" class="btn btn-danger float-end">Back</a>
                </h4>
            </div>
            <div class="card-body">
                <form method="post" action="buildingaction.php" enctype= "multipart/form-data">
                    <div class="row">
                        <div class="col-md-12">
                        <div class="mb-3">
                            <label for="">Name</label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        </div>

                        <div class="col-md-12">
                        <div class="mb-3">
                        <label for="">price</label>
                        <input type="text" name="price" class="form-control">
                    </div>
                        </div>

                        <div class="col-md-12">
                        <div class="mb-3">
                        <label for="">Bedroom</label>
                        <input type="number" name="bedroom" class="form-control">
                    </div>
                        </div>

                        <div class="col-md-12">
                        <div class="mb-3">
                        <label for="">Bathroom</label>
                        <input type="number" name="bathroom" class="form-control">
                    </div>
                        </div>

                        <div class="col-md-12">
                        <div class="mb-3">
                        <label for="">floor</label>
                        <input type="text" name="floor" class="form-control">
                    </div>
                        </div>

                        <div class="col-md-12">
                        <div class="mb-3">
                        <label for="">Zip</label>
                        <input type="number" name="zip" class="form-control">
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
                        <input type="file" name="file" class="form-control" /> 
                    </div> 
                        </div>

                        <div class="col-md-6">
                        <div class="mb-3">
                        <label for="">image1</label>
                        <input type="file" name="image1" class="form-control" /> 
                    </div> 
                        </div>

                        <div class="col-md-6">
                        <div class="mb-3">
                        <label for="">image2</label>
                        <input type="file" name="image2" class="form-control" /> 
                    </div> 
                        </div>

                        <div class="col-md-6">
                        <div class="mb-3">
                        <label for="">image3</label>
                        <input type="file" name="image3" class="form-control" /> 
                    </div> 
                        </div>

                        <div class="col-md-6">
                        <div class="mb-3">
                        <label for="">image4</label>
                        <input type="file" name="image4" class="form-control" /> 
                    </div> 
                        </div>
                        <div class="col-md-6">
                        <div class="mb-3">
                        <label for="">city</label>
                        <input type="text" name="city" class="form-control" /> 
                    </div> 
                        </div>


                        <div class="col-md-12">
                        <div class="mb-3">
                        <label for="">room</label>
                        <input type="text" name="room" class="form-control">



                        <div class="col-md-12">
                        <div class="mb-3">
                        <label for="">title</label>
                        <input type="text" name="title" class="form-control">



                        <div class="col-md-6">
                        <div class="mb-3">
                        <label for="">Description:</label>
                        <textarea name="description" class="form-control" required></textarea>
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


