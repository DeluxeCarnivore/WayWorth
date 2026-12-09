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
    <title>About WayWorth</title>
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
                        <li><a href="aboutPage1.php">Fare Rates</a></li>
                        <li><a href="#">WayWorth</a></li>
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

                    <div class="d-flex justify-content-center align-items-center gap-3 mb-4">
                        <h1 style="font-size: 3rem; font-weight: 600;">About</h1>
                        <h1 style="font-size: 3rem; color: #0078ff; font-weight: 600;">
                            <i class="fa-solid fa-map-location-dot"></i> WayWorth
                        </h1>
                    </div>


                    <p style="text-align: justify; font-size: 1.05rem; line-height: 1.8;">
                        <strong>WayWorth</strong> is a web-based application developed by a
                        <strong>team of nine (9) student developers</strong> with the goal of helping people
                        plan and manage their travel expenses more effectively. In a world where
                        transportation costs continue to rise, we recognized the need for a simple
                        yet reliable tool that could give users an idea of how much they would spend
                        before even leaving their home.
                    </p>

                    <p style="text-align: justify; font-size: 1.05rem; line-height: 1.8;">
                        This platform allows users to input a starting point and a destination using
                        an interactive map. From there, WayWorth calculates an estimated fare based on
                        official fare rate by <a style="style=text-decoration: none;" href="https://ltfrb.gov.ph/fare-rates/">LTFRB</a> and our own formula. By doing this,
                        the application provides users with a clearer picture of their travel expenses,
                        helping them stay within their budget and make informed decisions when planning
                        trips.
                    </p>

                    <hr class="my-4">

                    <h4 class="mb-3"><i class="fa-solid fa-users"></i> Our Mission as Developers</h4>

                    <p style="text-align: justify; font-size: 1.05rem; line-height: 1.8;">
                        As a team of aspiring IT professionals, our mission in developing WayWorth was not
                        only to meet academic requirements, but also to create a system that can be useful
                        in real-life situations. Many commuters — especially students and minimum-wage earners —
                        struggle to estimate how much they need for transportation. WayWorth was built to
                        address this problem by making fare estimation simple, accessible, and easy to
                        understand.
                    </p>

                    <hr class="my-4">

                    <h4 class="mb-3"><i class="fa-solid fa-laptop-code"></i> What the Web App Does</h4>

                    <ul style="font-size: 1.05rem; line-height: 1.8;">
                        <li>Lets users input a starting point and destination and shows them on the map</li>
                        <li>Calculates the distance between two locations</li>
                        <li>Estimates transportation fare based on distance and fare guidelines</li>
                        <li>Helps users plan their budget before they travel</li>
                        <li>Saves and displays travel history for reference</li>
                    </ul>

                    <hr class="my-4">

                    <h4 class="mb-3"><i class="fa-solid fa-lightbulb"></i> Why We Built WayWorth</h4>

                    <p style="text-align: justify; font-size: 1.05rem; line-height: 1.8;">
                        WayWorth was created with one main goal:
                        <strong>to help people become more financially prepared whenever they travel</strong>.
                        Whether it is for school, work, or personal errands, knowing your expected
                        transportation cost can make a big difference in daily budgeting. Our team
                        believes that even small tools like this can lead to smarter financial habits
                        and better decision-making.
                    </p>

                    <div class="alert alert-primary mt-4 rounded-3">
                        <i class="fa-solid fa-circle-info"></i>
                        This web application is an original project developed by a team of 9,
                        combining real-world data, mapping technologies, and custom-built logic
                        to help users plan smarter trips.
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