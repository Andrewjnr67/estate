<?php

require_once 'connect.php';
$id = $_GET['adminid']; 
$stmt2 = $DB_con->prepare("SELECT * from building WHERE id=$id");
                                $stmt2->execute();
                                $userRow2=$stmt2->fetch(PDO::FETCH_ASSOC);
								$name=$userRow2['name'];
								$bedroom=$userRow2['bedroom'];
                                $bathroom=$userRow2['bathroom'];
                                $floor=$userRow2['floor'];
                                $zip=$userRow2['zip'];
                                $city=$userRow2['city'];
                                $image=$userRow2['image'];
                                $image1=$userRow2['image1'];
                                $image2=$userRow2['image2'];
                                $image3=$userRow2['image3'];
                                $image4=$userRow2['image4'];
                $price=$userRow2['price'];
             

?>
<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png/jpeg" href="assets/img/OIP.jpeg">
    <title>Mark $ Co.</title>

    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
.image-container {
  display: inline-block;
  margin-right: 10px; /* Optional: Add margin between images */
}

</style>

    </head>
    
    <body>
    
    <!-- ***** Preloader Start ***** -->
    <!-- <div id="js-preloader" class="js-preloader">
      <div class="preloader-inner">
        <span class="dot"></span>
        <div class="dots">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>
    </div> -->
    <!-- ***** Preloader End ***** -->
    
    
    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="index.php" class="logo">Mark <em>$</em> Co.</a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="properties.php" class="active">Properties</a></li>
                            <li class="dropdown">
                                <a class="dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">About</a>
                              
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="about.php">About Us</a>
                                    <a class="dropdown-item" href="team.php">Team</a>
                                    
                                    <a class="dropdown-item" href="testimonials.php">Testimonials</a>
                                    <a class="dropdown-item" href="terms.php">Terms</a>
                                </div>
                            </li>
                            <li><a href="contact.php">Contact</a></li> 
                        </ul>        
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->

    <!-- ***** Call to Action Start ***** -->
    <section class="section section-bg" id="call-to-action" style="background-image: url(assets/images/banner-image-1-1920x500.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                        <br>
                        <br>
                        <h2><del><?php echo $userRow2['sole'];?></del> <em><?php echo $userRow2['price'];?></em></h2>
                        <p>House &nbsp;/&nbsp; For Sale &nbsp;/&nbsp; 100 sq m &nbsp;/&nbsp; 2010</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Call to Action End ***** -->

    <!-- ***** Fleet Starts ***** -->

       <!-- ***** Fleet Starts ***** -->
       <section class="section" id="trainers">
        <div class="container">
            <br>
            <br>

            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
              <ol class="carousel-indicators">
                <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="4"></li>
              </ol>
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <img class="d-block w-100" src="admin/<?php echo $userRow2['image'];?>" alt="First slide" height="500px" width="400px">
                </div>
                <div class="carousel-item">
                  <img class="d-block w-100" src="admin/<?php echo $userRow2['image1'];?>" alt="Second slide" height="500px" width="400px">
                </div>
                <div class="carousel-item">
                  <img class="d-block w-100" src="admin/<?php echo $userRow2['image2'];?>" alt="Third slide"  height="500px" width="400px">
                </div>

                <div class="carousel-item">
                  <img class="d-block w-100" src="admin/<?php echo $userRow2['image3'];?>" alt="fourth slide"  height="500px" width="400px">
                </div>

                <div class="carousel-item">
                  <img class="d-block w-100" src="admin/<?php echo $userRow2['image4'];?>" alt="fifth slide" height="500px" width="400px">
                </div>
              </div>
              <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev" height="500px" width="400px">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
              </a>
              <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next" height="500px" width="400px">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
              </a>
            </div>
            
            <br>
            <br>

            <div class="row" id="tabs">
              <div class="col-lg-4">
                <ul>
                  <li><a href='#tabs-1'><i class="fa fa-cog"></i> Property Specs</a></li>
                  <li><a href='#tabs-2'><i class="fa fa-info-circle"></i> Property Description</a></li>
                  <li><a href='#tabs-3'><i class="fa fa-phone"></i> Contact Details</a></li>
                </ul>
              </div>
              <div class="col-lg-8">
                <section class='tabs-content' style="width: 100%;">
                  <article id='tabs-1'>
                    <h4>Property Specs</h4>

                    <div class="row">
                      <div class="col-sm-6">
                           <label>Type</label>
                                            
                           <p>House</p>
                      </div>
                      
                      <div class="col-sm-6">
                           <label>Bedroom</label>
                                            
                           <p><?php echo $userRow2['bedroom'];?></p>
                      </div>
                      
                      <div class="col-sm-6">
                           <label>Bathroom</label>
                                            
                           <p><?php echo $userRow2['bathroom'];?></p>
                      </div>
                      
                      <div class="col-sm-6">
                           <label>Floor area</label>
                                            
                           <p><?php echo $userRow2['floor'];?> sq m</p>
                      </div>
                      
                      <div class="col-sm-6">
                           <label>Country</label>
                                            
                           <p>Nigeria</p>
                      </div>
                      
                      <div class="col-sm-6">
                           <label>State</label>
                                            
                           <p>Abuja</p>
                      </div>
                      
                      <div class="col-sm-6">
                           <label>City</label>
                                            
                           <p><?php echo $userRow2['city'];?></p>
                      </div>
                      
                      <div class="col-sm-6">
                           <label>Zip code</label>
                                            
                           <p><?php echo $userRow2['zip'];?></p>
                      </div>
                    </div>
                  </article>

                  <article id='tabs-2'>
                    <h4>Property Description</h4>
                    
                    <p><?php echo $userRow2['description'];?></p> 
                    
                    
                   </article>

                  <article id='tabs-3'>
                    <h4>Contact Details</h4>

                    <div class="row">   
                        <div class="col-sm-6">
                            <label>Name</label>

                            <p>Mark O. Anukwu</p>
                        </div>
                        <div class="col-sm-6">
                            <label>Phone</label>

                            <p>+234 818 3990 228 </p>
                        </div>
                        <div class="col-sm-6">
                            <label>Mobile phone</label>
                            <p>+234 818 3990 228 </p>
                        </div>
                        <div class="col-sm-6">
                            <label>Email</label>
                            <p><a href="#">anukwumark@gmail.com</a></p>
                        </div>
                    </div>

                    <img src="assets/images/map.jpg" class="img-fluid" alt="">
                  </article>
                </section>
              </div>
            </div>
        </div>
    </section>
    <!-- ***** Fleet Ends ***** -->

    
    <!-- ***** Footer Start ***** -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>
                        Copyright © 2020 Andrew $ Co.
                        - Template by: <a href="">Andy</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="assets/js/jquery-2.1.0.min.js"></script>

    <!-- Bootstrap -->
    <script src="assets/js/popper.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Plugins -->
    <script src="assets/js/scrollreveal.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/imgfix.min.js"></script> 
    <script src="assets/js/mixitup.js"></script> 
    <script src="assets/js/accordions.js"></script>
    
    <!-- Global Init -->
    <script src="assets/js/custom.js"></script>

  </body>
</html>