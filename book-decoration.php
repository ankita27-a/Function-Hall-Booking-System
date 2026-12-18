<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['obbsuid']==0)) {
  header('location:logout.php');
  } else{
    if(isset($_POST['submit']))
  {
    $bid=$_GET['bookid'];
    $uid=$_SESSION['obbsuid'];
 $bookingfrom=$_POST['bookingfrom'];
  $bookingto=$_POST['bookingto'];
 $eventtype=$_POST['eventtype'];
 $nop=$_POST['nop'];
 $message=$_POST['message'];
 $stateid=$_POST['state'];
 $cityname=$_POST['city-list'];
 $bookingid=mt_rand(100000000, 999999999);
$sql="insert into tblbooking(BookingID,ServiceID,UserID,BookingFrom,BookingTo,EventType,Numberofguest,Message,stateId,cityName)values(:bookingid,:bid,:uid,:bookingfrom,:bookingto,:eventtype,:nop,:message,:stateid,:cityname)";
$query=$dbh->prepare($sql);
$query->bindParam(':bookingid',$bookingid,PDO::PARAM_STR);
$query->bindParam(':bid',$bid,PDO::PARAM_STR);
$query->bindParam(':uid',$uid,PDO::PARAM_STR);
$query->bindParam(':bookingfrom',$bookingfrom,PDO::PARAM_STR);
$query->bindParam(':bookingto',$bookingto,PDO::PARAM_STR);
$query->bindParam(':eventtype',$eventtype,PDO::PARAM_STR);
$query->bindParam(':nop',$nop,PDO::PARAM_STR);
$query->bindParam(':message',$message,PDO::PARAM_STR);
$query->bindParam(':stateid',$stateid,PDO::PARAM_STR);
$query->bindParam(':cityname',$cityname,PDO::PARAM_STR);

 $query->execute();
   $LastInsertId=$dbh->lastInsertId();
   if ($LastInsertId>0) {
    echo '<script>alert("Your Booking Request Has Been Send. We Will Contact You Soon")</script>';
echo "<script>window.location.href ='services.php'</script>";
  }
  else
    {
         echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }

}
  ?>
  
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daneshwari Function Hall Booking System| Book Services</title>
  <link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
  <link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
  <link href="css/font-awesome.css" rel="stylesheet">
  <link href="//fonts.googleapis.com/css?family=Josefin+Sans:100,100i,300,300i,400,400i,600,600i,700,700i" rel="stylesheet">
  <link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,700italic,700,400italic,300italic,300' rel='stylesheet' type='text/css'>
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"/>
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
  <?php include_once('includes/header.php');?>

  <div class="container">
    <p>Decoration Types</p>
    <div class="row">
      <?php
      // Array of image URLs and related data
      $decorations = [
        [
          "img" => "https://media.istockphoto.com/id/479977238/photo/table-setting-for-an-event-party-or-wedding-reception.jpg?s=612x612&w=0&k=20&c=yIKLzW7wMydqmuItTTtUGS5cYTmrRGy0rXk81AltdTA=",
          "title" => "Special title treatment",
          "description" => "With supporting text below as a natural lead-in to additional content."
        ],
        // Add more decoration data as needed
      ];

      foreach ($decorations as $decoration) {
        echo '
        <div class="col-sm-6 mb-3 mb-sm-0">
          <img src="' . $decoration['img'] . '" class="card-img-top" alt="..." height="200px" width="400px">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">' . $decoration['title'] . '</h5>
              <p class="card-text">' . $decoration['description'] . '</p>
              <form action="add_to_booking.php" method="post">
                <input type="hidden" name="img" value="' . $decoration['img'] . '">
                <input type="hidden" name="title" value="' . $decoration['title'] . '">
                <input type="hidden" name="description" value="' . $decoration['description'] . '">
                <button type="submit" class="btn btn-primary">Add</button>
              </form>
            </div>
          </div>
        </div>';
      }
      ?>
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
</body>
</html>
