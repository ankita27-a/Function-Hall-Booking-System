<?php
include('includes/dbconnection.php');
session_start();
error_reporting(0);

if(isset($_POST['signup'])) {
    $fname = $_POST['fname'];
    $mobno = $_POST['mobno'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $confirmpassword = md5($_POST['confirmpassword']);

    // Validate Full Name (Only letters and spaces)
    if (!preg_match("/^[a-zA-Z\s]+$/", $fname)) {
        echo "<script>alert('Full Name should only contain letters and spaces');</script>";
        echo "<script>window.location.href ='signup.php'</script>";
        exit;
    }

    // Validate Mobile Number
    if (!preg_match('/^\d{10}$/', $mobno)) {
        echo "<script>alert('Mobile Number should be exactly 10 digits');</script>";
        echo "<script>window.location.href ='signup.php'</script>";
        exit;
    }

    // Validate Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid Email Format');</script>";
        echo "<script>window.location.href ='signup.php'</script>";
        exit;
    }

 // Check if the email domain is one of the allowed domains
    $allowedDomains = ['gmail.com', 'example.com']; // Add more domains as needed
    $emailDomain = substr(strrchr($email, "@"), 1);

    if (!in_array($emailDomain, $allowedDomains)) {
        echo "<script>alert('Email is invalid  ');</script>";
        echo "<script>window.location.href ='signup.php'</script>";
        exit;
    }
    // Check if passwords match
    if ($password != $confirmpassword) {
        echo "<script>alert('Passwords do not match');</script>";
        echo "<script>window.location.href ='signup.php'</script>";
        exit;
    }

    // Check if Email already exists
    $ret = "SELECT Email FROM tbluser WHERE Email=:email";
    $query = $dbh->prepare($ret);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() == 0) {
        $sql = "INSERT INTO tbluser(FullName, MobileNumber, Email, Password) VALUES(:fname, :mobno, :email, :password)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':fname', $fname, PDO::PARAM_STR);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':mobno', $mobno, PDO::PARAM_INT);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        if ($lastInsertId) {
            echo "<script>alert('You have signed up successfully');</script>";
            echo "<script>window.location.href ='login.php'</script>";
        } else {
            echo "<script>alert('Something went wrong. Please try again');</script>";
        }
    } else {
        echo "<script>alert('Email-id already exists. Please try again');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daneshwari Function Hall Booking System | Register</title>
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
    <link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
    <link href="css/font-awesome.css" rel="stylesheet"> 
    <link href="//fonts.googleapis.com/css?family=Josefin+Sans:100,100i,300,300i,400,400i,600,600i,700,700i" rel="stylesheet">
    <link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,700italic,700,400italic,300italic,300' rel='stylesheet' type='text/css'>
    <script src="js/jquery-1.11.1.min.js"></script>
    <script src="js/bootstrap.js"></script>
    <script type="text/javascript">
        function validateEmail(email) {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return regex.test(email);
        }

        function checkpass() {
            const password = document.signup.password.value;
            const confirmpassword = document.signup.confirmpassword.value;
            const email = document.signup.email.value;

            if (password !== confirmpassword) {
                alert('New Password and Confirm Password fields do not match');
                document.signup.confirmpassword.focus();
                return false;
            }

            if (!validateEmail(email)) {
                alert('Invalid Email Format');
                document.signup.email.focus();
                return false;
            }

            return true;
        }

        jQuery(document).ready(function($) {
            $(".scroll").click(function(event) {       
                event.preventDefault();
                $('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
            });
        });
    </script>
</head>
<body>
    <!-- banner -->
    <div class="banner jarallax">
        <div class="agileinfo-dot">
            <?php include_once('includes/header.php');?>
            <div class="wthree-heading">
                <h2>Register</h2>
            </div>
        </div>
    </div>
    <!-- //banner -->
    <!-- contact -->
    <div class="contact">
        <div class="container">
            <div class="agile-contact-form">
                <div class="col-md-6 contact-form-left">
                    <div class="agileits-contact-address">
                        <img src="images/5.jpg" alt="" height="500" width="500">
                    </div>
                </div>
                <div class="col-md-6 contact-form-right">
                    <div class="contact-form-top">
                        <h3>Register Yourself</h3>
                    </div>
                    <div class="agileinfo-contact-form-grid">
                        <form method="post" autocomplete="off" name="signup" onsubmit="return checkpass();">
                            <input type="text" name="fname" placeholder="Full Name" required="true" autocomplete="off" pattern="[a-zA-Z\s]+" title="Full Name should only contain letters and spaces">
                            <input type="email" name="email" placeholder="E-mail" required="true" autocomplete="off">
                            <input type="text" name="mobno" placeholder="Mobile Number" required="true" maxlength="10" pattern="\d{10}" title="Mobile Number should be exactly 10 digits" autocomplete="off">
                            <input type="password" name="password" placeholder="Password" required="true" id="password1" autocomplete="off">
                            <br>
                            <input type="password" name="confirmpassword" placeholder="Confirm Password" required="true" id="password2" autocomplete="off">
                            <br>
                            <div class="tp">
                                <button class="btn1" name="signup">Register NOW</button>
                            </div>
                        </form>
                    </div>
                </div>
                <br>
                <div class="col-md-6 contact-form-right">
                    <div class="forgot">
                        <a href="login.php">Already have an account!!!</a>
                    </div>
                </div>
                <div class="clearfix"> </div>
            </div>
        </div>
    </div>
    <!-- //contact -->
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
    <script src="js/move-top.js"></script>
    <script src="js/easing.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $().UItoTop({ easingType: 'easeOutQuart' });
        });
    </script>
    <script src="js/modernizr.custom.js"></script>
</body>  
</html>
