<?php
session_start();

if (!isset($_SESSION["user_phone"]) || !isset($_SESSION["user_password"])) {
    header("Location: login.php");
    exit;
}

$loggedInUserPhone = $_SESSION["user_phone"];

include 'includes/dbconnect.php';

$transaction_success = false;
$transaction_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sender_phone = $_POST["sender_phone"];
    $sender_password = $_POST["sender_password"];
    $receiver_phone = $_POST["receiver_phone"];
    $amount = $_POST["amount"];

    if ($amount <= 0) {
        $transaction_error = "Invalid amount. Please enter a valid amount to send.";
    } elseif ($amount > 25000) {
        $transaction_error = "You cannot send more than 25,000 taka.";
    } else {
        $conn = new mysqli($servername, $username_db, $password_db, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $validate_sender_sql = "SELECT * FROM account WHERE phone='$sender_phone' AND password='$sender_password'";
        $sender_result = $conn->query($validate_sender_sql);

        if ($sender_result->num_rows == 1) {
            $sender_row = $sender_result->fetch_assoc();
            $sender_balance = $sender_row["balance"];

            if ($sender_phone !== $receiver_phone) {
                if ($sender_balance >= $amount) {
                   
                    $new_sender_balance = $sender_balance - $amount;
                    $update_sender_balance_sql = "UPDATE account SET balance='$new_sender_balance' WHERE phone='$sender_phone'";
                    $conn->query($update_sender_balance_sql);

                    $validate_receiver_sql = "SELECT * FROM account WHERE phone='$receiver_phone'";
                    $receiver_result = $conn->query($validate_receiver_sql);

                    if ($receiver_result->num_rows == 1) {
                        $receiver_row = $receiver_result->fetch_assoc();
                        $receiver_balance = $receiver_row["balance"];
                        $new_receiver_balance = $receiver_balance + $amount;
                        $update_receiver_balance_sql = "UPDATE account SET balance='$new_receiver_balance' WHERE phone='$receiver_phone'";
                        $conn->query($update_receiver_balance_sql);

                     
                        $transaction_type = "Send Money";
                        $transaction_from = $loggedInUserPhone;
                        $transaction_to = $receiver_phone;
                        $insert_history_sql = "INSERT INTO history (transaction_type, transaction_from, transaction_to, amount) VALUES ('$transaction_type', '$transaction_from', '$transaction_to', $amount)";
                        $conn->query($insert_history_sql);

                        
                        $notification_sender = $loggedInUserPhone;
                        $notification_receiver = $receiver_phone;
                        $notification_amount = $amount;
                        $insert_notification_sql = "INSERT INTO notifications (sender_phone, receiver_phone, amount) VALUES ('$notification_sender', '$notification_receiver', '$notification_amount')";
                        $conn->query($insert_notification_sql);

                        $transaction_success = true;
                    } else {
                        $transaction_error = "Receiver's phone number not found.";
                    }
                } else {
                    $transaction_error = "Insufficient balance.";
                }
            } else {
                $transaction_error = "You can't send money to your own account.";
            }
        } else {
            $transaction_error = "Invalid password.";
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
    <title>Send Money</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/sendmoney.css">
    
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
      

        <form action="sendmoney.php" method="post">
            <label for="sender_phone">Your Phone Number:</label>
            <input type="text" name="sender_phone" value="<?php echo $loggedInUserPhone; ?>" required readonly>

            <label for="receiver_phone">Receiver's Phone Number:</label>
            <input type="text" name="receiver_phone" required>

            <label for="amount">Amount:</label>
            <input type="number" name="amount" required>
            <label for="sender_password">Your Password:</label>
            <input type="password" name="sender_password" required>

            <button type="button" class="long-press-button" id="sendMoneyButton" onmousedown="startSending()" onmouseup="stopSending()">Tap and Hold For Send Money</button>
           
        </form>
        
        <?php
            if ($transaction_success) {
                echo "<div class='message text-success'>Money sent successfully!</div>";
            } elseif (!empty($transaction_error)) {
                echo "<div class='message text-danger'>$transaction_error</div>";
            }
        ?>
    </main>
    <script>
        var longPressTimer;

        function startSending() {
           
            longPressTimer = setTimeout(sendMoney, 1000); 
            
            document.getElementById("sendMoneyButton").classList.add("animated");
        }

        function stopSending() {
            
            clearTimeout(longPressTimer);
            /
            document.getElementById("sendMoneyButton").classList.remove("animated");
        }

        function sendMoney() {
            
            document.getElementById("sendMoneyButton").disabled = true; 
            document.forms[0].submit(); 
        }
    </script>








    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>


