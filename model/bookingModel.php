<?php
require_once __DIR__ . "/db.php";

function getBookings()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT b.booking_code, b.customer, m.title, b.tickets, b.amount, b.status FROM bookings b JOIN showtimes s ON b.showtime_id = s.id JOIN movies m ON s.movie_id = m.id ORDER BY b.id");
    $bookings = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $bookings[] = $row;
    }
    mysqli_close($conn);
    return $bookings;
}

function countBookings()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings");
    $row = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return (int)$row["total"];
}

function getRevenue()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT COALESCE(SUM(amount), 0) AS total FROM bookings WHERE status <> 'Cancelled'");
    $row = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return (float)$row["total"];
}
?>
