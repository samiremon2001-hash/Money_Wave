<?php
session_start(); 

include 'includes/dbconnect.php';

$user_phone = $_SESSION["user_phone"];
$search = ""; 


if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $select_history_sql = "SELECT * FROM history 
                            WHERE (transaction_from = '$user_phone' OR transaction_to = '$user_phone')
                            AND (transaction_from LIKE '%$search%' OR transaction_to LIKE '%$search%')
                            ORDER BY timestamp DESC";
} else {
    $select_history_sql = "SELECT * FROM history WHERE transaction_from = '$user_phone' OR transaction_to = '$user_phone' ORDER BY timestamp DESC";
}

$history_result = $conn->query($select_history_sql);


function highlightText($text, $search) {
    return str_ireplace($search, '<span class="highlighted">' . $search . '</span>', $text);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History</title>
    <link rel="stylesheet" href="Styles/history.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/history.css">
 

</head>
<body>
    <nav class="navbar navbar-expand-md navbar-light">
        <a class="navbar-brand" href="#" style="color: black;">MoneyWave</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="http://localhost/MoneyWave/account.php">Home</a></li>
               
                <li class="nav-item">
                <form class="form-inline" method="GET">
                    <input class="form-control mr-sm-2" type="text" placeholder="Search transactions" aria-label="Search" name="search" value="<?php echo $search; ?>">
                    <button class="btn btn-outline-success my-2 my-sm-0" type="submit" style="background-color: #125A66; color: white;">Search</button>
                </form>

                </li>
                <li class="nav-item"><span id="local-time" class="nav-link"></span></li>
            </ul>
        </div>
    </nav>

    <main>
        <div class="container">
            <h2>Transaction History</h2>
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Transaction from</th>
                        <th>Transaction to</th>
                        <th>Transaction Type</th>
                        <th>Amount</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($history_result->num_rows > 0) {
                        while ($row = $history_result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . highlightText($row["transaction_from"], $search) . "</td>";
                            echo "<td>" . highlightText($row["transaction_to"], $search) . "</td>";
                            echo "<td>" . highlightText($row["transaction_type"], $search) . "</td>";
                            echo "<td>" . number_format($row["Amount"], 2) . "</td>";

                            echo "<td>" . $row["timestamp"] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No transactions found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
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
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
