<?php

require_once 'connect.php';
$id = $_GET['adminid']; 
$stmt2 = $DB_con->prepare("SELECT * from building WHERE id=$id");
                                $stmt2->execute();
                                $userRow2=$stmt2->fetch(PDO::FETCH_ASSOC);
								$name=$userRow2['name'];
								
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
                        <h2>Our <em>Properties</em></h2>
                       
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Call to Action End ***** -->

    <!-- ***** Fleet Starts ***** -->

    <section>
        <div class="container mt-5">
        <div class="row">
    <div class="col-md-12">
        <div class="card">
        <img src="admin/<?php echo $userRow2['image'];?>" alt="">
              </div>
              
              <div class="detail-box">
                <h6>
                <h3><?php echo $userRow2['name'];?></h3>
                </h6>
                <h6><?php echo $userRow2['description'];?></h6>
                <h6><?php echo $userRow2['title'];?></h6>
                <h6>
                  Price

                  <span>
                                <del><sup>N</sup><?php echo $userRow2['sole'];?> </del>  <sup>N</sup><?php echo $userRow2['price'];?>
                            </span>


                
              </div>
              <div class="new">
                <span>
                  New
                </span>
        </div>
    </div>
    <div class="row">
  <div class="col-md-6 mt-4">
    
    <div class="image-container">
      <img src="admin/<?php echo $userRow2['image1'];?>" alt="" height="200px" width="200px">
    </div>
    
  </div>

  <div class="col-md-6">
    <div class="image-container">
      <img src="admin/<?php echo $userRow2['image2'];?>" alt="" height="200px" width="200px">
    </div>
    
  </div>

  <div class="col-md-6 mt-4">
    <div class="image-container">
      <img src="admin/<?php echo $userRow2['image3'];?>" alt="" height="200px" width="200px">
    </div>
    
  </div>

  <div class="col-md-6">
    <div class="image-container">
      <img src="admin/<?php echo $userRow2['image4'];?>" alt="" height="200px" width="200px">
    </div>
    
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