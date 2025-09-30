
<!DOCTYPE html>
<html lang="en">
<head>
   
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/paybill.css">
    
   

    <title>MoneyWave - Pay Bill</title>
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-light bg-light">
        <a class="navbar-brand" href="#">MoneyWave</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="http://localhost/MoneyWave/account.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="http://localhost/MoneyWave/currency.php">Currency Converter</a></li>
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

    <main class="container mt-5">
        <h2 class="account-title,"style="color:white;">Pay Bill</h2>
        <div class="row text-center">
            <div class="col-md-3">
                <div class="action-box">
                    <a href="#" id="openGasModal">
                        <img src="Assets/gas.jpg" width="180" alt="Gas">
                    </a>
                    <div class="text-below">
                        <a href="#">Gas</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="action-box">
                    <a href="#" id="openWaterModal">
                        <img src="Assets/water.jpg" width="180" height="180" alt="Water">
                    </a>
                    <div class="text-below">
                        <a href="#">Water</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="action-box">
                    <a href="#" id="openInternetModal">
                        <img src="Assets/wifi.jpg" width="180" height="180" alt="Internet">
                    </a>
                    <div class="text-below">
                        <a href="#">Internet</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="action-box">
                    <a href="#" id="openElectricityModal">
                        <img src="Assets/electricity.jpg" width="180" height="180" alt="Electricity">
                    </a>
                    <div class="text-below">
                        <a href="#">Electricty</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

  
    <div class="modal fade" id="GasModal" tabindex="-1" role="dialog" aria-labelledby="GasModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="GasModalLabel">Gas</h5>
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


    <div class="modal fade" id="WaterModal" tabindex="-1" role="dialog" aria-labelledby="WaterModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="WaterModalLabel">Water</h5>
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

    <div class="modal fade" id="InternetModal" tabindex="-1" role="dialog" aria-labelledby="InternetModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="InternetModalLabel">Internet</h5>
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
    <div class="modal fade" id="ElectricityModal" tabindex="-1" role="dialog" aria-labelledby="ElectricityModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ElectricityModalLabel">Electricity</h5>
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

        
        $('#openGasModal').click(function (e) {
            e.preventDefault(); 
            openModal('#GasModal', 'http://localhost/MoneyWave/gas_bills.php');
        });

        $('#openWaterModal').click(function (e) {
            e.preventDefault(); 
            openModal('#WaterModal', 'http://localhost/MoneyWave/water_bills.php');
        });

        $('#openInternetModal').click(function (e) {
            e.preventDefault(); 
            openModal('#InternetModal', 'http://localhost/MoneyWave/internet_bills.php');
        });
        $('#openElectricityModal').click(function (e) {
            e.preventDefault(); 
            openModal('#ElectricityModal', 'http://localhost/MoneyWave/electricity_bills.php');
        });
    </script>
</body>
</html>
 