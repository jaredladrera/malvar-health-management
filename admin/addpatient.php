
<?php include '../objects/FuntionsMethod.php'; ?>
<?php if (!isset($_SESSION['uid'])) { header("location:../index.php"); } ?>


<!DOCTYPE html>
<html>
<head>
  <title></title>
  <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title  -->
    <title>Malvar Health</title>

    <!-- Favicon  -->
    <link rel="icon" href="../images/logo1.png">

    <!-- Core Style CSS -->
    <link rel="stylesheet" href="../css/core-style.css">
    <link rel="stylesheet" href="../css/style.css">


  <link rel="stylesheet" href="../css/sidebar.css">


 <!-- animate.css-->  
    <link href="../assets/vendor/animate.css-master/animate.min.css" rel="stylesheet">
    <!-- Load Screen -->
    <link href="../assets/vendor/loadscreen/css/spinkit.css" rel="stylesheet">
    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i" rel="stylesheet">
    <!-- Font Awesome 5 -->
    <!-- <link href="assets/vendor/fontawesome/css/fontawesome-all.min.css" rel="stylesheet"> -->
    <!-- Fables Icons -->
    <link href="../assets/custom/css/fables-icons.css" rel="stylesheet"> 
    <!-- Bootstrap CSS --> 
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap/css/bootstrap-4-navbar.css" rel="stylesheet">
    <!-- portfolio filter gallery -->
    <link href="../assets/vendor/portfolio-filter-gallery/portfolio-filter-gallery.css" rel="stylesheet">
    <!-- FANCY BOX -->
    <link href="../assets/vendor/fancybox-master/jquery.fancybox.min.css" rel="stylesheet"> 
    <!-- RANGE SLIDER -->
    <link href="../assets/vendor/range-slider/range-slider.css" rel="stylesheet">
    <!-- OWL CAROUSEL  --> 
    <link href="../assets/vendor/owlcarousel/owl.carousel.min.css" rel="stylesheet">
    <link href="../assets/vendor/owlcarousel/owl.theme.default.min.css" rel="stylesheet">
    <!-- FABLES CUSTOM CSS FILE -->
    <!-- <link href="../assets/custom/css/custom.css" rel="stylesheet"> -->
    <!-- FABLES CUSTOM CSS RESPONSIVE FILE -->
    <link href="../assets/custom/css/custom-responsive.css" rel="stylesheet">


<style type="text/css">
  body{
  background-color:#f7f7f7;
  }
</style>

</head>
<body>
<div class="page-wrapper chiller-theme toggled">
 <nav id="sidebar" class="sidebar-wrapper">
     <div class="sidebar-content">
       <div id="toggle-sidebar">
           <div id="show-sidebar" style="margin-top: 4px;" ><img src="../images/menu1.png"></div>
             <div style="margin-top: 12px; margin-left:200px;"><img style="width: 35px;" src="../images/menu1.png"></div>
        </div>
     
        <div class="sidebar-header">
           <div class="user-pic">
             <img  src="../images/logo1.png" style="border-radius: 50%;" >
           </div>
           <div class="user-info">
            <span class="user-name">Municipality of
             <strong>Malvar</strong>
            </span>
           </div>
         </div>

         <div class="sidebar-menu">
           <ul>
               <li class="sidebar-dropdown">
                 <a href="admin_index.php">
                    <span><img class="mx-3" src="../images/home1.png"></span>
                   <span>Dashboard</span>
                 </a>
              </li>
              
               <li class="sidebar-dropdown active">
                 <a href="patients.php">
                    <span><img class="mx-3" src="../images/patient1.png"></span>
                   <span>Patients</span>
                 </a>
              </li>
              
               <li class="sidebar-dropdown">
                 <a href="nurses.php">
                    <span><img class="mx-3" src="../images/nurse1.png"></span>
                   <span>Nurses</span>
                 </a>
              </li>
              
               <li class="sidebar-dropdown">
                 <a href="barangays.php">
                    <span><img class="mx-3" src="../images/barangay.png"></span>
                   <span>Barangays</span>
                 </a>
              </li>
              
               <li class="sidebar-dropdown">
                 <a href="news.php">
                    <span><img class="mx-3" src="../images/cog1.png"></span>
                   <span>Settings</span>
                 </a>
              </li>
              
               <li class="sidebar-dropdown">
                 <a href="../objects/logout.php">
                    <span><img class="mx-3" src="../images/logout.png"></span>
                   <span>Logout</span>
                 </a>
              </li>

           </ul>

        </div>
     </div>
 </nav>


