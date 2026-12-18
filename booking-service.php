<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datepicker and Validation Example</title>
    <!-- jQuery UI CSS -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- jQuery UI JavaScript -->
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <!-- Moment.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <style>
        .ui-datepicker-calendar .ui-state-disabled {
            background: red !important;
            color: white !important;
        }
    </style>
</head>
<body>
    <h1>Datepicker and Validation Example</h1>
    <!-- Datepicker Input -->
    <input type="text" id="datepicker">

    <!-- Display formatted date -->
    <p>Formatted Date: <span id="formatted-date"></span></p>
    <p id="error-message" style="color: red; display: none;"></p>

    <script>
        $(function() {
            $("#datepicker").datepicker({
                dateFormat: "dd/mm/yy", // Format for the datepicker
                minDate: 1, // Disallow past dates
                beforeShowDay: function(date) {
                    var dateString = $.datepicker.formatDate('dd/mm/yy', date);
                    var isBooked = false;
                    var isValid = true;

                    // AJAX request to check if the date is booked
                    $.ajax({
                        url: 'check_date.php',
                        type: 'GET',
                        data: { date: dateString },
                        async: false,
                        success: function(response) {
                            if (response === 'booked') {
                                isBooked = true;
                            }
                        }
                    });

                    if (isBooked) {
                        isValid = [false, "ui-state-disabled", "This date is booked"];
                    } else {
                        isValid = [true, "", ""];
                    }

                    return isValid;
                },
                onSelect: function(dateText) {
                    var formattedDate = moment(dateText, 'DD/MM/YY').format('DD-MM-YYYY');
                    $("#formatted-date").text(formattedDate);
                    $("#error-message").hide();
                },
                onClose: function(dateText) {
                    if (dateText) {
                        var selectedDate = moment(dateText, 'DD/MM/YY').format('DD-MM-YYYY');
                        var today = moment().format('DD-MM-YYYY');
                        if (selectedDate === today) {
                            $("#error-message").text('Today\'s date cannot be selected.').show();
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>


<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['obbsuid'] == 0)) {
    header('location:logout.php');
} else {
    if (isset($_POST['submit'])) {
        $bid = $_GET['bookid'];
        $uid = $_SESSION['obbsuid'];
        $bookingfrom = $_POST['bookingfrom'];
        $bookingto = $_POST['bookingto'];
        $eventtype = $_POST['eventtype'];
        $nop = $_POST['nop'];
        $message = $_POST['message'];
        $stateid = $_POST['state'];
        $cityname = $_POST['city-list'];
        $bookingid = mt_rand(100000000, 999999999);

            $sql = "INSERT INTO tblbooking(BookingID, ServiceID, UserID, BookingFrom, BookingTo, EventType, Numberofguest, Message, stateId, cityName)
                    VALUES(:bookingid, :bid, :uid, :bookingfrom, :bookingto, :eventtype, :nop, :message, :stateid, :cityname)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':bookingid', $bookingid, PDO::PARAM_STR);
            $query->bindParam(':bid', $bid, PDO::PARAM_STR);
            $query->bindParam(':uid', $uid, PDO::PARAM_STR);
            $query->bindParam(':bookingfrom', $bookingfrom, PDO::PARAM_STR);
            $query->bindParam(':bookingto', $bookingto, PDO::PARAM_STR);
            $query->bindParam(':eventtype', $eventtype, PDO::PARAM_STR);
            $query->bindParam(':nop', $nop, PDO::PARAM_STR);
            $query->bindParam(':message', $message, PDO::PARAM_STR);
            $query->bindParam(':stateid', $stateid, PDO::PARAM_STR);
            $query->bindParam(':cityname', $cityname, PDO::PARAM_STR);

            $query->execute();
            $LastInsertId = $dbh->lastInsertId();

            if ($LastInsertId > 0) {
                echo '<script>alert("Your Booking Request Has Been Sent. We Will Contact You Soon");</script>';
                echo "<script>window.location.href ='services.php'</script>";
            } else {
                echo '<script>alert("Something Went Wrong. Please try again");</script>';
            }
        } // End of date validation block
    } // End of form submission block
// End of session check block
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
<!-- jQuery UI CSS -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- jQuery UI JavaScript -->
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <!-- Moment.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <style>
        .ui-datepicker-calendar .ui-state-disabled {
            background: red !important;
            color: white !important;
        }
    </style>
<script>
        document.addEventListener('DOMContentLoaded', function () {
            var bookingFrom = document.getElementsByName('bookingfrom')[0];
            var bookingTo = document.getElementsByName('bookingto')[0];

            function validateDates() {
                var today = new Date().toISOString().split('T')[0];
                var fromDate = bookingFrom.value;
                var toDate = bookingTo.value;

                if (fromDate < today) {
                    alert('Booking From date cannot be in the past.');
                    bookingFrom.value = '';
                    return false;
                }
                if (toDate < today) {
                    alert('Booking To date cannot be in the past.');
                    bookingTo.value = '';
                    return false;
                }
                if (fromDate && toDate && fromDate > toDate) {
                    alert('Booking From date cannot be later than Booking To date.');
                    bookingFrom.value = '';
                    bookingTo.value = '';
                    return false;
                }
                return true;
            }

            document.querySelector('form').addEventListener('submit', function(event) {
                if (!validateDates()) {
                    event.preventDefault();
                }
            });
        });

<script type="text/javascript">
    jQuery(document).ready(function($) {
        $(".scroll").click(function(event){     
            event.preventDefault();
            $('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
        });
    });
</script> 

<script>
function getcities(val) {
$.ajax({
type: "POST",
url: "get_city.php",
data:'state_id='+val,
success: function(data){
$("#city-list").html(data);
}
});
}
</script>
</head>
<body>
    <!-- banner -->
    <div class="banner jarallax">
        <div class="agileinfo-dot">
            <?php include_once('includes/header.php');?>
            <div class="wthree-heading">
                <h2>Book Services</h2>
            </div>
        </div>
    </div>
    <!-- //banner -->
    <!-- contact -->
    <div class="contact">
        <div class="container">
            <div class="agile-contact-form">
                
                <div class="col-md-6 contact-form-right">
                    <div class="contact-form-top">
                        <h3>Book Services </h3>
                    </div>
                    <div class="agileinfo-contact-form-grid">
                        <form method="post">


                             <div class="form-group row">
                                    <label class="col-form-label col-md-4">Booking From:</label>
                                    <div class="col-md-10">
                                        <input type="text" id="datepicker" placeholder="dd/mm/yyyy" class="form-control" style="font-size: 20px" required="true" name="bookingfrom">
                                    </div>
                                </div>
                                               <div class="form-group row">
                                    <label class="col-form-label col-md-4">Booking To:</label>
                                    <div class="col-md-10">
                                        <input type="text" id="datepicker1" placeholder="dd/mm/yyyy" class="form-control" style="font-size: 20px" required="true" name="bookingto">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-form-label col-md-4">Type of Event:</label>
                                    <div class="col-md-10">
                                       <select type="text" class="form-control" name="eventtype" required="true" >
                                <option value="">Choose Event Type</option>
                                <?php 

$sql2 = "SELECT * from   tbleventtype ";
$query2 = $dbh -> prepare($sql2);
$query2->execute();
$result2=$query2->fetchAll(PDO::FETCH_OBJ);

foreach($result2 as $row)
{          
    ?>  
<option value="<?php echo htmlentities($row->EventType);?>"><?php echo htmlentities($row->EventType);?></option>
 <?php } ?>
                             </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-form-label col-md-4">Number of Guest:</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" style="font-size: 20px" required="true" name="nop">
                                    </div>
                                </div>



            <div class="form-group row">
                                    <label class="col-form-label col-md-4">City</label>
                                    <div class="col-md-10">
                                       <select type="text" class="form-control" onChange="getcities(this.value);"  name="state" id="state" required="true" >
                                <option value="">Choose City</option>
                                <?php 

$sql3 = "SELECT * from   states ";
$query3 = $dbh -> prepare($sql3);
$query3->execute();
$result3=$query3->fetchAll(PDO::FETCH_OBJ);

foreach($result3 as $row1)
{          
    ?>  
<option value="<?php echo htmlentities($row1->id);?>"><?php echo htmlentities($row1->state_title);?></option>
 <?php } ?>
                             </select>
                                    </div>
                                </div>


           








                                  <div class="form-group row">
                                    <label class="col-form-label col-md-4">Message(if any)</label>
                                    <div class="col-md-10">
                                        <textarea  class="form-control"  required="true" name="message" style="font-size: 20px"></textarea> 
                                    </div>
                                </div>
                                                
                                              <br>
                                                <div class="tp">
                                                    
                                                     <button type="submit" class="btn btn-primary" name="submit">Book</button>
                                                </div>
                                            </form>

                    </div>
                </div>
                
                <div class="clearfix"> </div>
            </div>
            
        
        </div>
    </div>
     <script>
        $(function() {
            $("#datepicker").datepicker({
                dateFormat: "dd/mm/yy", // Format for the datepicker
                minDate: 1, // Disallow past dates
                beforeShowDay: function(date) {
                    var dateString = $.datepicker.formatDate('dd/mm/yy', date);
                    var isBooked = false;
                    var isValid = true;

                    // AJAX request to check if the date is booked
                    $.ajax({
                        url: 'check_date.php',
                        type: 'GET',
                        data: { date: dateString },
                        async: false,
                        success: function(response) {
                            if (response === 'booked') {
                                isBooked = true;
                            }
                        }
                    });

                    if (isBooked) {
                        isValid = [false, "ui-state-disabled", "This date is booked"];
                    } else {
                        isValid = [true, "", ""];
                    }

                    return isValid;
                },
                onSelect: function(dateText) {
                    var formattedDate = moment(dateText, 'DD/MM/YY').format('DD-MM-YYYY');
                    $("#formatted-date").text(formattedDate);
                    $("#error-message").hide();
                },
                onClose: function(dateText) {
                    if (dateText) {
                        var selectedDate = moment(dateText, 'DD/MM/YY').format('DD-MM-YYYY');
                        var today = moment().format('DD-MM-YYYY');
                        if (selectedDate === today) {
                            $("#error-message").text('Today\'s date cannot be selected.').show();
                        }
                    }
                }
            });
        });

         $(function() {
            $("#datepicker1").datepicker({
                dateFormat: "dd/mm/yy", // Format for the datepicker
                minDate: 1, // Disallow past dates
                beforeShowDay: function(date) {
                    var dateString = $.datepicker.formatDate('dd/mm/yy', date);
                    var isBooked = false;
                    var isValid = true;

                    // AJAX request to check if the date is booked
                    $.ajax({
                        url: 'check_date.php',
                        type: 'GET',
                        data: { date: dateString },
                        async: false,
                        success: function(response) {
                            if (response === 'booked') {
                                isBooked = true;
                            }
                        }
                    });

                    if (isBooked) {
                        isValid = [false, "ui-state-disabled", "This date is booked"];
                    } else {
                        isValid = [true, "", ""];
                    }

                    return isValid;
                },
                onSelect: function(dateText) {
                    var formattedDate = moment(dateText, 'DD/MM/YY').format('DD-MM-YYYY');
                    $("#formatted-date").text(formattedDate);
                    $("#error-message").hide();
                },
                onClose: function(dateText) {
                    if (dateText) {
                        var selectedDate = moment(dateText, 'DD/MM/YY').format('DD-MM-YYYY');
                        var today = moment().format('DD-MM-YYYY');
                        if (selectedDate === today) {
                            $("#error-message").text('Today\'s date cannot be selected.').show();
                        }
                    }
                }
            });
        });
    </script>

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














<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');
   

?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Daneshwari Function Hall Booking System|| View Booking </title>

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

<!-- jQuery UI CSS -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- jQuery UI JavaScript -->
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <!-- Moment.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    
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
                <h2>View Booking</h2>
            </div>
        </div>
    </div>
    <!-- //banner -->
    <!-- about -->
    <!-- about-top -->
    <div class="about-top">
        <div class="container">
            <div class="wthree-services-bottom-grids">
                
                <p class="wow fadeInUp animated" data-wow-delay=".5s">View Your Booking Details.</p>
                    <div class="bs-docs-example wow fadeInUp animated" data-wow-delay=".5s">
                         <?php
                         if (strlen($_SESSION['obbsuid']) == 0) {
    header('location:logout.php');
    exit();
} else {
    $uid=$_SESSION['obbsuid'];
    $bookingid=$_GET['bookingid'];

$sql="SELECT tbluser.FullName,tbluser.MobileNumber,tbluser.Email,tblbooking.BookingID,tblbooking.BookingDate,tblbooking.BookingFrom,tblbooking.BookingTo,tblbooking.EventType,tblbooking.Numberofguest,tblbooking.Message, tblbooking.Remark,tblbooking.Status,tblbooking.UpdationDate,tblservice.ServiceName,tblservice.SerDes,tblservice.ServicePrice,Remark,states.state_title,cityName,decoration.decorationImg
 from tblbooking join tblservice on tblbooking.ServiceID=tblservice.ID 
join tbluser on tbluser.ID=tblbooking.UserID 
left join states on states.id=tblbooking.stateId 
LEFT JOIN decoration ON decoration.BookingID = tblbooking.BookingID
where tblbooking.UserID=:uid and tblbooking.BookingID=:bookingid";
$query = $dbh -> prepare($sql);
$query-> bindParam(':uid', $uid, PDO::PARAM_STR);
$query-> bindParam(':bookingid', $bookingid, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                            <table border="1" class="table table-bordered table-striped table-vcenter js-dataTable-full-pagination">
                                <tr>
                                    <th colspan="5" style="text-align: center;font-size: 20px;color: blue;">Booking Number: <?php  echo $row->BookingID;?>
                                        
                                    </th>
                                </tr>
                                            <tr>
    <th>Client Name</th>
    <td><?php  echo $row->FullName;?></td>
     <th>Mobile Number</th>
    <td><?php  echo $row->MobileNumber;?></td>
  </tr>
  

  <tr>
    
   <th>Email</th>
    <td><?php  echo $row->Email;?></td>
     <th>Booking From</th>
    <td><?php  echo $row->BookingFrom;?></td>
  </tr>

   <tr>
   <th>Booking To</th>
    <td><?php  echo $row->BookingTo;?></td>
    <th>Number of Guest</th>
    <td><?php  echo $row->Numberofguest;?></td>
  </tr>

   <tr>
   <th>City</th>
    <td><?php  echo $row->state_title;?></td>
        <th>Decoration Image</th>
        <td>
            <?php if ($row->decorationImg): ?>
                <img src="<?php echo htmlspecialchars($row->decorationImg); ?>" alt="Decoration Image" style="max-width: 300px; height: auto;">
            <?php else: ?>
                No image available
            <?php endif; ?>
        </td>
  </tr>

 
  <tr>
    
    <th>Event Type</th>
    <td><?php  echo $row->EventType;?></td>
    <th>Message</th>
    <td><?php  echo $row->Message;?></td>
  </tr>
  <tr>
    
    <th>Service Name</th>
    <td><?php  echo $row->ServiceName;?></td>
    <th>Service Description</th>
    <td><?php  echo $row->SerDes;?></td>
  </tr>
   <tr>
    <th>Service Price</th>
    <td> ₹<?php  echo $row->ServicePrice;?></td>
    <th>Apply Date</th>
    <td><?php  echo $row->BookingDate;?></td>
  </tr>



  <tr>
    
     <th>Order Final Status</th>

    <td> <?php  $status=$row->Status;
    
if($row->Status=="Approved")
{
  echo "Approved";
}

if($row->Status=="Cancelled")
{
 echo "Cancelled";
}


if($row->Status=="")
{
  echo "Not Response Yet";
}


     ;?></td>
     <th >Admin Remark</th>
    <?php if($row->Status==""){ ?>

                     <td><?php echo "Not Updated Yet"; ?></td>
<?php } else { ?>                  <td><?php  echo htmlentities($row->Remark);?>
                  </td>
                  <?php } ?>
  </tr>
  
 
<?php $cnt=$cnt+1;}} ?>

</table> 
                    </div>
                <div class="clearfix"> </div>
            </div>
        </div>
    </div>
    <!-- //about-top -->
    
    <!-- //about -->
    <!-- footer -->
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
</html><?php }  ?>