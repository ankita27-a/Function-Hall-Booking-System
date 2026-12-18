<?php
session_start();
error_reporting(0);

include('includes/dbconnection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Daneshwari Function Hall Booking System|| About </title>

<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- bootstrap-css -->
<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<!--// bootstrap-css -->
<!-- css -->
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
<!--// css -->
<!-- font-awesome icons -->
<link href="css/font-awesome.css" rel="stylesheet"> 
<!-- //font-awesome icons -->
<!-- font -->
<link href="//fonts.googleapis.com/css?family=Josefin+Sans:100,100i,300,300i,400,400i,600,600i,700,700i" rel="stylesheet">
<link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,700italic,700,400italic,300italic,300' rel='stylesheet' type='text/css'>
<!-- //font -->
<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.js"></script>
<script type="text/javascript">
	jQuery(document).ready(function($) {
		$(".scroll").click(function(event){		
			event.preventDefault();
			$('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
		});
	});
</script> 
<!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
<![endif]-->
</head>
<body>
	<!-- banner -->
	<div class="banner jarallax">
		<div class="agileinfo-dot">
		<?php include_once('includes/header.php');?>
			<div class="wthree-heading">
				<h2>About Us</h2>
			</div>
		</div>
	</div>
	<!-- //banner -->
	<!-- about -->
	<!-- about-top -->
	<div class="about-top">
		<div class="container">
			<div class="wthree-services-bottom-grids">
				<div class="col-md-6 wthree-services-left">
					<img src="images/5.jpg" alt="">
				</div>
				<div class="col-md-6 wthree-services-right">
					<div class="wthree-services-right-top">
						 <?php
$sql="SELECT * from tblpage where PageType='aboutus'";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
						<h4><?php  echo htmlentities($row->PageTitle);?></h4>
						<p><?php  echo $row->PageDescription;?></p><?php $cnt=$cnt+1;}} ?>
					</div>
					
</div>
</div>
  </div>    


              <div class="container my-4">
        <h1 style="color: black; text-align: center; font-family:initial; background-color: skyblue;" class="fw-bolder text-center  text-dark text-decoration-underline">Daneshwari Function Hall Booking System</h1>
        <br>
        
      </div>
     
      <div class="container">
        <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="https://lh3.googleusercontent.com/p/AF1QipMEst4n1F4qB2WSOj6hEOWhbQAbS-IRpuyW13Tm=s1360-w1360-h1020" class="d-block w-100" alt="..." width="1300px" height="700px">
            </div>
           
            
         
      <br><br>
      
      
      


      <div class="container">
        <div class="shadow p-3 mb-5 bg-body-tertiary rounded">
          <div class="card" style="width:200;">
            <div class="card-body">
              <h2 class="card-title text-white bg-dark text-center text-succes">Event Management</h2>
              <h4 class="card-text fw-light fst-italic"><b>Welcome to our premier event management company, where we turn your visions into unforgettable experiences. Specializing in a wide range of events, we offer comprehensive services that cover every aspect of planning and execution, ensuring your event is seamless and memorable. Here's what sets us apart:<br><br>

<b>Comprehensive Event Planning :</b>
Our expert team takes care of every detail, from initial concept to final execution. Whether it's a corporate event, wedding, birthday party, or any special occasion, we tailor our services to meet your specific needs and preferences.<br><br>

<b>Exquisite Catering Services :</b>
Delight your guests with our top-notch catering options. We provide a variety of menus to suit all tastes and dietary requirements, including vegetarian, vegan, gluten-free, and more. Our culinary team uses the freshest ingredients to create delicious, beautifully presented dishes that will leave a lasting impression.<br><br>

<b>Reliable Water Supply :</b>
We ensure an uninterrupted supply of clean, safe drinking water throughout your event. From elegant water stations to individual bottled water options, we cater to the hydration needs of all your guests, ensuring their comfort and satisfaction.<br><br>

