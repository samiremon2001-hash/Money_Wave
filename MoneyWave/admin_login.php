<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_username = $_POST["username"];
    $entered_password = $_POST["password"];

    include 'includes/dbconnect.php';

    $query = "SELECT id, password FROM admin_users WHERE username='$entered_username'";
    $result = $conn->query($query);

    
    if ($result->num_rows == 1) {
        $user_data = $result->fetch_assoc();
        if ($entered_password == $user_data["password"]) {
            $_SESSION["admin_logged_in"] = true;
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $login_error = "Invalid password.";
        }
    } else {
        $login_error = "Admin user not found.";
    }

   
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/admin_login.css">
</head>
<body>
<nav class="navbar navbar-expand-md navbar-light">
        <a class="navbar-brand" href="#">Admin </a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <a class="navbar-brand" href="#">MoneyWave</a>
                <li class="nav-item"><a class="nav-link" href="http://localhost/MoneyWave/login.php">Home</a></li>
            </ul>
        </div>
    </nav>
    <div class="container">
        <h1>Admin Login</h1>
        <form action="admin_login.php" method="post">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <?php if(isset($login_error)) { ?>
                <p class="error-message"><?php echo $login_error; ?></p>
            <?php } ?>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
