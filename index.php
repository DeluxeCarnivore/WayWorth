<?php

session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'login';

session_unset();

function showErrorMSG($error)
{
    return !empty($error) ? "<p class='error-msg'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm)
{
    return $formName === $activeForm ? 'active' : '';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WayWorth</title>
    <!-- Libraries/Designs -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/indexStyle.css">

    <link rel="shortcut icon" type="image/x-icon" href="img/Logo.png" />
</head>

<body background="img/homePageBG.png">

    <div class="container">
        <div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">

            <form action="login_register.php" method="post">
                <h1><i class="fa fa-map-marked-alt"></i> WayWorth</h1>
                <h2>Login</h2>
                <?= showErrorMSG($errors['login']); ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p>Don't have an Account? <a href="#Register" onclick="showForm('register-form')">Register</a></p>
            </form>
        </div>

        <div class="form-box <?= isActiveForm('register', activeForm: $activeForm); ?>" id="register-form">
            <form action="login_register.php" method="post">
                <h1><i class="fa fa-map-marked-alt"></i> WayWorth</h1>
                <h2>Register</h2>
                <?= showErrorMSG($errors['register']); ?>
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <select name="discount" required>
                    <option value="">Select Discount Type</option>
                    <option value="Regular">Regular</option>
                    <option value="Student/Senior/PWD">Student/Senior/PWD</option>
                </select>

                <small style="display: block; margin-top: 1px; line-height: 1; font-size: 0.7rem; color: #666;">
                    Password should be equal to or greater than 8 characters and must contain special characters (e.g.
                    @, &, etc.).
                </small>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit" name="register">Register</button>
                <p>Already have an Account? <a href="#Login" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>
    </div>

    <script src="js/indexJS.js"></script>
</body>

</html>