
<?php include_once 'objects/FuntionsMethod.php';  ?>
<?php $data = new DataOperation; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title  -->
    <title>Malvar Health</title>

    <!-- Favicon  -->
    <link rel="icon" href="images/logo1.png">

    <!-- Core Style CSS -->
    <link rel="stylesheet" href="css/core-style.css">
    <link rel="stylesheet" href="style.css">




 <!-- animate.css-->  
    <link href="assets/vendor/animate.css-master/animate.min.css" rel="stylesheet">
    <!-- Load Screen -->
    <link href="assets/vendor/loadscreen/css/spinkit.css" rel="stylesheet">
    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i" rel="stylesheet">
    <!-- Font Awesome 5 -->
    <!-- <link href="assets/vendor/fontawesome/css/fontawesome-all.min.css" rel="stylesheet"> -->
    <!-- Fables Icons -->
    <link href="assets/custom/css/fables-icons.css" rel="stylesheet"> 
    <!-- Bootstrap CSS --> 
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap-4-navbar.css" rel="stylesheet">
    <!-- portfolio filter gallery -->
    <link href="assets/vendor/portfolio-filter-gallery/portfolio-filter-gallery.css" rel="stylesheet">
    <!-- FANCY BOX -->
    <link href="assets/vendor/fancybox-master/jquery.fancybox.min.css" rel="stylesheet"> 
    <!-- RANGE SLIDER -->
    <link href="assets/vendor/range-slider/range-slider.css" rel="stylesheet">
    <!-- OWL CAROUSEL  --> 
    <link href="assets/vendor/owlcarousel/owl.carousel.min.css" rel="stylesheet">
    <link href="assets/vendor/owlcarousel/owl.theme.default.min.css" rel="stylesheet">
    <!-- FABLES CUSTOM CSS FILE -->
    <link href="assets/custom/css/custom.css" rel="stylesheet">
    <!-- FABLES CUSTOM CSS RESPONSIVE FILE -->
    <link href="assets/custom/css/custom-responsive.css" rel="stylesheet">
</head>

