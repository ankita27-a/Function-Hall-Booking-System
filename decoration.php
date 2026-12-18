<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');

// Redirect if user is not logged in
if (strlen($_SESSION['obbsuid']) == 0) {
    header('location:logout.php');
    exit();
}

if (isset($_POST['submit'])) {
    // Get user input
    $uid = $_SESSION['obbsuid'];
    $bookingfrom = $_POST['bookingfrom'];
    $bookingto = $_POST['bookingto'];
    $eventtype = $_POST['eventtype'];
    $message = $_POST['message'];
 
 
    $decorationImg = $_POST['decorationImg']; // New field for decoration image

    // Generate a booking ID
    $bookingid = mt_rand(100000000, 999999999);

    // Insert data into database
    $sql = "INSERT INTO decoration (BookingID, UserID, BookingFrom, BookingTo, EventType, Message,  DecorationImg ) 
            VALUES (:bookingid, :uid, :bookingfrom, :bookingto, :eventtype, :message, :decorationImg)";

    try {
        $query = $dbh->prepare($sql);
        $query->bindParam(':bookingid', $bookingid, PDO::PARAM_STR);
        $query->bindParam(':uid', $uid, PDO::PARAM_STR);
        $query->bindParam(':bookingfrom', $bookingfrom, PDO::PARAM_STR);
        $query->bindParam(':bookingto', $bookingto, PDO::PARAM_STR);
        $query->bindParam(':eventtype', $eventtype, PDO::PARAM_STR);
        $query->bindParam(':message', $message, PDO::PARAM_STR);
       
        $query->bindParam(':decorationImg', $decorationImg, PDO::PARAM_STR);

        $query->execute();
        $LastInsertId = $dbh->lastInsertId();
        
        if ($LastInsertId > 0) {
            echo '<script>alert("Booking request sent successfully.")</script>';
            echo "<script>window.location.href ='services.php'</script>";
        } else {
            echo '<script>alert("Something went wrong. Please try again.")</script>';
        }
    } catch (PDOException $e) {
        echo 'Error: ' . $e->getMessage();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<title>Daneshwari Function Hall Booking System | Book Services</title>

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
<style>
  .image-slider {
    width: 100%;
  }
  .slide {
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .image {
    width: 100%;
    height: auto;
    border-radius: 5px;
  }
  input[type="file"] {
    width: 100%;
  }
</style>
</head>
<body>
  <!-- banner -->
  <div class="banner jarallax">
    <div class="agileinfo-dot">
  <?php include_once('includes/header.php');?>
    <div class="wthree-heading">
        <h2>Book Decoration</h2>
      </div>
    </div>
  </div>

  <div class="contact">
    <div class="container">
      <div class="agile-contact-form">
        <div class="col-md-6 contact-form-right">
          <div class="contact-form-top">
            <h3>Book Services</h3>
          </div>
          <div class="agileinfo-contact-form-grid">
            <form method="post">
              <div class="form-group row">
                <label class="col-form-label col-md-4">Booking From:</label>
                <div class="col-md-10">
                  <input type="date" class="form-control" style="font-size: 20px" required="true" name="bookingfrom">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-form-label col-md-4">Booking To:</label>
                <div class="col-md-10">
                  <input type="date" class="form-control" style="font-size: 20px" required="true" name="bookingto">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-form-label col-md-4">Type of Event:</label>
                <div class="col-md-10">
                  <select type="text" class="form-control" name="eventtype" required="true">
                    <option value="">Choose Event Type</option>
                    <?php
                      $sql2 = "SELECT * FROM tbleventtype";
                      $query2 = $dbh->prepare($sql2);
                      $query2->execute();
                      $result2 = $query2->fetchAll(PDO::FETCH_OBJ);

                      foreach ($result2 as $row) {
                        echo '<option value="' . htmlentities($row->EventType) . '">' . htmlentities($row->EventType) . '</option>';
                      }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-form-label col-md-4">Decoration Type</label>
              </div>
              <div class="container">
                <div class="row">
                  <?php
                    // Array of image URLs and related data
                    $decorations = [
                      [
                        "img" => "https://lh3.googleusercontent.com/p/AF1QipPd-C_RGbAXtZl5RUHdEMg1MH7bRbk6Tj5WvIIw=s1360-w1360-h1020",
                        "title" => "Special title treatment",
                        "description" => "With supporting text below as a natural lead-in to additional content."
                      ],
                      [
                        "img" => "https://lh3.googleusercontent.com/p/AF1QipM3rr6kZgtnaUU-zvCYYX4A-EGCRtjUNj8eYqSx=s1360-w1360-h1020",
                         "title" => "Special title treatment",
                        "description" => "With supporting text below as a natural lead-in to additional content."
                      ],
                      [
                        "img" => "https://lh3.googleusercontent.com/p/AF1QipOG46JlUI6-YfYJ_2sdN1x5A4vYGGQxwCkTfvrv=s1360-w1360-h1020",
                         "title" => "Special title treatment",
                        "description" => "With supporting text below as a natural lead-in to additional content."
                      ],
                      [
                        "img" => "https://lh3.googleusercontent.com/p/AF1QipNg9XeyJu4e_t7Iqx2G_G9q7S0Ye31wZp9qNaqQ=s1360-w1360-h1020",
                        "title" => "Special title treatment",
                        "description" => "With supporting text below as a natural lead-in to additional content."
                      ],
                    ];

                    foreach ($decorations as $decoration) {
                      echo '
                      <div class="col-sm-6 mb-3 mb-sm-0">
                        <img src="' . $decoration['img'] . '" class="card-img-top" alt="..." height="200px" width="400px">
                        <div class="card">
                          <div class="card-body">
                            <h5 class="card-title">' . $decoration['title'] . '</h5>
                            <p class="card-text">' . $decoration['description'] . '</p>

                            <input type="radio" name="decorationImg" value="' . $decoration['img'] . '"> Select

                            <br>
                          </div>
                        </div>
                      </div>';
                    }
                  ?>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-form-label col-md-4">Message (if any)</label>
                <div class="col-md-10">
                  <textarea class="form-control" required="true" name="message" style="font-size: 20px"></textarea> 
                </div>
              </div>
              <br>
              <div class="tp">
                <button type="submit" class="btn btn-primary" name="submit">Book</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
  <script type="text/javascript">
    $(document).ready(function(){
      $('.image-slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: true,
        dots: true,
        responsive: [
          {
            breakpoint: 1024,
            settings: {
              slidesToShow: 2
            }
          },
          {
            breakpoint: 768,
            settings: {
              slidesToShow: 1
            }
          }
        ]
      });
    });
  </script>

  <div class="clearfix"> </div>
  <?php include_once('includes/footer.php');?>
  <script src="js/jarallax.js"></script>
  <script src="js/SmoothScroll.min.js"></script>
  <script type="text/javascript">
    $('.jarallax').jarallax({
      speed: 0.5,
      imgWidth: 1366,
      imgHeight: 768
    });
  </script>
  <script type="text/javascript" src="js/move-top.js"></script>
  <script type="text/javascript" src="js/easing.js"></script>
  <script type="text/javascript">
    $(document).ready(function() {
      $().UItoTop({ easingType: 'easeOutQuart' });
    });
  </script>
  <script src="js/modernizr.custom.js"></script>
</body> 
</html>