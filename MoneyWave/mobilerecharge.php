<?php
session_start();

if (!isset($_SESSION["user_phone"]) || !isset($_SESSION["user_password"])) {
    header("Location: login.php");
    exit;
}

$user_phone = $_SESSION["user_phone"];
$user_password = $_SESSION["user_password"]; 

include 'includes/dbconnect.php';

$query = "SELECT * FROM account WHERE phone='$user_phone'";
$result = $conn->query($query);

$balance = "N/A"; 
if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $balance = $row["balance"];
}

$recharge_success = $recharge_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rechargeAmount = $_POST["rechargeAmount"];
    $rechargePassword = $_POST["rechargePassword"]; 
    

    if ($rechargeAmount <= 0) {
        $recharge_error = "Recharge amount must be greater than 0 taka.";
    } elseif ($rechargeAmount > 10000) {
        $recharge_error = "Recharge amount cannot exceed 10,000 taka.";
    } else {
    
        if ($rechargePassword === $user_password) {
            if ($balance >= $rechargeAmount) {
                $newBalance = $balance - $rechargeAmount;
                
                $updateQuery = "UPDATE account SET balance = $newBalance WHERE phone = '$user_phone'";
                if ($conn->query($updateQuery) === TRUE) {
                    $balance = $newBalance;
                    
                    $transactionType = "Mobile Recharge";
                    $transactionFrom = $user_phone;
                    $transactionTo = $_POST["rechargePhoneNumber"];
                    $transactionAmount = $rechargeAmount;

                    $insertTransactionQuery = "INSERT INTO history (transaction_type, transaction_from, transaction_to, amount) 
                                              VALUES ('$transactionType', '$transactionFrom', '$transactionTo', '$transactionAmount')";

                    if ($conn->query($insertTransactionQuery) !== TRUE) {
                        $recharge_error = "Error inserting transaction record: " . $conn->error;
                    } else {
                        $recharge_success = "Mobile recharge successful!";
                    }

                } else {
                    $recharge_error = "Error updating balance: " . $conn->error;
                }
            } else {
                $recharge_error = "Insufficient balance for recharge.";
            }
        } else {
            $recharge_error = "Invalid Password";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoneyWave - Mobile Recharge</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/mobilerecharge.css">

</head>
<body>

    <main class="container">
        <h2 class="lgn">Mobile Recharge</h2>
        <form action="mobilerecharge.php" method="post">
            <div class="form-group">
                <label for="operatorSelect">Select Operator:</label>
                <select class="form-control" id="operatorSelect" name="operatorSelect" onchange="togglePhoneNumberInput()">
                    <option value="">Select Operator</option>
                    <option value="airtel">Airtel</option>
                    <option value="robi">Robi</option>
                    <option value="banglalink">Banglalink</option>
                    <option value="skitto">Skitto</option>
                    <option value="teletalk">Teletalk</option>
                    <option value="grameenphone">Grameenphone</option>
                </select>
            </div>
            <div class="form-group" id="phoneNumberGroup" style="display: none;">
                <label for="rechargePhoneNumber">Phone Number:</label>
                <input type="text" class="form-control" id="rechargePhoneNumber" name="rechargePhoneNumber" required>
            </div>
            <div class="form-group">
                <label for="rechargeAmount">Recharge Amount:</label>
                <input type="number" class="form-control" id="rechargeAmount" name="rechargeAmount" required>
            </div>
            <div class="form-group">
                <label for="rechargePassword"> Your Password:</label>
                <input type="password" class="form-control" id="rechargePassword" name="rechargePassword" required>
            </div>
            <button type="submit" class="btn btn-primary">Recharge</button>
        </form>

        <?php
        if (!empty($recharge_success)) {
            echo "<p class='message text-success'>$recharge_success</p>";
        } elseif (!empty($recharge_error)) {
            echo "<p class='message text-danger'>$recharge_error</p>";
        }
        ?>

     
    </main>

    <script>

        function togglePhoneNumberInput() {
            var operatorSelect = document.getElementById("operatorSelect");
            var phoneNumberGroup = document.getElementById("phoneNumberGroup");
            var rechargePhoneNumber = document.getElementById("rechargePhoneNumber");

           
            var selectedOperator = operatorSelect.value;

           
            var operatorPrefixes = {
                "airtel": "+88016",
                "robi": "+88018",
                "banglalink": "+88019",
                "skitto": "+88013",
                "teletalk": "+88015",
                "grameenphone": "+88017"
            };

            
            if (selectedOperator && operatorPrefixes[selectedOperator]) {
                rechargePhoneNumber.value = operatorPrefixes[selectedOperator];
                phoneNumberGroup.style.display = "block";
            } else {
                rechargePhoneNumber.value = "";
                phoneNumberGroup.style.display = "none";
            }
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>