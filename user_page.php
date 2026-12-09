<?php
session_start();
require_once 'dbStuff/configDB.php';
if (!isset($_SESSION['email'])) {
  header("location: index.php");
  exit();
}

$userEmail = $_SESSION['email'];
$userID = $_SESSION['UID'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>WayWorth Map</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Libraries/Designs -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet-geosearch@3.1.0/dist/geosearch.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="//unpkg.com/leaflet-gesture-handling/dist/leaflet-gesture-handling.min.css"type="text/css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/userpage.css">

  <link rel="shortcut icon" type="image/x-icon" href="img/Logo.png" />

</head>

<body>

  <!-- HEADER -->
  <div class="header">
    <h1><i class="fa fa-map-marked-alt"></i> WayWorth</h1>

    <nav id="topNav">
      <ul class="nav-list">
        <li><a href="#" id="historyBtn" data-bs-toggle="modal" data-bs-target="#historyModal">History</a></li>
        <li>
          <a href="#">About</a>
          <ul class="submenu">
            <li><a href="aboutPage1.php">Fare Rates</a></li>
            <li><a href="aboutPage2.php">WayWorth</a></li>
            <li><a href="aboutPage3.php">Leaflet (Open source map)</a></li>
          </ul>
        </li>
      </ul>
    </nav>

    <div class="user-info">
      <i class="fa fa-user-circle"></i> <?php echo htmlspecialchars($userEmail); ?>
      <button onclick="window.location.href='logout.php'" class="logout-btn ms-2">
        <i class="fa fa-sign-out-alt"></i>
      </button>
    </div>
  </div>

  <div class="container-fluid p-3">
    <div class="row w-100">

      <!-- Sidebar -->
      <div class="col-md-3 mb-3">
        <form id="fareForm" class="card p-4 shadow-sm">
          <h5 class="text-center mb-3"><i class="fa fa-route text-primary"></i> Plan Your Route</h5>

          <div class="mb-3">
            <label class="form-label">Starting Point:</label>
            <button type="button" id="useLocation" class="btn btn-sm btn-primary w-100 mb-2">
              <i class="fa fa-location-arrow"></i> Use My Current Location
            </button>
            <input type="text" id="start" class="form-control" name="startDes" placeholder="Enter Starting Location">
          </div>

          <div class="mb-3">
            <label class="form-label">Destination:</label>
            <input type="text" id="destination" class="form-control" name="destination" placeholder="Enter destination">
          </div>

          <div class="mb-3">
            <label class="form-label">Transport Type:</label>
            <select id="transportType" class="form-select">
              <option value="jeep">Jeepney</option>
              <option value="carmexx">CARMEXX (Mini Bus)</option>
            </select>
          </div>

          <?php
          if (isset($_SESSION['discountType'])) {
            $discountType = $_SESSION['discountType'];
            echo "<div class='alert alert-light border-start border-success mt-2'>
                    <strong>Discount:</strong> $discountType
                  </div> <select style='display: none' id='discountType'><option value='$discountType'></option></select>";
          }
          ?>

          <button type="submit" class="btn btn-success w-100 mt-2" id="btnCalc">
            <i class="fa fa-calculator"></i> Calculate Fare
          </button>
          <button id="clearRoute" type="button" class="btn btn-outline-danger w-100 mt-2">
            🗑️ Clear Route
          </button>
          <div id="result" class="alert alert-info mt-3 d-none"></div>
        </form>
      </div>
      <!-- Map Section -->
      <div class="col-md-9 position-relative">
        <div class="map" id="map"></div>
        <div class="map-info">
          <i class="fa fa-info-circle text-primary"></i>Enter your Current Location then choose your destination
        </div>
      </div>
    </div>
  </div>
  
  <div class="modal fade" id="historyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Travel History</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body" id="historyContent">
          <?php include 'locationHistory.php'; ?>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <input style="display: none" id="fareTranspo">
  
  <footer>
    <?php
    echo "© ".  date("Y")  ." Copyrights Reserved by WayWorth <br>";
    ?>
  </footer>

  <!-- Scripts -->
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
  <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
  <script src="https://unpkg.com/leaflet-geosearch@3.1.0/dist/geosearch.umd.js"></script>
  <script src="https://unpkg.com/leaflet-gesture-handling"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/main.js"></script>
  <script src="js/deleteHistory.js"></script>
</body>



</html>