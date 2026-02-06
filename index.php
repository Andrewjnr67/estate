<?php 
require_once 'connect.php';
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
    <title>M.A.C</title>

    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">

    <link rel="stylesheet" href="assets/css/style.css">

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
    </div>  -->
    <!-- ***** Preloader End ***** -->
    
    
    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="index.php" class="logo">M .<em>A</em>. C</a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li><a href="index.php" class="active">Home</a></li>
                            <li><a href="properties.php">Properties</a></li>
                            <li><a href="about.php">About Us</a></li>
                            <li><a href="team.php">Team</a></li>
                            <li><a href="testimonials.php">Testimonials</a></li>

                           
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

    <!-- ***** Main Banner Area Start ***** -->
    <div class="main-banner" id="top">
        <video autoplay muted loop id="bg-video">
            <source src="assets/images/video.mp4" type="video/mp4" />
        </video>

        <div class="video-overlay header-text">
            <div class="caption">
        <p style="color: #fd7e14;font-size: 24px;">Welcome to Mark and Co Estate</p>
                <h2>Find the perfect <em>Real Estate</em></h2>
                <div class="main-button">
                    <a href="contact.php">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
    <!-- ***** Main Banner Area End ***** -->

   <!-- ***** Cars Starts ***** -->
    <section class="section" id="trainers">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading">
                        <h2>Featured <em>Properties</em></h2>
                        <img src="assets/images/line-dec.png" alt="">
                        
                    </div>
                </div>
            </div>
            <div class="row">
<?php
// Query to fetch users ordered by date
$query = "SELECT * FROM building ORDER BY date DESC LIMIT 0,3;";

// Fetch all users for the current page
$users = $DB_con->query($query)->fetchAll();
$sn=1;

foreach ($users as $key => $user):
    $adminid = $user['id'];
    $status = $user['status'];
    // Truncate the description
    $truncated_description = substr(strip_tags($user['description']), 0, 50); // Truncate to 50 characters

?>
<div class="col-lg-4">
    <div class="trainer-item">
        <a href="singleblog.php?adminid=<?php echo $adminid; ?>">
            <div class="">
                <img src=" admin/<?php echo $user['image'];?>"  height="200px" width="100px" alt="">
            </div>
            <div class="down-content">
                <span>
                    <del><sup>N</sup><?php echo $user['sole'];?> </del>  <sup>N</sup><?php echo $user['price'];?>
                </span>
                <h4><?php echo $user['name'];?></h4>  
                <p><?php echo $truncated_description;?> &nbsp;/&nbsp; For Sale &nbsp;/&nbsp; 100 sq m &nbsp;/&nbsp; 2010</p>
                <ul class="social-icons">
                    <li><a href="singleblog.php?adminid=<?php echo $adminid; ?>">+ View More</a></li>
                </ul>
            </div>
        </a>
    </div>
</div>
<?php 
$sn++;
endforeach;
?>
</div>

                <!-- <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/images/product-2-720x480.jpg" alt="">
                        </div>
                        <div class="down-content">
                            <span>
                                <del><sup>$</sup>80 000</del>  <sup>$</sup>70 000
                            </span>

                            <h4>Lorem ipsum dolor sit amet, consectetur</h4>

                            <p>House &nbsp;/&nbsp; For Sale &nbsp;/&nbsp; 100 sq m &nbsp;/&nbsp; 2010</p>

                            <ul class="social-icons">
                                <li><a href="property-details.html">+ View More</a></li>
                            </ul>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/images/product-3-720x480.jpg" alt="">
                        </div>
                        <div class="down-content">
                            <span>
                                <del><sup>$</sup>80 000</del>  <sup>$</sup>70 000
                            </span>

                            <h4>Lorem ipsum dolor sit amet, consectetur</h4>

                            <p>House &nbsp;/&nbsp; For Sale &nbsp;/&nbsp; 100 sq m &nbsp;/&nbsp; 2010</p>

                            <ul class="social-icons">
                                <li><a href="property-details.html">+ View More</a></li>
                            </ul>
                        </div>
                    </div>
                </div> -->
            </div>

            <br>

            
        </div>
       

        <div class="col text-center">
        
        <a href="properties.php" class="btn btn-info" role="button">View Properties</a>
