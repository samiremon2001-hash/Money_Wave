<?php
session_start();
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit();
}

include 'includes/dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST["issue_solved"] as $id => $value) {
       
        $updateQuery = "UPDATE support_messages SET issue_solved = '$value' WHERE id = '$id'";
        $conn->query($updateQuery);

     
        if ($value == 1) {
          
            $fetchUserPhoneQuery = "SELECT user_phone FROM support_messages WHERE id = '$id'";
            $userPhoneResult = $conn->query($fetchUserPhoneQuery);
            $userPhoneRow = $userPhoneResult->fetch_assoc();
            $userPhone = $userPhoneRow["user_phone"];

            $notificationMessage = "Issue of Account No: $userPhone has been solved by the admin.";
            $insertNotificationQuery = "INSERT INTO admin_notifications (message, user_phone) VALUES ('$notificationMessage', '$userPhone')";
            $conn->query($insertNotificationQuery);
        }
        if ($value == 0) {
           
            $fetchUserPhoneQuery = "SELECT user_phone FROM support_messages WHERE id = '$id'";
            $userPhoneResult = $conn->query($fetchUserPhoneQuery);
            $userPhoneRow = $userPhoneResult->fetch_assoc();
            $userPhone = $userPhoneRow["user_phone"];

          
            $notificationMessage = "Issue of Account No: $userPhone has  not been solved by the admin.";
            $insertNotificationQuery = "INSERT INTO admin_notifications (message, user_phone) VALUES ('$notificationMessage', '$userPhone')";
            $conn->query($insertNotificationQuery);
        }
    }
}


$query = "SELECT id, user_name, user_email, user_phone, message, issue_solved, timestamp FROM support_messages";
$result = $conn->query($query);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Support Page</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/admin_support.css">
  
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-light">
        <a class="navbar-brand" href="#">Admin Dashboard</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <a class="navbar-brand" href="#">MoneyWave</a>
                
                <li class="nav-item"><a class="nav-link" href="http://localhost/MoneyWave/admin_dashboard.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="http://localhost/MoneyWave/adminlogout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
    <div class="container">
        <h1 class="mb-4">Support Messages</h1>
        <form action="admin_supports.php" method="post">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Resolved</th>
                        <th>Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row["id"]; ?></td>
                            <td><?php echo $row["user_name"]; ?></td>
                            <td><?php echo $row["user_email"]; ?></td>
                            <td><?php echo $row["user_phone"]; ?></td>
                            <td><?php echo substr($row["message"], 0, 100); ?></td>
                            <td>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="issue_solved[<?php echo $row['id']; ?>]" value="1">
                                    <label class="form-check-label">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="issue_solved[<?php echo $row['id']; ?>]" value="0">
                                    <label class="form-check-label">No</label>
                                </div>
                            </td>
                            <td><?php echo $row["timestamp"]; ?></td>
                            <td>
                                <!-- <button type="submit" class="btn btn-primary">Submit</button> -->
                                <button type="submit" class="btn btn-outline-primary">Submit</button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
