<?php session_start(); ?>
<?php if (!isset($_SESSION['uid']) && $_SESSION['status'] != 'admin') { header("location:../index.php"); } ?>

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
    <link rel="stylesheet" href="../datatables/morris/morris.css">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">


<style type="text/css">
  body{
  background-color:#f7f7f7;
  }

#area-chart,
#line-chart,
#bar-chart,
#stacked,
#pie-chart{
  min-height: 250px;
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
               <li class="sidebar-dropdown active">
                 <a href="admin_index.html">
                    <span><img class="mx-3" src="../images/home1.png"></span>
                   <span>Dashboard</span>
                 </a>
              </li>
              
               <li class="sidebar-dropdown">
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
      
        <div class="col-sm-6 text-center">
          <label class="label label-success">Area Chart</label>
          <div id="area-chart" ></div>
        </div>
        <div class="col-sm-6 text-center">
           <label class="label label-success">Line Chart</label>
          <div id="line-chart"></div>
        </div>

      
    </div>

    <div class="row">
      
        <div  class="col-sm-6 text-center">
           <label class="label label-success">Bar Chart</label>
          <div id="bar-chart" ></div>
        </div>
        <div class="col-sm-6 text-center">
           <label class="label label-success">Bar stacked</label>
          <div id="stacked" ></div>
        </div>
      
    </div>
    <center>
      
        <div class="col-sm-6 col-sm-offset-3 text-center">
           <label class="label label-success">Pie Chart</label>
          <div id="pie-chart" ></div>
        </div>
      
    </center>
    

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

<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>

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



var data = [
      { y: '2014', a: 50, b: 90},
      { y: '2015', a: 65,  b: 75},
      { y: '2016', a: 50,  b: 50},
      { y: '2017', a: 75,  b: 60},
      { y: '2018', a: 80,  b: 65},
      { y: '2019', a: 90,  b: 70},
      { y: '2020', a: 100, b: 75},
      { y: '2021', a: 115, b: 75},
      { y: '2022', a: 120, b: 85},
      { y: '2023', a: 145, b: 85},
      { y: '2024', a: 160, b: 95}
    ],
    config = {
      data: data,
      xkey: 'y',
      ykeys: ['a', 'b'],
      labels: ['Total Income', 'Total Outcome'],
      fillOpacity: 0.6,
      hideHover: 'auto',
      behaveLikeLine: true,
      resize: true,
      pointFillColors:['#ffffff'],
      pointStrokeColors: ['black'],
      lineColors:['gray','red']
  };
config.element = 'area-chart';
Morris.Area(config);
config.element = 'line-chart';
Morris.Line(config);
config.element = 'bar-chart';
Morris.Bar(config);
config.element = 'stacked';
config.stacked = true;
Morris.Bar(config);
Morris.Donut({
  element: 'pie-chart',
  data: [
    {label: "Friends", value: 30},
    {label: "Allies", value: 15},
    {label: "Enemies", value: 45},
    {label: "Neutral", value: 10}
  ]
});


</script>

</body>
</html>