<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = $_POST["Phone"];
    $firstname = $_POST["Firstname"];
    $lastname = $_POST["Lastname"];
    $nid = $_POST["Nid"];
    $email = $_POST["Email"];
    $sex = $_POST["Sex"];
    $dob = $_POST["Dob"];
    $password = $_POST["Password"];
    $confirmPassword = $_POST["ConfirmPassword"]; 

    include 'includes/dbconnect.php';

    $today = new DateTime();
    $birthdate = new DateTime($dob);
    $age = $today->diff($birthdate)->y;

    if ($age < 18) {
        echo "Error: You must be at least 18 years old to sign up.";
    } elseif (strlen($password) < 8 || strlen($password) > 32) {
        echo "Error: Password must be between 8 and 32 characters in length.";
    } elseif ($password !== $confirmPassword) { 
        echo "Error: Password and Confirm Password do not match.";
    


        $email_query = "SELECT * FROM user WHERE email = '$email'";
        $email_result = $conn->query($email_query);

        $nid_query = "SELECT * FROM user WHERE nid = '$nid'";
        $nid_result = $conn->query($nid_query);

        $phone_query = "SELECT * FROM user WHERE phone = '$phone'";
        $phone_result = $conn->query($phone_query);

        if ($email_result->num_rows > 0) {
            echo "Error: Email already exists. Please use a different one.";
        } elseif ($nid_result->num_rows > 0) {
            echo "Error: NID already exists. Please use a different one.";
        } elseif ($phone_result->num_rows > 0) {
            echo "Error: Phone number already exists. Please use a different one.";
        } else {
    
            $insert_user_sql = "INSERT INTO user (phone, firstname, lastname, nid, email, sex, dob, password) VALUES ('$phone', '$firstname', '$lastname', '$nid', '$email', '$sex', '$dob', '$password')";
            if ($conn->query($insert_user_sql) === TRUE) {
                $default_balance = 0;
                $insert_account_sql = "INSERT INTO account (phone, password, balance) VALUES ('$phone', '$password', '$default_balance')";
                if ($conn->query($insert_account_sql) === TRUE) {
                    header("Location: login.php");
                    exit;
                } else {
                    echo "Error inserting account info: " . $conn->error;
                }
            } else {
                echo "Error inserting user info: " . $conn->error;
            }
        }
        $conn->close();
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SignUp Page</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/signup.css">
 

     
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-light bg-light">
        <a class="navbar-brand" href="http://localhost/MoneyWave/admin_login.php">MoneyWave</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="http://localhost/Moneywave/login.php">Login</a></li> 
            <li class="nav-item"><a class="nav-link" href="http://localhost/Moneywave/supports.php">Support</a></li>  
            <li class="nav-item"><a class="nav-link" href="http://localhost/Moneywave/about.php">About Us</a></li>
                <li class="nav-item"><span id="local-time" class="nav-link"></span></li>
            </ul>
        </div>
    </nav>
    <script>
        function updateLocalTime() {
            const now = new Date();
            const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', hour12: false };
            const localTime = now.toLocaleString('en-US', options);
            document.getElementById('local-time').textContent = localTime;
        }
        updateLocalTime();
        setInterval(updateLocalTime, 1000); 
    </script>
    <div class="container">
        <div class="content">
            <div style="flex: 1;">
                <h2 style="font-weight: bold; color: #000000;">Welcome to MoneyWave</h2>
                <p style="font-weight: bold; color: #000000;">Your financial solution for easy transactions.</p>
                <h2 style="color: #000000;">Request for your Money Transaction service</h2>
            </div>
            <form action="signup.php" method="post" style="flex: 1;">
                <div class="form-group">
                    <input type="text" class="form-control" name="Firstname" placeholder="First Name" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="Lastname" placeholder="Last Name" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="Nid" placeholder="NID" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="Email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="Phone" placeholder="Phone" required>
                </div>
                <div class="form-group">
                    <select class="form-control" name="Sex" required>
                        <option value="" disabled selected>Sex</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Not Specified">Not Specified</option>
                    </select>
                </div>
                <div class="form-group">
                    <input type="date" class="form-control" name="Dob" placeholder="Date of Birth" required>
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" name="Password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" name="ConfirmPassword" id="confirm-password" placeholder="Confirm Password" required>
                </div>

                <div class="text-center">
                    <button class="submit-button" type="submit">Sign Up</button>
                </div>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
