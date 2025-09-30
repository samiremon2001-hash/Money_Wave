<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About MoneyWave</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/about.css">

</head>
<body>
    <nav class="navbar navbar-expand-md navbar-light bg-light">
        <a class="navbar-brand" href="https://localhost/MoneyWave/login.php">MoneyWave</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="http://localhost/Moneywave/login.php">Log In</a></li>
            <li class="nav-item"><a class="nav-link" href="http://localhost/Moneywave/supports.php">Supports</a></li>
            <li class="nav-item"><a class="nav-link" href="http://localhost/Moneywave/about.php">About Us</a></li>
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
    </nav>
    <div class="container">
        <div class="content">
            <div class="form-container">
                <div class="centered-text">
                    <h1 class="welcome" style="color:white">Empowering seamless financial interactions.</h1>
                    <p class="slogan" style="color:white">Money Wave is a cutting-edge online platform designed to revolutionize money transactions. With a user-friendly interface, it offers a range of essential financial services, including seamless money transfers, convenient bill payments, and hassle-free mobile recharges. Experience swift, secure, and efficient transactions with Money Wave, empowering you to manage your finances with confidence</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
