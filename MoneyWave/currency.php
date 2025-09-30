<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Currency Converter</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/currency.css">
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    

  
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-light">
        <a class="navbar-brand" href="#">MoneyWave</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="http://localhost/MoneyWave/account.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="http://localhost/MoneyWave/history.php">History</a></li>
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

    <div class="container">
        <h2 class="text-center">Currency Converter</h2>
        <div class="row justify-content-center mt-4">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="amount">Amount:</label>
                    <input type="number" id="amount" class="form-control" placeholder="Enter Amount">
                </div>
                <select id="fromCurrency" class="custom-select">
                    <option value="USD">USD</option>
                    <option value="EUR">EUR</option>
                    <option value="JPY">JPY</option>
                    <option value="BDT">BDT</option>
                </select>
            </div>
            <div class="col-md-1 align-self-center text-center">
                <i class="fas fa-exchange-alt fa-2x"></i>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="convertedAmount">Converted Amount:</label>
                    <input type="text" id="convertedAmount" class="form-control" placeholder="Converted Amount" readonly>
                </div>
                <select id="toCurrency" class="custom-select">
                    <option value="USD">USD</option>
                    <option value="EUR">EUR</option>
                    <option value="JPY">JPY</option>
                    <option value="BDT">BDT</option>
                </select>
            </div>
        </div>
        <div class="row justify-content-center mt-3">
            <div class="col-md-8 text-center">
                <button id="convertButton" class="btn btn-primary btn-block">Convert</button>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Currency Conversion Table</h2>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Currency</th>
                    <th>Conversion Rate to BDT</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>USD</td>
                    <td>109.86</td>
                </tr>
                <tr>
                    <td>EUR</td>
                    <td>118.49</td>
                </tr>
                <tr>
                    <td>JPY</td>
                    <td>0.75</td>
                </tr>
                <tr>
                    <td>BDT</td>
                    <td>1.00</td>
                </tr>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        document.getElementById('convertButton').addEventListener('click', function () {
            const amount = parseFloat(document.getElementById('amount').value);
            const fromCurrency = document.getElementById('fromCurrency').value;
            const toCurrency = document.getElementById('toCurrency').value;

            const conversionRates = {
                USD: 109.86,
                EUR: 118.49,
                JPY: 0.75,
                BDT: 1.00
            };

            let convertedAmount;

            if (fromCurrency === 'BDT') {
                convertedAmount = amount / conversionRates[toCurrency];
            } else if (toCurrency === 'BDT') {
                convertedAmount = amount * conversionRates[fromCurrency];
            } else {
                const fromRate = conversionRates[fromCurrency];
                const toRate = conversionRates[toCurrency];
                convertedAmount = (amount * toRate) / fromRate;
            }

            document.getElementById('convertedAmount').value = convertedAmount.toFixed(2);
        });
    </script>
</body>
</html>
