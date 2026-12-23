<?php
require_once __DIR__ . "/db.php";

function addMovie($title, $language, $duration, $genre, $rating, $city, $status, $showtime, $timeSlot, $image)
{
    $conn = connectDB();
    $duration = (int)$duration;
    $stmt = mysqli_prepare($conn, "INSERT INTO movies (title, language, duration, genre, rating, city, status, showtime, time_slot, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssisssssss", $title, $language, $duration, $genre, $rating, $city, $status, $showtime, $timeSlot, $image);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}


function getAllMovies()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT * FROM movies ORDER BY id DESC");
    $movies = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $movies[] = $row;
    }
    mysqli_close($conn);
    return $movies;
}

function searchMovies($status, $search, $city, $slot)
{
    $conn = connectDB();
    $like = "%" . $search . "%";
    $stmt = mysqli_prepare($conn, "SELECT * FROM movies WHERE status = ? AND title LIKE ? AND (? = '' OR city = ?) AND (? = '' OR time_slot = ?) ORDER BY id");
    mysqli_stmt_bind_param($stmt, "ssssss", $status, $like, $city, $city, $slot, $slot);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $movies = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $movies[] = $row;
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $movies;
}


function getMovieById($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT * FROM movies WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $movie = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $movie;
}

function updateMovie($title, $language, $duration, $genre, $rating, $city, $status, $showtime, $timeSlot, $image, $id)
{
    $conn = connectDB();
    $duration = (int)$duration;
    $id = (int)$id;
    $stmt = mysqli_prepare($conn, "UPDATE movies SET title = ?, language = ?, duration = ?, genre = ?, rating = ?, city = ?, status = ?, showtime = ?, time_slot = ?, image = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssisssssssi", $title, $language, $duration, $genre, $rating, $city, $status, $showtime, $timeSlot, $image, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}


function deleteMovie($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "DELETE FROM movies WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function movieHasBookings($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM bookings b JOIN showtimes s ON b.showtime_id = s.id WHERE s.movie_id = ? AND b.status <> 'Cancelled'");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return (int)$row["total"] > 0;
}

function countMovies()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM movies");
    $row = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return (int)$row["total"];
}
?>
