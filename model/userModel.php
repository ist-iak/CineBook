<?php
require_once "db.php";

function nameExists($name)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE full_name = ?");
    mysqli_stmt_bind_param($stmt, "s", $name);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $exists = mysqli_stmt_num_rows($stmt) > 0;
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $exists;
}

function emailExists($email)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $exists = mysqli_stmt_num_rows($stmt) > 0;
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $exists;
}

function addUser($name, $email, $password, $gender)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password_hash, gender) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $gender);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}
?>