<body>
    <!-- ##### Header Area Start ##### -->
    <header class="header_area" id="top">
        <div class="classy-nav-container breakpoint-off d-flex align-items-center justify-content-between">
            <!-- Classy Menu -->
            <nav class="classy-navbar" id="essenceNav">
                <!-- Logo -->
                <a class="nav-brand" href="index.html"><img class="img" src="images/logo1.png" alt="" style="width:100px; height: 85px; ">Malvar Health</a>
                <!-- Navbar Toggler -->
                <div class="classy-navbar-toggler">
                    <span class="navbarToggler"><span></span><span></span><span></span></span>
                </div>
                <!-- Menu -->
                <div class="classy-menu">
                    <!-- close btn -->
                    <div class="classycloseIcon">
                        <div class="cross-wrap"><span class="top"></span><span class="bottom"></span></div>
                    </div>
                    <!-- Nav Start -->
                    <div class="classynav">
                        <ul>
                            <li><a href="#" style="color:#f23249;">Menu</a>
                                <div class="megamenu">
                                    <ul class="single-mega cn-col-4">
                                        <li class="title">Announcements</li>
                                        <li><a href="">Barangay</a></li>
                                        <li><a href="">Municipality</a></li>
                                    </ul>
                                    <ul class="single-mega cn-col-4">
                                        <li class="title">News</li>
                                        <li><a href="">Barangay</a></li>
                                        <li><a href="">Municipality</a></li>
                                    </ul>
                                    <div class="single-mega cn-col-4">
                                        <img src="images/3.jpg" alt="">
                                    </div>
                                </div>
                            </li>
                            <li><a href="#" style="color:#f23249;">Barangays</a>
                                <ul class="dropdown">
                                    <li><a href="index.html">Bilucao</a></li>
                                    <li><a href="index.html">Bulihan</a></li>
                                    <li><a href="index.html">San Isidro</a></li>
                                    <li><a href="">Santiago</a></li>
                                    <li><a href="">San Fernando</a></li>
                                    <li><a href="">Poblacion</a></li>
                                </ul>
                            </li>
                            <!-- <li><a href="blog.html" style="color:#f23249;">Blog</a></li> -->
                            <li><a href="contact.html" style="color:#f23249;">Contact</a></li>
                        </ul>
                    </div>
                    <!-- Nav End -->
                </div>
            </nav>

            <!-- Header Meta Data -->
            <div class="header-meta d-flex clearfix justify-content-end">
                <!-- Search Area -->
                <div class="search-area">
                    <form action="#" method="post">
                        <input type="search" name="search" id="headerSearch" placeholder="Type for search">
                        <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
                    </form>
                </div>
                <?php if (!isset($_SESSION['uid'])) { ?>

                <!-- User Login Info -->
                <div class="user-login-info">
                    <a href="admin/admin_index.html" id="btniconuser" data-toggle="modal" data-target="#modalLogin"><!-- <img src="img/core-img/user.svg" alt=""> --> <i class="fa fa-user-o fa-lg"></i> </a>
                </div>

                <?php }elseif (isset($_SESSION['uid'])) { ?>

                 <div class="classynav">
                        <ul>
                            <li><a href="#" style="color:#1A0C0C;"> <?php echo $data->getUser($_SESSION['uid']); ?> </a>
                                <ul class="dropdown">
                                    <li><a href="objects/logout.php">LogOut</a></li>
                                </ul>
                            </li>
                        </ul>&nbsp
                    </div>
                    <!-- Favourite Area -->
                    <div class="favourite-area">
                        <a href="#" id="btniconotif"><!-- <img src="img/core-img/heart.svg" alt=""> --> <i class="fa fa-globe fa-lg"></i> <span>3</span></a>
                    </div>
                    <!-- Cart Area -->
                    <div class="cart-area">
                        <a href="#" id="essenceCartBtn"><!-- <img src="img/core-img/bag.svg" alt=""> --> <i class="fa fa-envelope-o fa-lg"></i> <span>3</span></a>
                    </div>
                <?php } ?>
            </div>

        </div>
    </header>
    <!-- ##### Header Area End ##### -->

    <!-- ##### Right Side Cart Area ##### -->
    <div class="cart-bg-overlay"></div>

    <div class="right-side-cart-area">

        <!-- Cart Button -->
        <div class="cart-button">
            <a href="#" id="rightSideCart"><!-- <img src="img/core-img/bag.svg" alt=""> --><i class="fa fa-envelope"></i> <span>3</span></a>
        </div>

        <div class="cart-content d-flex">

            <!-- Cart List Area -->
            <div class="cart-list">
                <!-- Single Cart Item -->
                <div class="single-cart-item">
                    <a href="#" class="product-image">
                        <img src="img/product-img/product-1.jpg" class="cart-thumb" alt="">
                        <!-- Cart Item Desc -->
                        <div class="cart-item-desc">
                          <!-- <span class="product-remove"><i class="fa fa-close" aria-hidden="true"></i></span> -->
                            <span class="badge">User Destination</span>
                            <h6>User Fullname</h6>
                            <p class="size">Address</p>
                            <p class="color">Other Description</p>
                            <!-- <p class="price">$45.00</p> -->
                        </div>
                    </a>
                </div>

            </div>

            <!-- Cart Summary -->
            <div class="cart-amount-summary">

                <h2 class="text-center">Chat</h2>
                <ul class="summary-table">
                    <li><span>Chat</span> <span>Content</span></li>
                    <!-- <li><span>delivery:</span> <span>Free</span></li>
                    <li><span>discount:</span> <span>-15%</span></li>
                    <li><span>total:</span> <span>$232.00</span></li> -->
                </ul>
               <!--  <div class="checkout-btn mt-100">
                    <a href="checkout.html" class="btn essence-btn">check out</a>
                </div> -->
            </div>
        </div>
    </div>
    
    <!-- ##### Right Side Cart End ##### -->

    <!-- ##### Welcome Area Start ##### -->
    <!-- <section class="welcome_area bg-img background-overlay" style="background-image: url(img/bg-img/bg-1.jpg);">
        <div class="container h-100">
            <div class="row h-100 align-items-center">
                <div class="col-12">
                    <div class="hero-content">
                        <h6>asoss</h6>
                        <h2>New Collection</h2>
                        <a href="#" class="btn essence-btn">view collection</a>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <!-- <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
      <ol class="carousel-indicators">
        <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
        <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
        <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
      </ol>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img class="d-block w-100" src="images/bg1.jpg" alt="First slide" style="height: 580px;">
           <div class="carousel-caption d-none d-md-block">
            <h1>Text here!!</h1>
            <p>Simple text paragraph</p>
          </div>
        </div>
        <div class="carousel-item">
          <img class="d-block w-100" src="images/bg2.jpg" alt="Second slide" style="height: 580px;">
        </div>
        <div class="carousel-item">
          <img class="d-block w-100" src="images/bg3.jpg" alt="Third slide" style="height: 580px;">
        </div>
      </div>
      <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
      </a>
    </div> -->




    <!-- start -->
