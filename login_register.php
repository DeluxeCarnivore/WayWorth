<?php
session_start();
require_once 'dbStuff/configDB.php';

//Register Form
if (isset($_POST['register'])) {

    $fName = trim($_POST['name']);
    $email = trim($_POST['email']);
    $discountType = $_POST['discount'];
    $rawPass = $_POST['password'];

    // Password validation
    if (strlen($rawPass) < 8 || !preg_match('/[^a-zA-Z0-9]/', $rawPass)) {
        $_SESSION['register_error'] = 'Password must be at least 8 characters and contain a special character (e.g. @, ^, numbers).';
        $_SESSION['active_form'] = 'register';
        header("Location: index.php");
        exit();
    }

    $uPass = password_hash($rawPass, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkEmail = $pdoCon->prepare("SELECT email FROM users WHERE email = :email");
    $checkEmail->execute(['email' => $email]);

    if ($checkEmail->fetch(PDO::FETCH_ASSOC)) {
        $_SESSION['register_error'] = 'Email already registered.';
        $_SESSION['active_form'] = 'register';
    } else {

        $insertUser = $pdoCon->prepare("
            INSERT INTO users (fName, email, discountType, uPass)
            VALUES (:name, :email, :discount, :pass)
        ");

        $insertUser->execute([
            'name' => $fName,
            'email' => $email,
            'discount' => $discountType,
            'pass' => $uPass
        ]);
    }

    header("Location: index.php");
    exit();
}

//Login Form
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $uPass = $_POST['password'];

    // Select user by email
    $checkEmail = $pdoCon->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $checkEmail->execute(['email' => $email]);

    $userInf = $checkEmail->fetch(PDO::FETCH_ASSOC);

    if ($userInf && password_verify($uPass, $userInf['uPass'])) {

        $_SESSION['fName'] = $userInf['fName'];
        $_SESSION['email'] = $userInf['email'];
        $_SESSION['UID'] = $userInf['UID'];
        $_SESSION['discountType'] = $userInf['discountType'];
        header("Location: user_page.php");
        exit();
    }

    // login failed
    $_SESSION['login_error'] = "Invalid email or password.";
    $_SESSION['active_form'] = "login";

    header("Location: index.php");
    exit();
}

?>