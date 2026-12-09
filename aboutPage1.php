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
  <title>About Fare Rate</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Libraries/Designs -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="css/userpage.css">

  <link rel="shortcut icon" type="image/x-icon" href="img/Logo.png" />

</head>

<body>

  <!-- HEADER -->
  <div class="header">
    <h1><i class="fa fa-map-marked-alt"></i> WayWorth</h1>

    <nav id="topNav">
      <ul class="nav-list">
        <li><a href="user_page.php">Home</a></li>
        <li>
          <a href="#">About</a>
          <ul class="submenu">
            <li><a href="#">Fare Rates</a></li>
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

  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">

        <div class="card shadow-sm border-0 rounded-4 p-4">
          <h2 class="mb-3">Fare Rate Formula – How We Built It</h2>

          <p>
            The fare formula used by <strong>WayWorth</strong> was
            <strong>designed and developed by our team</strong>.
            We created our own system logic to calculate an semi-accurate estimated fare
            using distance calculations.
          </p>

          <p>
            While the <strong>formula and logic are originally ours</strong>, the
            <strong>official base fare values</strong> used in the formula were
            referenced from the <strong>Land Transportation Franchising and Regulatory Board (LTFRB)</strong>,
            which regulates public transport fares in the Philippines.
          </p>

          <hr>

          <h5 class="mt-3"><strong>Official Fare References</strong></h5>
          <p>
            These documents provided the official base fare and per-kilometer rates
            used in our system:
          </p>

          <ul>
            <li>
              <strong>Jeepney (PUB – Ordinary)</strong><br>
              <a href="https://ltfrb.gov.ph/wp-content/uploads/2024/11/PUB-City-Ordinary.pdf" target="_blank">
                View official LTFRB PDF
              </a>
            </li>

            <li class="mt-2">
              <strong>Carmexx (PUB - Air-conditioned)</strong><br>
              <a href="https://ltfrb.gov.ph/wp-content/uploads/2024/11/PUB-City-Aircon.pdf" target="_blank">
                View official LTFRB PDF
              </a>
            </li>
          </ul>

          <hr>

          <h5 class="mt-3">How WayWorth Computes the Fare</h5>
          <p>
            WayWorth processes the route distance using map data (OpenStreetMap + Leaflet)
            and applies the following logic:
          </p>

          <ul>
            <li>Visual route distance from start to destination</li>
            <li>LTFRB base fare as starting value</li>
            <li>Additional rate per kilometer</li>
            <li>User discount (regular, student, senior, PWD) if applicable</li>
          </ul>

          <p>
            By combining <strong>official fare rates</strong> and our <strong>own custom-developed formula</strong>,
            WayWorth provides a reliable, transparent, and fair estimated fare for every trip.
          </p>

          <div class="alert alert-success mt-3 rounded-3">
            <i class="fa-solid fa-lightbulb"></i>
            The computation method and implementation are original and part of the
            WayWorth system design.
          </div>

        </div>

      </div>
    </div>
  </div>

  <footer>
    <?php
    echo "© " . date("Y") . " Copyrights Reserved by WayWorth <br>";
    ?>
  </footer>
</body>



</html>