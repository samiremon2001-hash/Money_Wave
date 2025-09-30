<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_name = $_POST["user_name"];
    $message = $_POST["message"];
    $user_email=$_POST["user_email"];
    $user_phone=$_POST["user_phone"];
    
    include 'includes/dbconnect.php';

    $query = "INSERT INTO support_messages (user_name, user_email, message,user_phone) VALUES ('$user_name', '$user_email', '$message','$user_phone')";

    if ($conn->query($query) === TRUE) {
        $message_status = "Message submitted successfully.";
    } else {
        $message_status = "Error: " . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Support Page - MoneyWave </title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/supports.css">
    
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
    <h1>Contact Us</h1>
    <?php if(isset($message_status)) { ?>
        <div class="alert alert-success"><?php echo $message_status; ?></div>
    <?php } ?>

    <form action="supports.php" method="post">
        <div class="form-group">
            <label for="user_name">Your Name:</label>
            <input type="text" class="form-control" id="user_name" name="user_name" required>
        </div>
        <div class="form-group">
            <label for="user_email">Your Email:</label>
            <input type="email" class="form-control" id="user_email" name="user_email">
        </div>
        <div class="form-group">
            <label for="user_phone">Your Phone Number:</label>
            <input type="text" class="form-control" id="user_phone" name="user_phone">
        </div>
        <div class="form-group">
            <label for="message">Message:</label>
            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
