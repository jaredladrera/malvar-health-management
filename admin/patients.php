<?php include'patient_details.php'; ?>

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
    <link href="../assets/custom/css/custom.css" rel="stylesheet">
    <!-- FABLES CUSTOM CSS RESPONSIVE FILE -->
    <link href="../assets/custom/css/custom-responsive.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../datatables/datatables.min.css">

<style type="text/css">
  body{
  background-color:#f7f7f7;
  }
  .modal-full {
    min-width: 100%;
    margin: 0;
}

.modal-full .modal-content {
    min-height: 100vh;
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
    <div class="row">
    <div class="col-md-12">
      <center><h2>Patients</h2></center>
      <a class="btn btn-primary float-right" href="addpatient.php">Add Patient <i class="fa fa-plus"></i></a><br><br>


      <table class="table  table-hover table-bordered table-striped" id="p_table">
        <thead>
          <th>Name</th>
          <th>Address</th>
          <th>Gender</th>
          <th style="width:10%;"><center>Action</center></th>
        </thead>
        <tbody id="tbl_patient">
<!--    <tr>
            <td>Sample</td>
            <td>Sample</td>
            <td>Sample</td>
            <center><td>
              <div class="btn-group">
                <button class="btn btn-success"><i class="fa fa-eye"></i></button>
                <button class="btn btn-primary"><i class="fa fa-edit"></i></button>
                <button class="btn btn-danger"><i class="fa fa-trash"></i></button>
              </div>
            </td></center>
          </tr> -->
        </tbody>
      </table>
    </div>
  </div>
  </div>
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
<script src="../datatables/datatables.min.js"></script>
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

$(document).ready(function() {

    displayUser(0, 50);
} );


</script>

</body>
</html>