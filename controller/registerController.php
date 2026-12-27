<?php
session_start();
require_once __DIR__ . "/../model/userModel.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $gender = trim($_POST["gender"] ?? "");

    $errors = [];

    if ($name === "") {
        $errors["name"] = "Full name is required.";
    } elseif (strlen($name) < 2) {
        $errors["name"] = "Full name must be at least 2 characters.";
    } elseif (nameExists($name)) {
        $errors["name"] = "This name is already registered.";
    }

    if ($email === "") {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address.";
    } elseif (emailExists($email)) {
        $errors["email"] = "That email is already registered.";
    }

    if ($password === "") {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        $errors["password"] = "Password must be at least 8 characters and include a letter and a number.";
    }

    if ($gender === "") {
        $errors["gender"] = "Please select your gender.";
    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $errors["gender"] = "Please select a valid gender option.";
    }

    if (!empty($errors)) {
        $_SESSION["errors"] = $errors;
    } elseif (addUser($name, $email, $password, $gender)) {
        $_SESSION["success"] = "Account created successfully!";
    } else {
        $_SESSION["errors"] = ["db" => "Could not create the account."];
    }
}

header("Location: ../view/registration.php");
exit();
?>