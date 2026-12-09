<?php
session_start();
require_once 'dbStuff/configDB.php';

if (isset($_POST['deleteID'])) {
    $id = $_POST['deleteID'];
    $del = $pdoCon->prepare("DELETE FROM userhistory WHERE historyID = :id");
    $del->bindParam('id', $id);

    if ($del->execute()) {

    } else {
        echo "Failed to delete history.";
    }
    exit;
}
?>
<!-- Table design-->
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }

    td,
    th {
        border: 1px solid #ddd;
        padding: 8px;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #ddd;
    }

    th {
        padding-top: 12px;
        padding-bottom: 12px;
        text-align: left;
        background-color: #0078ff;
        color: white;
    }
</style>

<?php
//Gets the value of UID from the session
$userID = $_SESSION['UID'];

//This is used to check first if the user has existing history if not, the if statement will return true. 
$checkHistory = "SELECT userID FROM userhistory WHERE userID = :userID";
$queryRes = $pdoCon->prepare($checkHistory);
$queryRes->execute(['userID' => $userID]);

if (!$queryRes->fetch(PDO::FETCH_ASSOC)) {
    echo "<table>";
    echo "<tr>";
    echo "<th>Start Traveling!!</th>";
    echo "</tr>";
    echo "<tr>";
    echo "<td>No History</td>";
    echo "</tr>";
    echo "</table>";
} else {
    $query = "SELECT historyID, `start`, dest, estFareNTranspo, `Date` FROM userhistory WHERE userID = :userID ORDER BY `Date` DESC LIMIT 4";
    $getHistory = $pdoCon->prepare($query);
    $getHistory->execute(['userID' => $userID]);

    echo "<table>";
    echo "<tr>";
    echo "<th>Starting Location</th>";
    echo "<th>Destination</th>";
    echo "<th>Estimated Fare & Transportation Type</th>";
    echo "<th>Date (YY-MM-DD)</th>";
    echo "<th></th>";
    echo "</tr>";

    while ($row = $getHistory->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        echo "<tr>";
        echo "<td>$start</td>";
        echo "<td>$dest</td>";
        echo "<td>$estFareNTranspo</td>";
        echo "<td>$Date</td>";
        echo "<td><a style='text-decoration: none;' href='#' class='deleteBtn' data-id='{$historyID}'>✖</a></td>";
        echo "</tr>";
    }

    echo "</table>";
}

?>

<script src="js/deleteHistory.js"></script>