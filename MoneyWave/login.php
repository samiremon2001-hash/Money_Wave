<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = $_POST["Phone"];
    $password = $_POST["Password"];

    include 'includes/dbconnect.php';

    $query = "SELECT * FROM user WHERE phone='$phone' AND password='$password'";
    $result = $conn->query($query);
    if ($result->num_rows == 1) {
       
        $user_data = $result->fetch_assoc();
        $_SESSION["user_phone"] = $user_data["phone"];
        $_SESSION["user_password"] = $user_data["password"];
        header("Location: account.php");
        exit();
    } else {
        echo "Invalid login information. Try Again";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Page</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/login.css">
  
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-light bg-light">
        <a class="navbar-brand" href="http://localhost/MoneyWave/admin_login.php">MoneyWave</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
               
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
            <img src="assets/mw.jpg" alt="MoneyWave Logo" class="logo">
            <div class="form-container">
                <div class="centered-text">
                    <h1 class="welcome" style="color:white">Welcome to MoneyWave</h1>
                    <p class="slogan" style="color:white">Your financial solution for easy transactions.</p>
                </div>
                <form action="login.php" method="post" style="width: 100%;">
                    <div class="form-group">
                        <label for="phone" style="color:white">Phone No:</label>
                        <input type="text" class="form-control" id="phone" name="Phone" placeholder="Enter your Phone No.">
                    </div>
                    <div class="form-group">
                        <label for="password" style="color:white">Password:</label>
                        <input type="password" class="form-control" id="password" name="Password" placeholder="Enter your Password">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                </form>
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="http://localhost/MoneyWave/signup.php">Sign Up</a></p>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

