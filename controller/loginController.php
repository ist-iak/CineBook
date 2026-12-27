<?php
session_start();
require_once __DIR__ . "/../model/userModel.php";

if (($_GET["action"] ?? "") === "logout") {
    $_SESSION = [];
    session_destroy();
    header("Location: ../view/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $errors = [];

    if ($email === "") {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email address.";
    }

    if ($password === "") {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters.";
    }

    if (empty($errors)) {
        $user = checkLogin($email, $password);

        if ($user === null) {
            $errors["password"] = "Wrong email or password.";
        } else {
            session_regenerate_id(true);
            $_SESSION["user_id"] = (int)$user["id"];
            $_SESSION["name"] = $user["full_name"];
            $_SESSION["role"] = $user["role"];

            if (isset($_POST["remember"])) {
                setcookie("user_email", $email, time() + 3600, "/");
            } else {
                setcookie("user_email", "", time() - 3600, "/");
            }

            if ($user["role"] === "superadmin") {
                header("Location: ../view/superadmin.php");
            } elseif ($user["role"] === "admin") {
                header("Location: ../view/admin.php");
            } else {
                header("Location: ../view/user.php");
            }
            exit();
        }
    }

    $_SESSION["errors"] = $errors;
}

header("Location: ../view/login.php");
exit();
?>