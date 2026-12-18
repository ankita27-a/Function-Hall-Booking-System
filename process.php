<?php
function validate_card($card_number, $expiry_date, $cvv) {
    $current_year = date("Y");
    $current_month = date("m");

    $expiry_parts = explode("-", $expiry_date);
    $expiry_year = $expiry_parts[0];
    $expiry_month = $expiry_parts[1];

    if (!is_numeric($card_number) || strlen($card_number) != 16) {
        return false;
    }
    if ($expiry_year < $current_year || ($expiry_year == $current_year && $expiry_month < $current_month)) {
        return false;
    }
    if (!is_numeric($cvv) || strlen($cvv) != 3) {
        return false;
    }
    return true;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $card_number = $_POST["card_number"];
    $expiry_date = $_POST["expiry_date"];
    $cvv = $_POST["cvv"];

    echo '<style>
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: #f9f9f9;
        }
        .payment-header h1 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 20px;
        }
        .success-message, .error-message {
            text-align: center;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }
        .success-message {
            border: 2px solid #4caf50;
            color: #4caf50;
        }
        .error-message {
            border: 2px solid #f44336;
            color: #f44336;
        }
        button {
            padding: 10px 20px;
            font-size: 1rem;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #0056b3;
        }
        button:focus {
            outline: 2px solid #0056b3;
        }
    </style>';

  
    echo "<div class='container'>";
    echo "<div class='payment-header'>";
    echo "<h1>Payment Gateway</h1>";

    if (validate_card($card_number, $expiry_date, $cvv)) {
        // Connect to the database
        $servername = "localhost";
        $username = "root"; // Replace with your database username
        $password = ""; // Replace with your database password
        $dbname = "obbs";

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $expiry_parts = explode("-", $expiry_date);
        $expiry_year = $expiry_parts[0];
        $expiry_month = $expiry_parts[1];

        // Insert payment details into the database
        $stmt = $conn->prepare("INSERT INTO payments (name, card_number, expiry_month, expiry_year, cvv) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $card_number, $expiry_month, $expiry_year, $cvv);

        if ($stmt->execute()) {
            // Masking card number
            $masked_card_number = str_repeat("*", 12) . substr($card_number, -4);

            echo "<div class='success-message'>";
            echo "<h1>Payment Successful!</h1>";
            echo "<p>Name on Card: $name</p>";
            echo "<p>Card Number: $masked_card_number</p>";
            echo "<button onclick=\"window.location.href='index.php';\">OK</button>";
                 
            echo "</div>";
        } else {
            echo "<div class='error-message'>";
            echo "<h1>Payment Failed!</h1>";
            echo "<p>Failed to store payment details. Please try again.</p>";
            echo "<button onclick=\"window.location.href='index.php';\">OK</button>";
                              echo "</div>";
        }

        $stmt->close();
        $conn->close();
    } else {
        echo "<div class='error-message'>";
        echo "<h1>Payment Failed!</h1>";
        echo "<p>Invalid card details. Please try again.</p>";
        echo "<button onclick=\"window.location.href='index.php';\">OK</button>";
                echo "</div>";
    }
    echo "</div>";
    echo "</div>";
       
} else {
    echo "<h1>Invalid Request</h1>";
}
?>
