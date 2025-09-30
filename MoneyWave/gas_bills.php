<?php
session_start();


if (!isset($_SESSION["user_phone"]) || !isset($_SESSION["user_password"])) {
    header("Location: login.php");
    exit;
}

include 'includes/dbconnect.php';

$conn = new mysqli($servername, $username_db, $password_db, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$merchant_id = $amount = $month = "";
$error_message = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
   
    $merchant_id = mysqli_real_escape_string($conn, $_POST["merchant_id"]);
    $amount = mysqli_real_escape_string($conn, $_POST["amount"]);
    $month = mysqli_real_escape_string($conn, $_POST["month"]);
    $user_password = $_SESSION["user_password"];
    $entered_password = $_POST["password"];

    
    if (empty($merchant_id) || empty($amount) || empty($month)) {
        $error_message = "Please fill in all fields.";
    }elseif ($entered_password != $user_password) {
        $error_message = "Invalid password";
    } elseif ($amount <= 0) {
        $error_message = "Invalid Amount";
   
    } else {
       
        $check_merchant_sql = "SELECT * FROM merchant_bill WHERE merchant_id='$merchant_id' AND billtype='gas_bills'";
        $merchant_result = $conn->query($check_merchant_sql);

        if ($merchant_result->num_rows == 0) {
            $error_message = "Merchant not found";
        } else {
            
            $company_name_query = "SELECT company_name FROM merchant_bill WHERE merchant_id='$merchant_id'";
            $company_name_result = $conn->query($company_name_query);

            if ($company_name_result->num_rows > 0) {
                $company_name_row = $company_name_result->fetch_assoc();
                $company_name = $company_name_row["company_name"];

              
                $user_phone = $_SESSION["user_phone"];
                $user_balance_sql = "SELECT balance FROM account WHERE phone='$user_phone'";
                $user_balance_result = $conn->query($user_balance_sql);

                if ($user_balance_result->num_rows > 0) {
                    $user_row = $user_balance_result->fetch_assoc();
                    $user_balance = $user_row["balance"];

          


if ($user_balance >= $amount) {
    
    $new_user_balance = $user_balance - $amount;
    $update_user_balance_sql = "UPDATE account SET balance='$new_user_balance' WHERE phone='$user_phone'";
    if ($conn->query($update_user_balance_sql) === TRUE) {
       
        $transactionFrom = $user_phone;
        $transactionTo = $company_name; 
        $transactionAmount = $amount;

        $insertTransactionQuery = "INSERT INTO history (transaction_type, transaction_from, transaction_to, amount) 
                                  VALUES ('Gas Bill', '$transactionFrom', '$transactionTo', '$transactionAmount')";

        if ($conn->query($insertTransactionQuery) === TRUE) {
            
            $insertGasBillQuery = "INSERT INTO gas_bills (merchant_id, amount, month) 
                                   VALUES ('$merchant_id', '$amount', '$month')";

            if ($conn->query($insertGasBillQuery) === TRUE) {
              
                $updateTotalReceivedAmountQuery = "UPDATE merchant_bill SET total_received_amount = total_received_amount + '$amount' WHERE merchant_id='$merchant_id' AND billtype='gas_bills'";
                
                if ($conn->query($updateTotalReceivedAmountQuery) === TRUE) {
                    echo "Gas bill payment recorded successfully.";
                } else {
                    $error_message = "Error updating total_received_amount: " . $conn->error;
                }
            } else {
                $error_message = "Error inserting gas bill payment record: " . $conn->error;
            }
        } else {
            $error_message = "Error inserting transaction record: " . $conn->error;
        }
    } else {
        $error_message = "Error updating user's balance: " . $conn->error;
    }
} else {
    $error_message = "Insufficient balance.";
}


                }
            } else {
                $error_message = "Company name not found for the merchant.";
            }
        }
    }
}


$conn->close();
?>





<!DOCTYPE html>
<html>
<head>
    <title>Gas Bill Payment</title>
    <link rel="stylesheet" href="styles/gas_bills.css">
    
    
      

</head>
<body>
    <h1>Gas Bill </h1>
    <?php if (!empty($error_message)) { ?>
        <p style="color: red;"><?php echo $error_message; ?></p>
    <?php } ?>
    <form action="gas_bills.php" method="POST">
        <label for="merchant_id">Merchant ID:</label>
        <input type="text" id="merchant_id" name="merchant_id" value="<?php echo htmlspecialchars($merchant_id); ?>" required><br><br>

        <label for="amount">Amount:</label>
        <input type="text" id="amount" name="amount" value="<?php echo htmlspecialchars($amount); ?>" required><br><br>

        <label for="month">Month:</label>
        <input type="text" id="month" name="month" value="<?php echo htmlspecialchars($month); ?>" required><br><br>
        
        <label for="password"> Your Password:</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn btn-primary">Pay Bill</button>
    </form>
</body>
</html>
