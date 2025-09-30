<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/admin_dashboard.css">
    
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-light">
        <a class="navbar-brand" href="#">Admin Dashboard</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <a class="navbar-brand" href="#">MoneyWave</a>
                <!-- <li class="nav-item"><a class="nav-link" href="http://localhost/MoneyWave/admin_user.php">User Info</a></li>
                <li class="nav-item"><a class="nav-link" href="http://localhost/MoneyWave/admin_merchant.php">Merchant Info</a></li> -->
                <li class="nav-item"><a class="nav-link" href="http://localhost/MoneyWave/adminlogout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="dashboard-box">
                    <h2><a href="http://localhost/MoneyWave/admin_supports.php">Customer Supports</a></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-box">
                    <h2><a href="http://localhost/MoneyWave/admin_user.php">User Info</a></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-box">
                    <h2><a href="http://localhost/MoneyWave/admin_merchant.php">Merchant Info</a></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-box">
                    <h2><a href="http://localhost/MoneyWave/admin_education.php">Education Info</a></h2>
                </div>
            </div>
            <div class="col-md-3">
    
                <div class="dashboard-box">
                    <h2><a href="http://localhost/MoneyWave/admin_issue.php">Resolved Issues</a></h2>
                </div>
            </div>
        </div>
    </div>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
