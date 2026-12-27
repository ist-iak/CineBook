<?php
require_once __DIR__ . "/../model/userModel.php";

$name = trim($_GET["name"] ?? "");
$email = trim($_GET["email"] ?? "");

if ($name !== "" && nameExists($name)) {
    echo "This name is already registered.";
}

if ($email !== "" && emailExists($email)) {
    echo "That email is already registered.";
}
?>