<!-- Start Header -->
<div class="fables-header fables-after-overlay overlay-lighter index-traingle bg-rules" style="background-image: url(images/5.jpg);">
    <div class="container">  
        <div class="row">
            <div class="col-md-10 col-lg-7 mr-auto index-carousel">
                  <div class="owl-carousel owl-theme default-carousel nav-0 z-index mt-md-4 mt-xl-5 pt-md-4 pt-xl-5 dots-0 pb-md-5">
                      <div class="pt-0 mt-0 pt-xl-5 mt-xl-5 wow slideInUp" data-wow-duration="2s" data-wow-delay=".4s">
                          <h1 class="fables-main-text-color font-weight-bold mb-1">MUNICIPALITY OF MALVAR 
                             <span class="fables-second-text-color">HEALTH RECORD</span>
                          </h1>  
                          <p class="fables-forth-text-colo mb-3 light-font fables-header-slider-details">
                              Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, 
                          </p>
                          <a href="#" class="btn fables-second-background-color fables-second-border-color white-color rounded-0 mr-4 px-3 px-md-4 py-2 bg-hover-transparent fables-second-hover-color">Our Services</a>
                          <a href="#" class="btn fables-second-border-color fables-second-text-color rounded-0 px-3 px-md-4 py-2 fables-second-hover-background-color">Learn More</a>  
                      </div> 
                      <div class="pt-0 mt-0 pt-xl-5 mt-xl-5 wow slideInUp" data-wow-duration="2s" data-wow-delay=".8s">
                           <h1 class="fables-main-text-color font-weight-bold mb-1">PLANNING 
                             <span class="fables-second-text-color">FOR YOUR HEALTH</span>
                          </h1>   
                          <p class="fables-forth-text-colo mb-3 light-font fables-header-slider-details">
                              Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, 
                          </p>
                          <a href="#" class="btn fables-second-background-color fables-second-border-color white-color rounded-0 mr-4 px-3 px-md-4 py-2 bg-hover-transparent fables-second-hover-color">Our Services</a>
                          <a href="#" class="btn fables-second-border-color fables-second-text-color rounded-0 px-3 px-md-4 py-2 fables-second-hover-background-color">Learn More</a>  
                      </div>
                </div>
            </div>
        </div>
    </div>
</div>  
<!-- /End Header -->

    <!-- end -->


<!-- MODAL LOGIN -->
<div class="modal fade" role="dialog" tabindex="-1" id="modalLogin">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: seagreen;">
                <h4 class="modal-title text-white"><i class="fa fa-user-o"></i> Login </h4></div>
                <br>
                <center><button class="btn btn-secondary" id="btnModalRegister" style="width: 140px;"><i>Register here!</i></button></center> 
            <div class="modal-body">
                <p id="login_status"></p>
            	Username <input type="text" id="log_username" class="form-control">
            	Password <input type="password" id="log_password"  class="form-control">
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" type="button" data-dismiss="modal">Close</button>
                <button class="btn btn-primary" type="button" onclick="login()">Login</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL LOGIN -->
<!-- MODAL REGISTER -->

