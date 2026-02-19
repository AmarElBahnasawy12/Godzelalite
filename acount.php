<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $EMAIL = ($_POST["Email"]);
    $password = ($_POST["Password"]);
    $error = [];

    if (empty($EMAIL) || empty($password)) {
        $error[] = "All fields are required";
    }

//     if (!filter_var($EMAIL, FILTER_VALIDATE_EMAIL) || !str_ends_with($EMAIL, '@gmail.com')) {
//     $error[] = "Email must be a valid @gmail.com address";
// }
if (!preg_match('/^[a-zA-Z]+@gmail\.com$/', $EMAIL)) {
    $error[] = "Email must be letters only and end with @gmail.com";
}


    if (!empty($password) && (strlen($password) < 6 || strlen($password) > 16)) {
        $error[] = "Password must be between 6 and 16 characters";
    }

    if (!empty($error)) {
        $_SESSION['error'] = $error;
        header('Location: index.php');
        exit;
    }

    $_SESSION['Email'] = $EMAIL;
    header('Location: home.php');
    exit;
}
