<?php
require_once __DIR__ . "/db.php";

function addHall($name, $city, $total, $vip)
{
    $conn = connectDB();
    $total = (int)$total;
    $vip = (int)$vip;
    $stmt = mysqli_prepare($conn, "INSERT INTO halls (name, city, total_seats, vip_seats) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssii", $name, $city, $total, $vip);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function getHalls()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT * FROM halls ORDER BY id DESC");
    $halls = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $halls[] = $row;
    }
    mysqli_close($conn);
    return $halls;
}

function deleteHall($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "DELETE FROM halls WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function hallHasBookings($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM bookings b JOIN showtimes s ON b.showtime_id = s.id WHERE s.hall_id = ? AND b.status <> 'Cancelled'");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return (int)$row["total"] > 0;
}

function countHalls()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM halls");
    $row = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return (int)$row["total"];
}
?>