<main class="page-content">
  <div class="container-fluid">
  	<center><h2><b>Patient Enrolment</b></h2></center><hr>
    <div class="row">
    	<div class="col-md-4">
    		Last Name (Apelyido)<input type="text" class="form-control" id="p_lname">
    	</div>
    	<div class="col-md-3">
    		First Name (Pangalan)<input type="text" class="form-control" id="p_fname">
    	</div>
    	<div class="col-md-3">
    		Middle Name (Gitna)<input type="text" class="form-control" id="p_middle">
    	</div>
    	<div class="col-md-2">
    		Suffix (<i>ex.</i> Jr. Sr.)<input type="text" class="form-control" id="p_suffix">
    	</div>
  </div><hr>
  <div class="row">
    	<div class="col-md-3">
    		Gender <select class="form-control" id="p_gender">
    			<option>Male</option>
    			<option>Female</option>
    		</select>
    	</div>
    	<div class="col-md-3">
    		Birthdate (Kapanganakan)<input type="date" class="form-control" id="p_bday">
    	</div>
    	<div class="col-md-3">
    		Birthplace<input type="text" class="form-control" id="p_birthplace">
    	</div>
    	<div class="col-md-3">
    		Contact Number<input type="number" class="form-control" id="p_contact">
    	</div>
  </div><hr>
  <div class="row">
    	<div class="col-md-3">
    		Resident Address<input type="text" class="form-control" id="p_address">
    	</div>
     	<div class="col-md-3">
    		Educational Attainment <select class="form-control" id="p_education">
    			<option>No Formal Education</option>
    			<option>High School</option>
    			<option>College</option>
    			<option>Elementary</option>
    			<option>Vocational</option>
    			<option>Post Graduate</option>
    		</select>
    	</div>
     	<div class="col-md-3">
    		Employment Status<select class="form-control" id="p_employment">
    			<option>Student</option>
    			<option>Employed</option>
    			<option>Unemployed</option>
    			<option>Unknown</option>
    			<option>Retired</option>
    		</select>
    	</div>
     	<div class="col-md-3">
    		Family Member<select class="form-control" id="p_famember">
    			<option>Father</option>
    			<option>Mother</option>
    			<option>Son</option>
    			<option>Daughter</option>
    			<option>Others</option>
    		</select>
    	</div>   	
  </div><hr>
  <div class="row">
     	<div class="col-md-3">
    		Civil Status <select class="form-control" id="p_civil">
    			<option>Single</option>
    			<option>Married</option>
    			<option>Annuled</option>
    			<option>Widow</option>
    			<option>Seperated</option>
    			<option>Co-Habitation</option>
    		</select>
    	</div>
    	<div class="col-md-5">
    		Spouse Name<input type="text" class="form-control" placeholder="Activate if married" id="p_spause">
    	</div> 
    	<div class="col-md-4">
    		Maiden Name (for married women)<input type="text" class="form-control" placeholder="Activate if married" id="p_maiden">
    	</div> 		
  </div><hr>
  <div class="row">
     	<div class="col-md-2">
    		DSWD NHTS? <select class="form-control" id="p_dswd">
    			<option>Yes</option>
    			<option>No</option>
    		</select>
    	</div>
    	<div class="col-md-4">
    		Facility Household No.<input type="text" class="form-control"  placeholder="" id="p_facility">
    	</div> 
     	<div class="col-md-2">
    		4Ps Member? <select class="form-control" id="p_member">
    			<option>Yes</option>
    			<option>No</option>
    		</select>
    	</div>
    	<div class="col-md-4">
    		Household No.<input type="text" class="form-control" placeholder="" id="p_household">
    	</div> 		
  </div><hr>
  <div class="row">
     	<div class="col-md-2">
    		PhilHealth Member<select class="form-control" id="p_philhealth_member">
    			<option>Yes</option>
    			<option>No</option>
    		</select>
    	</div>
    	<div class="col-md-2">
     		Status Type <select class="form-control" id="p_status">
    			<option>Member</option>
    			<option>Dependent</option>
    		</select>   		
    	</div> 
     	<div class="col-md-2">
  		PhilHealth No.<input type="text" class="form-control"  placeholder="" id="p_philhealth_no">
    	</div>
    	<div class="col-md-3">
     		If Member, Indicate Category <select class="form-control" id="p_category">
    			<option>FE-Private</option>
    			<option>FE-Government</option>
    			<option>IE</option>
    			<option>Others</option>
    		</select>  
    	</div>
    	<div class="col-md-3">
     		Primary Care Benefit Member? <select class="form-control" id="p_care_benefits">
    			<option>Yes</option>
    			<option>No</option>
    		</select>   		
    	</div>  		
  </div><hr>

<center><button class="btn btn-primary" id="p_save">Save <i class="fa fa-save"></i></button></center>

<br>







</div>  <!-- ------------    CONTAINER END    ------------------ -->
</main>


  













</div>


<script src="../assets/vendor/jquery/jquery-3.3.1.min.js"></script>
<script src="../assets/vendor/loadscreen/js/ju-loading-screen.js"></script>
<script src="../assets/vendor/jquery-circle-progress/circle-progress.min.js"></script>
<script src="../assets/vendor/popper/popper.min.js"></script>
<script src="../assets/vendor/jQuery.countdown-master/jquery.countdown.min.js"></script>
<script src="../assets/vendor/timeline/jquery.timelify.js"></script>
<script src="../assets/vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="../assets/vendor/bootstrap/js/bootstrap-4-navbar.js"></script>
<script src="../assets/vendor/WOW-master/dist/wow.min.js"></script>
<script src="../assets/vendor/owlcarousel/owl.carousel.min.js"></script> 
<script src="../assets/custom/js/jquery-data-to.js"></script>   
<script src="../assets/vendor/jquery-circle-progress/circle.js"></script>
<script src="../assets/vendor/portfolio-filter-gallery/jquery.isotope.min.js"></script>
<script src="../assets/vendor/portfolio-filter-gallery/portfolio-filter-gallery.js"></script>
<script src="../assets/vendor/fancybox-master/jquery.fancybox.min.js"></script>
<script src="../assets/custom/js/custom.js"></script>
<script src="../objects/fetchajax.js"></script>

<script type="text/javascript">jQuery(function ($) {

    $(".sidebar-dropdown > a").click(function () {
        $(".sidebar-submenu").slideUp(200);
        if ($(this).parent().hasClass("active")) {
            $(".sidebar-dropdown").removeClass("active");
            $(this).parent().removeClass("active");
        } else {
            $(".sidebar-dropdown").removeClass("active");
            $(this).next(".sidebar-submenu").slideDown(200);
            $(this).parent().addClass("active");
        }

    });

    $("#toggle-sidebar").click(function () {
        $(".page-wrapper").toggleClass("toggled");
    });
});



</script>

</body>
</html>