<b>Stunning Decoration Services :</b>
Transform your event venue into a breathtaking space with our professional decoration services. We offer a wide range of themes and styles to suit your vision, including elegant floral arrangements, sophisticated lighting, and stylish furniture. Our team works meticulously to create a visually stunning atmosphere that complements the essence of your event.<br><br>


              </h4>
            </div>
          </div>
        </div>
      </div>

      <div class="container my-4">
        <div class="shadow p-3 mb-5 bg-body-tertiary rounded">
  
          <div class="row">
            <div class="col=12">
              <div class="card" style="width:205;">
                <div class="card-body">
                  <h2 class="card-title text-white bg-dark text-center"> Key Highlights</h2>
                    <ul>
                      <li><h4>Entertainment: From live bands to DJs, magicians, and dancers, we provide a wide range of entertainment options to keep your guests engaged and entertained.</h4></li>
                      <li><h4>Logistics and Transportation: We handle all logistical aspects, including transportation, parking arrangements, and shuttle services to ensure smooth and hassle-free experiences for your attendees. </h4></li>
                     
                      <li><h4>Audio-Visual Equipment: State-of-the-art sound systems, projectors, and lighting setups are available to enhance the audio-visual experience of your event.</h4></li>
                      <li><h4>Personalized Service: We listen to your needs and customize our services to create an event that reflects your unique style and preferences.</h4></li>
                      <li><h4>Attention to Detail: Our meticulous attention to detail ensures that every aspect of your event is perfect, from start to finish.</h4></li>
                      <li><h4>Commitment to Quality: We are committed to delivering the highest quality services, ensuring your event is not only successful but also unforgettable.</h4></li>
                      
                    </ul>
  
                </div>
              </div>
            </div>
          </div>
        </div>
       
       
      
      <div class="card text-center">
        <div class="card-header text-dark bg-primary">
          <b>Featured</b>
        </div>
        <div class="card-body">
          <h2 class="card-title"><b>Stay Connected with us</strong></b></h2>
          <h4 class="card-text">Event Organizer</h4>
          <a href="https://maps.app.goo.gl/QpMVYWaaWBBCgYeN9" class="btn btn-primary">click here</a>
        </div>
      </div>
    </div>
      <!-- Footer -->
  <footer class="bg-dark text-center text-white">
    <!-- Grid container -->
    <div class="container p-4">
      <!-- Section: Social media -->
      <section class="mb-4">
        

        <!-- Google -->
        
        <!-- Instagram -->
        

        

        

      </section>
      <!-- Section: Social media -->

      <!-- Section: Form -->
      <section class="">
        <form action="">
          <!--Grid row-->
          <div class="row d-flex justify-content-center">
            <!--Grid column-->
            <div class="col-auto">
              
            </div>
            <!--Grid column-->

            <!--Grid column-->
            
            <!--Grid column-->
          </div>
          <!--Grid row-->
        </form>
      </section>
      <!-- Section: Form -->

      <!-- Section: Text -->
      <section class="mb-4">
        <p style="color: white;">
          The aims and goals serve as fundamental components that ensure a successful event. The aims provide a broad, overarching purpose for the event, such as enhancing brand visibility, fostering networking opportunities, or supporting a cause. Goals, on the other hand, are specific, measurable targets that support these aims, such as achieving a certain number of attendees, generating a set amount of revenue, or increasing social media engagement.
        </p>
      </section>
      <!-- Section: Text -->

      <!-- Section: Links -->
      <section class="">
        <!--Grid row-->
        <div class="row">
          <!--Grid column-->
          <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
            <h5 style="color: white;"class="text-uppercase"><strong> free Services</strong></h5>

            <ul class="list-unstyled mb-0">
              <li>
                <a href="" class="text-white">parking</a>
              </li>
              <li>
                <a href="" class="text-white">Room facility</a>
              </li>
              <li>
                <a href="" class="text-white">current facility</a>
              </li>
              <li>
                <a href="" class="text-white">kitchen</a>
              </li>
             
            </ul>
          </div>
          <!--Grid column-->


          <!--Grid column-->
          <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
            <h5 style="color: white;" class="text-uppercase">Locations & Maps</h5>

            <ul class="list-unstyled mb-0">
              <li>
                <a href="https://www.google.com/local/place/fid/0x3bc7315a4476e403:0x88cca27f8bbc7be1/photosphere?iu=https://streetviewpixels-pa.googleapis.com/v1/thumbnail?panoid%3DNqxhxgV0-o6jpfp384p6pA%26cb_client%3Dlu.gallery.gps%26w%3D160%26h%3D106%26yaw%3D275.58908%26pitch%3D0%26thumbfov%3D100&ik=CAISFk5xeGh4Z1YwLW82anBmcDM4NHA2cEE%3D"
                  class="text-white"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                    <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z" />
                  </svg>Rampur</a>
              </li>
              
            </ul>
          </div>
          <!--Grid column-->


          <!--Grid column-->
          <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
            <h5 style="color: white; text-align: center;" class="text-uppercase"><strong>pay service</strong></h5>

            <ul class="list-unstyled mb-0">
              <li>
                <a href="#" class="text-white">Generator-1000 Rs/hr</a>
              </li>
              <li>
                <a href="#" class="text-white">Gas</a>
              </li>
              <li>
                <a href="#" class="text-white">Water</a>
              </li>
               <li>
                <a href="#" class="text-white">Labors</a>
              </li>
          </div>
          <!--Grid column-->

          <!--Grid column-->

        </div>
        <!--Grid row-->
      </section>
      <!-- Section: Links -->
    </div>
    <!-- Grid container -->

    <!-- Copyright -->
    </ul>
  </div>
</div>
</section>
</div>
        </div>
        <div class="clearfix"> </div>
      </div>
      
    
    </div>
  </div>
  <!-- //contact -->
  <?php include_once('includes/footer.php');?>
  <!-- jarallax -->
  <script src="js/jarallax.js"></script>
  <script src="js/SmoothScroll.min.js"></script>
  <script type="text/javascript">
    /* init Jarallax */
    $('.jarallax').jarallax({
      speed: 0.5,
      imgWidth: 1366,
      imgHeight: 768
    })
  </script>
  <!-- //jarallax -->
  <script src="js/SmoothScroll.min.js"></script>
  <script type="text/javascript" src="js/move-top.js"></script>
  <script type="text/javascript" src="js/easing.js"></script>
  <!-- here stars scrolling icon -->
  <script type="text/javascript">
    $(document).ready(function() {
      /*
        var defaults = {
        containerID: 'toTop', // fading element id
        containerHoverID: 'toTopHover', // fading element hover id
        scrollSpeed: 1200,
        easingType: 'linear' 
        };
      */
                
      $().UItoTop({ easingType: 'easeOutQuart' });
                
      });
  </script>
<!-- //here ends scrolling icon -->
<script src="js/modernizr.custom.js"></script>

</body> 
</html>




