<?php
session_start();

if (!isset($_SESSION["user_phone"]) || !isset($_SESSION["user_password"])) {
    header("Location: login.php");
    exit;
}

include 'includes/dbconnect.php';

$transaction_success = false;
$transaction_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_phone = $_SESSION["user_phone"];
    $user_password = $_SESSION["user_password"]; 
    $amount = $_POST["amount"];
    $entered_password = $_POST["password"]; 

  
    if ($entered_password != $user_password) {
        $transaction_error = "Invalid password";
    } elseif ($amount <= 0) {
        $transaction_error = "Invalid amount. Please enter a valid amount to cash in.";
    } elseif ($amount > 25000) {
        $transaction_error = "You cannot cash in more than 25,000 taka.";
    } else {
        $conn = new mysqli($servername, $username_db, $password_db, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

 
        $update_balance_sql = "UPDATE account SET balance=balance + $amount WHERE phone='$user_phone'";
        if ($conn->query($update_balance_sql)) {
            $transaction_success = true;


            $transactionType = "Cash In";
            $transactionFrom = 'MoneyWave Bank';
            $transactionTo = $user_phone;
            $transactionAmount = $amount;

            $insertTransactionQuery = "INSERT INTO history (transaction_type, transaction_from, transaction_to, amount) 
                                      VALUES ('$transactionType', '$transactionFrom', '$transactionTo', '$transactionAmount')";
            if ($conn->query($insertTransactionQuery) !== TRUE) {
                echo "Error inserting transaction record: " . $conn->error;
            }
        } else {
            $transaction_error = "Error updating balance: " . $conn->error;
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
    <title>Cash In</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/cashin.css">
    

</head>
<body>
    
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

    <main class="container">
        <h2 class="lgn">Cash In</h2>
        <form action="cashin.php" method="post">
            <div class="form-group">
                <label for="amount">Amount:</label>
                <input type="number" class="form-control" id="amount" name="amount" required>
                <label for="password"> Your Password:</label>
                    <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Request for Cash</button>
        </form>
          
        <?php
            if ($transaction_success) {
                echo "<div class='message text-success'>Cash In successfully!</div>";
            } elseif (!empty($transaction_error)) {
                echo "<div class='message text-danger'>$transaction_error</div>";
            }
        ?>
    </main>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
