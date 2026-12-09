<?php

$host = "localhost";
$user = "root";
$db = "accounts_db";
$pass = "";

try {
    $pdoCon = new PDO("mysql:host=$host;dbname=$db", $user, $pass);

    $pdoCon->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $exc) {
    echo $exc->getMessage();
}

/*To connect:
1. Create a database with the name "accounts_db".
2. Import the "accounts_db.sql"
3. That's all
*/
?>

