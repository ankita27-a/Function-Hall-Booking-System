<?php
session_start(); // Start the session

// Connect to the database (replace with your connection details)
$host = 'localhost';
$db = 'obbs';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all services from the database
$query = "SELECT ID, ServiceName, ServicePrice FROM tblservice";
$result = $conn->query($query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Daneshwari Function Hall Booking System | About</title>
    <script type="application/x-javascript">
        addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
        function hideURLbar(){ window.scrollTo(0,1); }
    </script>
    <!-- bootstrap-css -->
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
    <!--// bootstrap-css -->
    <!-- css -->
    <link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
    <link rel="stylesheet" href="css/payment.css" type="text/css" media="all" />
    <!--// css -->
    <!-- font-awesome icons -->
    <link href="css/font-awesome.css" rel="stylesheet">
    <!-- //font-awesome icons -->
    <!-- font -->
    <link href="//fonts.googleapis.com/css?family=Josefin+Sans:100,100i,300,300i,400,400i,600,600i,700,700i" rel="stylesheet">
    <link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,700italic,700,400italic,300italic,300' rel='stylesheet' type='text/css'>
    <!-- other head elements -->
    <script src="js/jquery-1.11.1.min.js"></script>

    <!-- //font -->
    <script src="js/jquery-1.11.1.min.js"></script>
    <script src="js/bootstrap.js"></script>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $(".scroll").click(function(event) {     
                event.preventDefault();
                $('html,body').animate({scrollTop:$(this.hash).offset().top}, 1000);
            });
        });
</script>
<script>
    function updateTotalPrice() {
            // Get all the service checkboxes
            const checkboxes = document.querySelectorAll('input[name="service[]"]:checked');
            let totalPrice = 0;

            // Loop through checked checkboxes and sum their data-price
            checkboxes.forEach((checkbox) => {
                totalPrice += parseFloat(checkbox.getAttribute('data-price'));
            });

            // Update the total price input field
            document.getElementById('total-price').value = totalPrice.toFixed(2);
        }
    </script>
   <script type="text/javascript">
        $(document).ready(function() {
            // Set the constant price directly
            $('#service-price').val('75000');
        });
 

         
                       </script>
  

</head>
<body>
    <!-- banner -->
    <div class="banner jarallax">
        <div class="agileinfo-dot">
            <?php include_once('includes/header.php'); ?>
            <div class="wthree-heading">
                <h2>payment</h2>
            </div>
        </div>
    </div>
    <!-- //banner -->
    <!-- about -->
    <!-- about-top -->
    <div class="about-top">
        <div class="container">
            <div class="container1">
                <div class="wthree-services-bottom-grids">
                    <div class="payment-header">
                        <h1>Secure Payment</h1>
                        <marquee id="align">Thanks for reaching us!!!</marquee>
                        <p>Complete your purchase by providing your payment details</p>
                    </div>
                    <div class="payment-content">
                        <form action="process.php" method="post" id="payment-form">
                            <div class="form-group">
                                <label for="name">Name on Card</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="card-number">Card Number</label>
                                <input type="text" id="card-number" name="card_number" required>
                            </div>
                            <div class="form-group">
                                <label for="expiry-date">Expiry Date</label>
                                <input type="month" id="expiry-date" name="expiry_date" required>
                            </div>
                            <div class="form-group">
                                <label for="cvv">CVV</label>
                                <input type="text" id="cvv" name="cvv" required>
                            </div>
                          </div>
                           
                            

                            <!-- Service Selection (Checkboxes in a row) above total Amount Totalprice add this -->
                <div class="form-group">
                    <label>Select Services:(to Confirm the Billing service please select the services)</label><br>
                    <div class="service-selection-container">
                        <?php
                        if ($result->num_rows > 0) {
                            // Output data of each row as a checkbox
                            while($row = $result->fetch_assoc()) {
                                echo '<div class="service-item">';
                                echo '<input type="checkbox" id="service-'.$row['ID'].'" name="service[]" value="'.$row['ID'].'" data-price="'.$row['ServicePrice'].'" onclick="updateTotalPrice()">';
                                echo '<label for="service-'.$row['ID'].'">'.$row['ServiceName'].'</label>'; // Price is not displayed here
                                echo '</div>';
                            }
                        } else {
                            echo 'No Services Available';
                        }
                        ?>
                    </div>
                </div>
                <!-- Total Price Field -->
                            <div class="form-group">
                    <label for="total-price">Total Amount</label>
                    <input type="text" id="total-price" name="total_price" readonly>
                </div>
                 <div class="form-group">
                                <button type="submit" class="submit-button">Submit Payment</button>
                            </div>
                        </form>
                      
                        <div id="payment-result"></div>
                        <div class="qr-code">
                            <img src="images/qrcode.jpg" alt="QR Code" width="150px">
                        </div>
                    </div>
                </div>
                <div class="clearfix"> </div>
            </div>
        </div>
    </div>
    <div class="form-group">
             <a href="index.php" class="back-home-link">Back to Home</a>
         </div>
    <!-- //contact -->
    <?php include_once('includes/footer.php'); ?>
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
