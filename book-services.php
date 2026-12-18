<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (!isset($_SESSION['obbsuid']) || strlen($_SESSION['obbsuid']) == 0) {
    header('location:logout.php');
    exit;
}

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

    $today = date('Y-m-d'); // Use 'Y-m-d' format for comparison

    // Validate dates
    if ($bookingfrom < $today) {
        echo '<script>alert("Booking From date cannot be in the past.");</script>';
    } elseif ($bookingto < $today) {
        echo '<script>alert("Booking To date cannot be in the past.");</script>';
    } elseif ($bookingfrom > $bookingto) {
        echo '<script>alert("Booking From date cannot be later than Booking To date.");</script>';
    } else {
        try {
            $sql = "INSERT INTO tblbooking (BookingID, ServiceID, UserID, BookingFrom, BookingTo, EventType, Numberofguest, Message, stateId, cityName)
                    VALUES (:bookingid, :bid, :uid, :bookingfrom, :bookingto, :eventtype, :nop, :message, :stateid, :cityname)";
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

            if ($LastInsertId) {
                echo '<script>alert("Your Booking Request Has Been Sent. We Will Contact You Soon");</script>';
                echo "<script>window.location.href ='services.php'</script>";
            } else {
                echo '<script>alert("Something Went Wrong. Please try again");</script>';
            }
        } catch (PDOException $e) {
            echo '<script>alert("Database Error: ' . $e->getMessage() . '");</script>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daneshwari Function Hall Booking System | Book Services</title>
    <script type="application/x-javascript">
        addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
        function hideURLbar(){ window.scrollTo(0,1); }
    </script>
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

        function getcities(val) {
            $.ajax({
                type: "POST",
                url: "get_city.php",
                data: 'state_id=' + val,
                success: function(data) {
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
                                    <select class="form-control" name="eventtype" required="true">
                                        <option value="">Choose Event Type</option>
                                        <?php 
                                        $sql2 = "SELECT * from tbleventtype";
                                        $query2 = $dbh->prepare($sql2);
                                        $query2->execute();
                                        $result2 = $query2->fetchAll(PDO::FETCH_OBJ);
                                        foreach ($result2 as $row) {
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
                                <label class="col-form-label col-md-4">City:</label>
                                <div class="col-md-10">
                                    <select class="form-control" onChange="getcities(this.value);" name="state" id="state" required="true">
                                        <option value="">Choose your City</option>
                                        <?php 
                                        $sql3 = "SELECT * from states";
                                        $query3 = $dbh->prepare($sql3);
                                        $query3->execute();
                                        $result3 = $query3->fetchAll(PDO::FETCH_OBJ);
                                        foreach ($result3 as $row1) {
                                        ?>  
                                        <option value="<?php echo htmlentities($row1->id);?>"><?php echo htmlentities($row1->state_title);?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-form-label col-md-4">Message (if any):</label>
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
                <div class="clearfix"></div>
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
            $().UItoTop({ easingType: 'easeOutQuart' });
        });
    </script>
    <!-- //here ends scrolling icon -->
    <script src="js/modernizr.custom.js"></script>
</body>
</html>
