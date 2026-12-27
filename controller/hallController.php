<?php
session_start();
require_once __DIR__ . "/../model/hallModel.php";

if (($_SESSION["role"] ?? "") !== "superadmin") {
    header("Location: ../view/login.php");
    exit();
}

$redirect = "../view/superadmin.php?page=halls";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "delete") {
        $id = (int)($_POST["id"] ?? 0);

        if ($id <= 0) {
            $_SESSION["errors"] = ["general" => "Invalid hall id."];
        } elseif (hallHasBookings($id)) {
            $_SESSION["errors"] = ["general" => "This hall has bookings, so it cannot be deleted."];
        } elseif (deleteHall($id)) {
            $_SESSION["success"] = "Hall deleted successfully!";
        } else {
            $_SESSION["errors"] = ["general" => "Could not delete the hall."];
        }
    }
    elseif ($action === "add") {
        $name = trim($_POST["hallName"] ?? "");
        $city = trim($_POST["city"] ?? "");
        $total = trim($_POST["total"] ?? "");
        $vip = trim($_POST["vip"] ?? "");

        $errors = [];

        if ($name === "") {
            $errors["hallName"] = "Hall name is required.";
        } elseif (!preg_match("/^[A-Za-z0-9 ]+$/", $name)) {
            $errors["hallName"] = "Use letters, numbers and spaces only.";
        } elseif (strlen($name) < 3 || strlen($name) > 60) {
            $errors["hallName"] = "Hall name must be 3 to 60 characters.";
        }

        if (!in_array($city, ["Dhaka", "Chittagong", "Sylhet", "Rajshahi", "Khulna"], true)) {
            $errors["city"] = "Please select a city.";
        }

        $totalInt = filter_var($total, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 500]]);
        $vipInt = filter_var($vip, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);

        if ($total === "") {
            $errors["total"] = "Total seats is required.";
        } elseif ($totalInt === false) {
            $errors["total"] = "Enter a whole number from 1 to 500.";
        }

        if ($vip === "") {
            $errors["vip"] = "VIP seats is required.";
        } elseif ($vipInt === false) {
            $errors["vip"] = "Enter a whole number, 0 or more.";
        } elseif ($totalInt !== false && $vipInt > $totalInt) {
            $errors["vip"] = "VIP seats cannot exceed total seats.";
        }

        if (!empty($errors)) {
            $_SESSION["errors"] = $errors;
        } elseif (addHall($name, $city, $total, $vip)) {
            $_SESSION["success"] = "Hall added successfully.";
        } else {
            $_SESSION["errors"] = ["general" => "Could not save the hall."];
        }
    }
}

header("Location: " . $redirect);
exit();
?>