<div class="modal fade" role="dialog" tabindex="-1" id="modalRegister">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color: seagreen;">
                <h4 class="modal-title text-white"><i class="fa fa-user-o"></i> Register </h4></div>
                <br>
                <center><button class="btn btn-secondary" id="btnModalLogin" style="width: 140px;"><i>Login here!</i></button></center>
            <div class="modal-body">
                

                Username <input type="text" id='uname' class="form-control">
                Password <input type="password" id='pword' class="form-control">
                Fullname <input type="text" id='full_name' class="form-control">
                Address <input type="text" id='address' class="form-control">
                Contact Number <input type="text" id='contact' class="form-control">
                Gender <select class="form-control" id='gender'>
                            <option>Male</option>
                            <option>Female</option>
                        </select>

               
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" type="button" id="btnCloseModal">Close</button>
                <!-- <input type="submit" name='submit' class='btn btn-info' value='Save'> -->
                <button class='btn btn-info' id='register'>Save</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL REGISTER -->

    <!-- ##### Welcome Area End ##### -->

    <!-- ##### Top Catagory Area Start ##### -->
    <div class="top_catagory_area section-padding-80 clearfix">
        <div class="container">
            <div class="row justify-content-center">
                <!-- Single Catagory -->
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="single_catagory_area d-flex align-items-center justify-content-center bg-img" style="background-image: url(images/1.jpg);">
                        <div class="catagory-content">
                            <a href="#">News</a>
                            <p>News Details</p>
                        </div>
                    </div>
                </div>
                <!-- Single Catagory -->
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="single_catagory_area d-flex align-items-center justify-content-center bg-img" style="background-image: url(images/2.jpg);">
                        <div class="catagory-content">
                            <a href="#">Announcement</a>
                            <p>Announcement Details</p>
                        </div>
                    </div>
                </div>
                <!-- Single Catagory -->
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="single_catagory_area d-flex align-items-center justify-content-center bg-img" style="background-image: url(images/3.jpg);">
                        <div class="catagory-content">
                            <a href="#">News</a>
                            <p>News Details</p> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ##### Top Catagory Area End ##### -->

    <!-- ##### CTA Area Start ##### -->
    <div class="cta-area">
        <div class="container">
            <div class="row">
                <div class="col-6">
                   
                        <img src="images/6.jpg">
                   
                </div>
                <div class="col-6">
                     <h4>Information Texts</h4>
                    <p class="m-top-40 sm-m-top-10">Duis autem vel eum iriure dolor in hendrerit in vulputate velit molestie consequat Duis autem vel eum iriure dolor in hendrerit in vulputate velit molestie consequat Duis autem vel eum iriure dolor in hendrerit in vulputate velit molestie consequat Duis autem vel eum iriure dolor in hendrerit in vulputate velit molestie consequat Duis autem vel eum iriure dolor in hendrerit in vulputate velit molestie consequat Duis autem vel eum iriure dolor in hendrerit in vulputate velit molestie consequat Duis autem vel eum iriure dolor in hendrerit in vulputate velit molestie consequat Duis autem vel eum iriure dolor in hendrerit in vulputate velit molestie consequat Duis autem vel eum iriure dolor in hendrerit in vulputate velit molestie consequat</p>
                </div>
            </div>
        </div>
     </div>
    <!-- ##### CTA Area End ##### -->
