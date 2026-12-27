<?php
require_once __DIR__ . "/db.php";

function getShowtimes()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT s.id, m.title, h.name AS hall_name, s.show_date, s.show_time, s.price FROM showtimes s JOIN movies m ON s.movie_id = m.id JOIN halls h ON s.hall_id = h.id ORDER BY s.show_date, s.show_time");
    $showtimes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $showtimes[] = $row;
    }
    mysqli_close($conn);
    return $showtimes;
}

function countShowtimes()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM showtimes");
    $row = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return (int)$row["total"];
}
?>
