<?php
session_start();

if (!isset($_SESSION["user_phone"]) || !isset($_SESSION["user_password"])) {
    header("Location: login.php");
    exit;
}


include 'includes/dbconnect.php';

$institute_id = $institute_name = $student_name = $student_id = $semester = $month = $amount = "";
$error_message = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $institute_id = mysqli_real_escape_string($conn, $_POST["institute_id"]);
    $institute_name = mysqli_real_escape_string($conn, $_POST["institute_name"]);
    $student_name = mysqli_real_escape_string($conn, $_POST["student_name"]);
    $student_id = mysqli_real_escape_string($conn, $_POST["student_id"]);
    $semester = mysqli_real_escape_string($conn, $_POST["semester"]);
    $month = mysqli_real_escape_string($conn, $_POST["month"]);
    $amount = mysqli_real_escape_string($conn, $_POST["amount"]);
    $user_password = $_SESSION["user_password"];
    $entered_password = $_POST["password"];
    

    if (empty($institute_id)) {
        $error_message = "Please fill in all fields.";
    } elseif ($entered_password != $user_password) {
        $error_message = "Invalid password";
    } elseif ($amount <= 0) {
        $error_message = "Invalid Amount";
    } else {
        
        $check_merchant_sql = "SELECT * FROM merchant_bill WHERE merchant_id='$institute_id' AND billtype='education_bills'";
        $merchant_result = $conn->query($check_merchant_sql);

        if ($merchant_result->num_rows == 0) {
            $error_message = "Institute ID not found";
        } else {
           
            $company_name_query = "SELECT company_name FROM merchant_bill WHERE merchant_id='$institute_id'";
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
                                                      VALUES ('Education Bill', '$transactionFrom', '$transactionTo', '$transactionAmount')";

                            if ($conn->query($insertTransactionQuery) === TRUE) {
                               
                                $insertEducationfeeQuery = "INSERT INTO education_fee (institute_id, institute_name, student_id, student_name, semester, month, amount) 
                                                           VALUES ('$institute_id', '$institute_name', '$student_id', '$student_name', '$semester', '$month', '$amount')";

                                if ($conn->query($insertEducationfeeQuery) === TRUE) {
                                    
                                    $updateTotalReceivedAmountQuery = "UPDATE merchant_bill SET total_received_amount = total_received_amount + '$amount' WHERE merchant_id='$institute_id' AND billtype='education_bills'";
                                    
                                    if ($conn->query($updateTotalReceivedAmountQuery) === TRUE) {
                                        echo "Education bill payment recorded successfully.";
                                    } else {
                                        $error_message = "Error updating total_received_amount: " . $conn->error;
                                    }
                                } else {
                                    $error_message = "Error inserting education fee payment record: " . $conn->error;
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
                } else {
                    $error_message = "User balance not found.";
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
    <title>Education Fee Payment</title>
    <link rel="stylesheet" href="styles/education_fee.css">

       

</head>
<body>
    <h1>Education Fee </h1>
    <?php if (!empty($error_message)) { ?>
        <p style="color: red;"><?php echo $error_message; ?></p>
    <?php } ?>
    <form action="education_fee.php" method="POST">
        <label for="institute_id">Institute ID:</label>
        <input type="text" id="institute_id" name="institute_id" value="<?php echo htmlspecialchars($institute_id); ?>" required><br><br>

        <label for="institute_name">Institute Name:</label>
        <input type="text" id="institute_name" name="institute_name" value="<?php echo htmlspecialchars($institute_name); ?>" ><br><br>

        <label for="student_name">Student Name:</label>
        <input type="text" id="student_name" name="student_name" value="<?php echo htmlspecialchars($student_name); ?>" required><br><br>

        <label for="student_id">Student ID:</label>
        <input type="text" id="student_id" name="student_id" value="<?php echo htmlspecialchars($student_id); ?>" required><br><br>

        <label for="semester">Semester:</label>
        <input type="text" id="semester" name="semester" value="<?php echo htmlspecialchars($semester); ?>" ><br><br>

        
        <label for="month">Month:</label>
        <input type="text" id="month" name="month" value="<?php echo htmlspecialchars($month); ?>" ><br><br>
        <label for="amount">Amount:</label>
        <input type="text" id="amount" name="amount" value="<?php echo htmlspecialchars($amount); ?>" required ><br><br>


        <label for="password">Your Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <button type="submit">Pay Bill</button>
    </form>
</body>
</html>

