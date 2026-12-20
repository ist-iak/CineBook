<?php
function connectDB()
{
    $conn = mysqli_connect("localhost", "root", "", "CineBook");
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    return $conn;
}
?>