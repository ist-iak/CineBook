<?php
require_once __DIR__ . "/db.php";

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

function checkLogin($email, $password)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id, full_name, password_hash, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if ($row && $row["password_hash"] === $password) {
        return $row;
    }
    return null;
}

function getUsersByRole($role)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id, full_name, email, gender, created_at FROM users WHERE role = ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "s", $role);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $users;
}

function countUsersByRole($role)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM users WHERE role = ?");
    mysqli_stmt_bind_param($stmt, "s", $role);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return (int)$row["total"];
}
?>
