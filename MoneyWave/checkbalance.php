<?php
session_start();


if (!isset($_SESSION["user_phone"]) || !isset($_SESSION["user_password"])) {
    header("Location: login.php");
    exit;
}

$user_phone = $_SESSION["user_phone"];

include 'includes/dbconnect.php';

$query = "SELECT balance FROM account WHERE phone='$user_phone'";
$result = $conn->query($query);

$balance = "N/A"; 
if ($result->num_rows ==1) {
    $row = $result->fetch_assoc();
    $balance = $row["balance"];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Check Balance</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/checkbalance.css">

  

</head>
<body>


    <main>
        <div class="container">
            <h2>Your Balance</h2>
            <p class="balance-display">&#2547; <?php echo $balance; ?></p>
            <p class="timestamp">Last updated: <span id="local-time"></span></p>
        </div>
    </main>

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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha2/js/bootstrap.min.js"></script>
</body>
</html>