<br><br><br>
<hr>
  
    <!-- image gallery -->
    <div class="container mb-4 mb-md-5"> 
            <div class="row">
               <div class="col-12 col-md-10 offset-md-1 col-lg-8 offset-lg-2">
                   <div class="text-center">
                       <h2 class="fables-main-text-color font-35 font-weight-bold mb-4">Latest Works</h2>
                       <p class="fables-forth-text-color">
                           Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quos reiciendis cum aliquid quam, consequatur. quisquam consectetur culpa commodi maxime in harum sunt nam.

                       </p>
                   </div>
               </div>
           </div> 
                 
               <div class="gallery-filter">
                    <div class="portfolioFilter my-3 clearfix">
                      <a href="#" data-filter="*" class="current">ALL</a>
                      <a href="#" data-filter=".webDesign" class="fables-forth-text-color">Web design</a>
                      <a href="#" data-filter=".appDesign" class="fables-forth-text-color">App design</a>
                      <a href="#" data-filter=".brand" class="fables-forth-text-color">Brand</a>
                      <a href="#" data-filter=".development" class="fables-forth-text-color">Development</a>
                    </div> 
                    <div class="portfolioContainer row filter-masonry"> 
                          <div class="drawings places col-sm-6 col-md-3 mb-2">
                            <div class="filter-img-block position-relative image-container translate-effect-right">
                                 <img src="images/1.jpg" alt="image" class="w-100">
                                 <div class="img-filter-overlay fables-main-color-transparent row m-0">
                                     <a href="#" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconlink"></span></a>
                                     <a data-fancybox="gallery" href="images/1.jpg" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconsearch-icon"></span></a>
                                 </div>
                             </div>
                          </div>

                          <div class="webDesign food col-sm-6 col-md-3 mb-2">
                            <div class="filter-img-block position-relative image-container translate-effect-right">
                                 <img src="images/2.jpg" alt="image" class="w-100">
                                 <div class="img-filter-overlay fables-main-color-transparent row m-0">
                                     <a href="#" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconlink"></span></a>
                                     <a data-fancybox="gallery" href="images/2.jpg" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconsearch-icon"></span></a>
                                 </div>
                             </div>
                          </div>
                         <div class="webDesign objects col-sm-6 col-md-3 mb-2">
                             <div class="filter-img-block position-relative image-container translate-effect-right"> 
                                 <img src="images/3.jpg" alt="image" class="w-100"> 
                                 <div class="img-filter-overlay fables-main-color-transparent row m-0">
                                     <a href="#" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconlink"></span></a>
                                     <a  data-fancybox="gallery" href="images/3.jpg" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconsearch-icon"></span></a>
                                 </div>
                             </div>

                          </div>    
                          <div class="appDesign brand col-sm-6 col-md-3 mb-2">
                            <div class="filter-img-block position-relative image-container translate-effect-right">
                                 <img src="images/4.jpg" alt="image" class="w-100">
                                 <div class="img-filter-overlay fables-main-color-transparent row m-0">
                                     <a href="#" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconlink"></span></a>
                                     <a data-fancybox="gallery" href="images/4.jpg" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconsearch-icon"></span></a>
                                 </div>
                             </div>
                          </div>

                          <div class="webDesign col-sm-6 col-md-3 mb-2">
                            <div class="filter-img-block position-relative image-container translate-effect-right">
                                 <img src="images/5.jpg" alt="image" class="w-100">
                                 <div class="img-filter-overlay fables-main-color-transparent row m-0">
                                     <a href="#" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconlink"></span></a>
                                     <a data-fancybox="gallery" href="images/5.jpg" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconsearch-icon"></span></a>
                                 </div>
                             </div>
                          </div> 
                          <div class="webDesign col-sm-6 col-md-3 mb-2">
                            <div class="filter-img-block position-relative image-container translate-effect-right">
                                 <img src="images/6.jpg" alt="image" class="w-100">
                                 <div class="img-filter-overlay fables-main-color-transparent row m-0">
                                     <a href="#" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconlink"></span></a>
                                     <a data-fancybox="gallery" href="images/6.jpg" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconsearch-icon"></span></a>
                                 </div>
                             </div>
                          </div> 
                          
                       
                    </div> 
                    <div class="text-center">
                        <a href="#" class="btn fables-main-border-color fables-main-text-color mt-md-4 px-5 py-2 fables-btn-rounded fables-main-hover-background-color white-color-hover">Show All Projects</a>
                    </div>
               </div> 
       </div>






       <!-- latest news -->
       <div class="container">
           <div class="row overflow-hidden">
              <div class="col-12">
                  <h2 class="font-35 font-weight-bold text-center fables-main-text-color my-4 my-lg-5">Latest News</h2>
              </div>
               <div class="col-12 col-md-4 mb-4 mb-lg-5 wow bounceInLeft" data-wow-delay=".4s" data-wow-duration="1.5s"> 
                      <div class="image-container translate-effect-right">
                          <a href="#"><img src="images/7.jpg" alt=""></a>  
                      </div>
                      <h2 class="font-18 semi-font font-18  mt-3"><a href="#" class="fables-main-text-color fables-second-hover-color">Getting to Another Level of Design</a></h2>
                      <p class="fables-fifth-text-color font-13 my-1">09 November, 2018</p>
                      <p class="fables-forth-text-color font-14">
                          When you need your company to have a new  website or if you venture on updating your old webpage with a new look and functionality. the choices are versatile Assuming that you will goWhen you need your company to have a new  website or if you venture on updating your old webpage with a new look and functionality.
                      </p>
                      <a href="" class="btn fables-main-text-color fables-second-hover-color p-0 underline mt-2">Read More</a> 
                  
              </div>
              <div class="col-12 col-md-4 mb-4 mb-lg-5 wow bounceInLeft" data-wow-delay=".8s" data-wow-duration="1.5s">  
                      <div class="image-container translate-effect-right">
                          <a href="#"><img src="images/4.jpg" alt=""></a>  
                      </div>  
                      <h2 class="font-18 semi-font font-18  mt-3"><a href="#" class="fables-main-text-color fables-second-hover-color">Getting to Another Level of Design</a></h2>
                      <p class="fables-fifth-text-color font-13 my-1">09 November, 2018</p>
                      <p class="fables-forth-text-color font-14">
                          When you need your company to have a new  website or if you venture on updating your old webpage with a new look and functionality. the choices are versatile Assuming that you will goWhen you need your company to have a new  website or if you venture on updating your old webpage with a new look and functionality.
                      </p>
                      <a href="" class="btn fables-main-text-color fables-second-hover-color p-0 underline mt-2">Read More</a> 
                  
              </div>
              <div class="col-12 col-md-4 mb-4 mb-lg-5 wow bounceInLeft" data-wow-delay="1.2s" data-wow-duration="1.5s"> 
                      <div class="image-container translate-effect-right">
                          <a href="#"><img src="images/2.jpg" alt=""></a>  
                      </div>
                      <h2 class="font-18 semi-font font-18  mt-3"><a href="#" class="fables-main-text-color fables-second-hover-color">Getting to Another Level of Design</a></h2>
                      <p class="fables-fifth-text-color font-13 my-1">09 November, 2018</p> 
                      <p class="fables-forth-text-color font-14">
                          When you need your company to have a new  website or if you venture on updating your old webpage with a new look and functionality. the choices are versatile Assuming that you will goWhen you need your company to have a new  website or if you venture on updating your old webpage with a new look and functionality.
                      </p>
                      <a href="" class="btn fables-main-text-color fables-second-hover-color p-0 underline mt-2">Read More</a> 
                  
              </div>
           </div>
     </div>



    <!-- ##### Brands Area Start ##### -->
    <div class="brands-area d-flex align-items-center justify-content-between">
        <!-- Brand Logo -->
        <!-- <div class="single-brands-logo">
            <img src="img/core-img/brand1.png" alt="">
        </div> -->
    </div>
    <!-- ##### Brands Area End ##### -->

    <!-- ##### Footer Area Start ##### -->
    <footer class="footer_area clearfix">
        <div class="container">
            <div class="row">
                <!-- Single Widget Area -->
                <div class="col-12 col-md-6">
                    <div class="single_widget_area d-flex mb-30">
                        <!-- Logo -->
                        <!-- Footer Menu -->
                        <div class="footer_menu">
                            <ul>
                                <li><a href="">Home</a></li>
                                <li><a href="">Announcements</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Single Widget Area -->
                <div class="col-12 col-md-6">
                    <div class="single_widget_area mb-30">
                        <ul class="footer_widget_menu">
                            <li><a href="#">News</a></li>
                            <li><a href="#">Barangays</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms of Use</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row align-items-end">
                <!-- Single Widget Area -->
                <div class="col-12 col-md-6">
                    <div class="single_widget_area">
                        <div class="footer_heading mb-30">
                            <h6>Subscribe</h6>
                        </div>
                        <div class="subscribtion_form">
                            <form action="#" method="post">
                                <input type="email" name="mail" class="mail" placeholder="Your email here">
                                <button type="submit" class="submit"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Single Widget Area -->
                <div class="col-12 col-md-6">
                    <div class="single_widget_area">
                        <div class="footer_social_area">
                            <a href="#" data-toggle="tooltip" data-placement="top" title="Facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                            <a href="#" data-toggle="tooltip" data-placement="top" title="Instagram"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                            <a href="#" data-toggle="tooltip" data-placement="top" title="Twitter"><i class="fa fa-twitter" aria-hidden="true"></i></a>
                            <a href="#" data-toggle="tooltip" data-placement="top" title="Pinterest"><i class="fa fa-pinterest" aria-hidden="true"></i></a>
                            <a href="#" data-toggle="tooltip" data-placement="top" title="Youtube"><i class="fa fa-youtube-play" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>
            </div>

		<div class="row mt-5">
                <div class="col-md-12 text-center">
                    <p>
                        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
    Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved
    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    </p>
                </div>
            </div>

        </div>
    </footer>
    <!-- ##### Footer Area End ##### -->

    <!-- jQuery (Necessary for All JavaScript Plugins) -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <!-- Popper js -->
    <script src="js/popper.min.js"></script>
    <!-- Bootstrap js -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Plugins js -->
    <script src="js/plugins.js"></script>
    <!-- Classy Nav js -->
    <script src="js/classy-nav.min.js"></script>
    <!-- Active js -->
    <script src="js/active.js"></script>

    <script src="objects/fetchajax.js"></script>



    <script type="text/javascript"> 

    $(document).ready(function() {
        $(document).on('click', "#btniconuser", function(){
       // swal("Success","Student Registration","success");
       // $('#register_stud').modal('hide');
       // alert("user view");
        });

        $(document).on('click', "#btniconotif", function(){
       // swal("Success","Student Registration","success");
       // $('#register_stud').modal('hide');
       // alert("notif view");
        });

        $(document).on('click', "#essenceCartBtn", function(){
       // swal("Success","Student Registration","success");
       // $('#register_stud').modal('hide');
       // alert("message view");
        });

        $(document).on('click', "#btnModalLoginSave", function(){
        swal("Success","Student Registration","success");
       // $('#register_stud').modal('hide');
       // alert("message view");
        });

        $(document).on('click', "#btnModalRegister", function(){
        $('#modalRegister').modal('show');
        $('#modalLogin').modal('hide');
       // alert("message view");
        });

        $(document).on('click', "#btnModalLogin", function(){
        $('#modalRegister').modal('hide');
        $('#modalLogin').modal('show');
       // alert("message view");
        });

        $(document).on('click', "#btnCloseModal", function(){
        location.reload();
        });
 












    });
    </script>



<script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
<script src="assets/vendor/loadscreen/js/ju-loading-screen.js"></script>
<script src="assets/vendor/jquery-circle-progress/circle-progress.min.js"></script>
<script src="assets/vendor/popper/popper.min.js"></script>
<script src="assets/vendor/jQuery.countdown-master/jquery.countdown.min.js"></script>
<script src="assets/vendor/timeline/jquery.timelify.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap-4-navbar.js"></script>
<script src="assets/vendor/WOW-master/dist/wow.min.js"></script>
<script src="assets/vendor/owlcarousel/owl.carousel.min.js"></script> 
<script src="assets/custom/js/jquery-data-to.js"></script>   
<script src="assets/vendor/jquery-circle-progress/circle.js"></script>
<script src="assets/vendor/portfolio-filter-gallery/jquery.isotope.min.js"></script>
<script src="assets/vendor/portfolio-filter-gallery/portfolio-filter-gallery.js"></script>
<script src="assets/vendor/fancybox-master/jquery.fancybox.min.js"></script>
<script src="assets/custom/js/custom.js"></script>
</body>


</html>
    