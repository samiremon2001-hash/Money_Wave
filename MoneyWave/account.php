<?php
session_start();


if (!isset($_SESSION["user_phone"])) {
    header("Location: login.php");
    exit;
}

$loggedInUserPhone = $_SESSION["user_phone"];

include 'includes/dbconnect.php';


$first_name = "";
$last_name = ""; 


$query = "SELECT firstname FROM user WHERE phone = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $loggedInUserPhone);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Error fetching user's first name: " . $conn->error);
}

if ($result->num_rows == 1) {
    $user_data = $result->fetch_assoc();
    $first_name = $user_data["firstname"];
}


$query = "SELECT lastname FROM user WHERE phone = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $loggedInUserPhone);
$stmt->execute();
$result = $stmt->get_result();
if (!$result) {
    die("Error fetching user's last name: " . $conn->error);
}

if ($result->num_rows == 1) {
    $user_data = $result->fetch_assoc();
    $last_name = $user_data["lastname"];
}


$query = "SELECT * FROM notifications WHERE receiver_phone = ? ORDER BY timestamp DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $loggedInUserPhone);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Error fetching user notifications: " . $conn->error);
}


$queryUnread = "SELECT COUNT(*) as unread_count FROM notifications WHERE receiver_phone = ? AND read_status = 0";
$stmtUnread = $conn->prepare($queryUnread);
$stmtUnread->bind_param("s", $loggedInUserPhone);
$stmtUnread->execute();
$resultUnread = $stmtUnread->get_result();
$unreadCount = 0;

if ($resultUnread) {
    $rowUnread = $resultUnread->fetch_assoc();
    $unreadCount = $rowUnread["unread_count"];
}

