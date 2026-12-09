<?php

session_start();
require_once 'dbStuff/configDB.php';

$userEmail = $_SESSION['email'];
$userID = $_SESSION['UID'];

if (isset($_POST['startDes']) && isset($_POST['destination'])) {

    $start = $_POST['startDes'];
    $destination = $_POST['destination'];
    $fareNtranspo = $_POST['estFareNTranspo'];

    $query = "INSERT INTO userhistory (userID, userEmail, `start`, dest, estFareNTranspo,`Date`) VALUES (:userID, :userEmail, :start, :destination, :fareNtranspo, CURRENT_TIMESTAMP())";
    $submitHistory = $pdoCon->prepare($query);
    $submitHistory->execute(
        [
            'userID' => $userID,
            'userEmail' => $userEmail,
            'start' => $start,
            'destination' => $destination,
            'fareNtranspo' => $fareNtranspo
        ]
    );

    $pdoCon = null;

}

?>