</div>
            
    </section>
    <!-- ***** Cars Ends ***** -->

    <section class="section section-bg" id="schedule" style="background-image: url(assets/images/about-fullscreen-1-1920x700.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading dark-bg">
                        <h2>Read <em>About Us</em></h2>
                        <img src="assets/images/line-dec.png" alt="">
                        <p>Welcome to Mark $ Co, where excellence meets innovation in the realm of real estate. With a rich legacy spanning over number years, we have established ourselves as pioneers in the industry, redefining the standards of quality, integrity, and client satisfaction.</p> 
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="cta-content text-center">
                        <p>Driven by a passion for excellence, we combine decades of experience with cutting-edge technology and unparalleled market insights. Whether you're searching for your dream home, looking to invest, or seeking expert property management services, we are here to guide you every step of the way.</p>

                        <p>Our team of seasoned professionals comprises industry experts, architects, designers, and market analysts who work tirelessly to deliver tailor-made solutions that exceed expectations. We understand that each client is unique, and thus, we personalize our services to match your distinct needs and aspirations.

</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ***** Blog Start ***** -->
    <section class="section" id="our-classes">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading">
                        <h2>Registration <em>Form</em></h2>
                        <img src="assets/images/line-dec.png" alt="">
                        
                    </div>
                </div>
            </div>
            <div class="row" id="tabs">
          
              <div class="col-lg-12">
                <section class='tabs-content'>
                  <article id='tabs-1'>
                    <img src="assets/images/blog-image-1-940x460.jpg" alt="">
                    <p>fill in the form below to get started </p>
                    


                    <div class="col text-center">
        
        <a href="tenantform.php" class="btn btn-info btn-lg btn-block" role="button">Sign up</a>
</div>
                  </article>
               
                </section>
              </div>
            </div>
        </div>
    </section>
    <!-- ***** Blog End ***** -->

    <!-- ***** Call to Action Start ***** -->
    <section class="section section-bg" id="call-to-action" style="background-image: url(assets/images/banner-image-1-1920x500.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                        <h2>Send us a <em>message</em></h2>
                        
                        <div class="main-button">
                            <a href="contact.php">Contact us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Call to Action End ***** -->

    <!-- ***** Testimonials Item Start ***** -->
    <section class="section" id="features">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading">
                        <h2>Read our <em>Testimonials</em></h2>
                        <img src="assets/images/line-dec.png" alt="waves">
                        
                    </div>
                </div>
                <div class="col-lg-6">
                    <ul class="features-items">
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/pic1.jpg" height="102px" width="102px" alt="First One">
                            </div>
                            <div class="right-content">
                                <h4>A. Ngozi Katherine</h4>
                                <p><em>"I can't express how delighted I am with my housing experience on this website! The variety of products is exceptional, and the quality is outstanding. The customer service team was incredibly helpful, and my order arrived right on time. I'll definitely be coming back for more. Highly recommended!"</em></p>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/pic2.jpg" height="102px" width="102px" alt="second one">
                            </div>
                            <div class="right-content">
                                <h4>Akande E. Richeal</h4>
                                <p><em>
"Living in the estate has been an absolute joy, thanks to the welcoming community and the wonderful amenities it offers. From the meticulously landscaped gardens to the state-of-the-art fitness center, every aspect of life here is designed for comfort and convenience. The management team is attentive and responsive, ensuring that any concerns are addressed promptly. I couldn't imagine a better place to call home."</em></p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <ul class="features-items">
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/pic3.jpg" height="102px" width="102px" alt="fourth muscle">
                            </div>
                            <div class="right-content">
                                <h4>Mark O. Anukwu</h4>
                                <p><em>"Moving to this estate has been one of the best decisions I've ever made. The sense of security and tranquility it provides is unmatched. Whether I'm enjoying a peaceful evening on my balcony or socializing with neighbors at one of the community events, there's always something to appreciate. The location is fantastic, with easy access to shops, restaurants, and parks. I'm truly grateful to be a part of this thriving community."</em></p>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="training fifth">
                            </div>
                            <div class="right-content">
                                <h4>David John</h4>
                                <p><em>"I've lived in many places throughout my life, but none have compared to the sense of belonging I've found in this estate. From the moment I moved in, I felt welcomed by both the staff and my fellow residents. The attention to detail in every aspect of the estate, from the architecture to the landscaping, is truly impressive. Whether I'm taking a leisurely stroll through the grounds or unwinding in the spa, I always feel a sense of serenity and contentment. I can't imagine living anywhere else."</em></p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <br>

            <!-- <div class="main-button text-center">
                <a href="testimonials.html">Read More</a>
            </div> -->
        </div>
    </section>
    <!-- ***** Testimonials Item End ***** -->
    
    <!-- ***** Footer Start ***** -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>
                        Copyright © 2020 Mark $ Co.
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