if (isset($_POST["notification_id"])) {
    $notificationId = $_POST["notification_id"];
    
    
    $update_read_status_sql = "UPDATE notifications SET read_status = 1 WHERE id = ? AND receiver_phone = ?";
    $stmt = $conn->prepare($update_read_status_sql);
    $stmt->bind_param("is", $notificationId, $loggedInUserPhone);
    $stmt->execute();
    
    if (!$stmt) {
        die("Error updating read status: " . $conn->error);
    }


    $unreadCount--;
    

    header("Location: account.php");
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/account.css">


</head>
<body>
    <nav class="navbar navbar-expand-md navbar-light bg-light">
        <a class="navbar-brand" href="#">MoneyWave</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                
                <li class="nav-item"><a class="nav-link" href="history.php">History</a></li>
               
                <li class="nav-item notification-dropdown">
                    <a class="nav-link" href="#">
                        Notifications 
                        <span class="notification-badge"><?php echo $unreadCount; ?></span>
                    </a>
                    <div class="notification-list">
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <div class="notification-item <?php echo $row["read_status"] ? 'read' : 'unread'; ?>">
                               
                                <h5>You received <?php echo $row["amount"]; ?> from <?php echo $row["sender_phone"]; ?></h5>
                                <?php if (isset($row["message"])) { ?>
                                    <p><?php echo $row["message"]; ?></p>
                                <?php } ?>
                                <div class="notification-time">
                                    <?php 
                                        $timestamp = strtotime($row["timestamp"]);
                                        echo date('M d, Y H:i', $timestamp);
                                    ?>
                                </div>
                                <?php if (!$row["read_status"]) { ?>
                                    <form method="post">
                                        <input type="hidden" name="notification_id" value="<?php echo $row["id"]; ?>">
                                        <button type="submit" class="mark-as-read-button">Mark as Read</button>
                                    </form>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                </li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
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

    <main class="container mt-5">
        <h2 class="account-title,"style="color:white;">Welcome to your Account</h2>
        <div class="user-box">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Hello,</strong> <?php echo $first_name." ".$last_name ; ?></p>
                   
                    <p><strong>Phone Number:</strong> <?php echo $_SESSION["user_phone"]; ?></p>
                </div>
                <div class="col-md-6 text-center">
                    <div class="qr-code">
                        <?php
                     
                        $qrData = $_SESSION["user_phone"];
                        echo '<img src="https://api.qrserver.com/v1/create-qr-code/?data=' . $qrData . '&amp;size=100x100" alt="QR Code">';
                        ?>
                    </div>
                </div>
            </div>
            
            <a href="#" class="btn btn-primary btn-block btn-check-balance" id="opencheckbalanceModal">Check Balance</a>

        </div>

        <div class="row text-center">
            <div class="col-md-3">
                <div class="action-box">
                    <a href="#" id="openSendMoneyModal">
                        <img src="Assets/sendmoney.jpg" width="180" alt="Send Money">
                    </a>
                    <div class="text-below">
                        <a href="#">Send Money</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="action-box">
                    <a href="#" id="openCashInModal">
                        <img src="Assets/cashin.jpg" width="180" height="180" alt="Cash In">
                    </a>
                    <div class="text-below">
                        <a href="#">Cash in</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="action-box">
                    <a href="http://localhost/MoneyWave/paybill.php">
                        <img src="Assets/bill.png" width="180" height="180" alt="Pay Bill">
                    </a>
                    <div class="text-below">
                        <a href="#">Pay Bill</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="action-box">
                    <a href="#" id="openMobileRechargeModal">
                        <img src="Assets/mobilerecharge.jpg" width="180" height="180" alt="Mobile Recharge">
                    </a>
                    <div class="text-below">
                        <a href="#">Mobile Recharge</a>
                    </div>
                </div>
                <br>

            </div>
            <div class="col-md-3">
                <div class="action-box">
                    <a href="#" id="openeducationfeeModal">
                        <img src="Assets/education.jpg" width="180" height="180" alt="Education Fee">
                    </a>
                    <div class="text-below">
                        <a href="#">Education Fee</a>
                    </div>
                </div>
            </div>
 
            <div class="col-md-3">
                <div class="action-box">
                    <a href="http://localhost/MoneyWave/currency.php">
                        <img src="Assets/currency.jpg" width="180" height="180" alt="Currency Converter">
                    </a>
                    <div class="text-below">
                        <a href="#">Currency Converter</a>
                    </div>
                </div>
            </div>
    </main>


    <div class="modal fade" id="sendMoneyModal" tabindex="-1" role="dialog" aria-labelledby="sendMoneyModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sendMoneyModalLabel">Send Money</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <iframe src="" class="loaded"></iframe> 
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="cashInModal" tabindex="-1" role="dialog" aria-labelledby="cashInModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cashInModalLabel">Cash In</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <iframe src="" class="loaded"></iframe> 
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="mobileRechargeModal" tabindex="-1" role="dialog" aria-labelledby="mobileRechargeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mobileRechargeModalLabel">Mobile Recharge</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <iframe src="" class="loaded"></iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="checkbalance" tabindex="-1" role="dialog" aria-labelledby="checkbalanceModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="checkbalanceLabel">Check Balance</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <iframe src="" class="loaded"></iframe> 
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="educationfeeModal" tabindex="-1" role="dialog" aria-labelledby="educationfeeLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="educationfeeLabel">Education Fee</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <iframe src="" class="loaded"></iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
     
        function openModal(modalId, contentUrl) {
            
            $(modalId + ' iframe').attr('src', contentUrl);
            $(modalId).modal('show'); 
        }

        
        $('.modal-body iframe').on('load', function() {
            $(this).addClass('loaded');
        });

     
        $('#openSendMoneyModal').click(function (e) {
            e.preventDefault(); 
            openModal('#sendMoneyModal', 'http://localhost/MoneyWave/sendmoney.php');
        });

        $('#openCashInModal').click(function (e) {
            e.preventDefault(); 
            openModal('#cashInModal', 'http://localhost/MoneyWave/cashin.php');
        });

        $('#openMobileRechargeModal').click(function (e) {
            e.preventDefault(); 
            openModal('#mobileRechargeModal', 'http://localhost/MoneyWave/mobilerecharge.php');
        });
        $('#opencheckbalanceModal').click(function (e) {
        e.preventDefault(); 
        openModal('#checkbalance', 'http://localhost/MoneyWave/checkbalance.php');
        });
        $('#openeducationfeeModal').click(function (e) {
            e.preventDefault(); 
            openModal('#educationfeeModal', 'http://localhost/MoneyWave/education_fee.php');
        });


    </script>
</body>
</html>