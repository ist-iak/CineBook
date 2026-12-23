<?php
session_start();
require_once __DIR__ . "/../model/movieModel.php";

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../view/login.php");
    exit();
}

$redirect = "../view/admin.php?page=movies";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "delete") {
        $id = (int)($_POST["id"] ?? 0);

        if ($id <= 0) {
            $_SESSION["errors"] = ["general" => "Invalid movie id."];
        } elseif (movieHasBookings($id)) {
            $_SESSION["errors"] = ["general" => "This movie has bookings, so it cannot be deleted."];
        } elseif (deleteMovie($id)) {
            $_SESSION["success"] = "Movie deleted successfully!";
        } else {
            $_SESSION["errors"] = ["general" => "Could not delete the movie."];
        }
    }
  
    elseif ($action === "add" || $action === "update") {
        $id = (int)($_POST["id"] ?? 0);
        $title = trim($_POST["title"] ?? "");
        $language = trim($_POST["language"] ?? "");
        $duration = trim($_POST["duration"] ?? "");
        $genre = trim($_POST["genre"] ?? "");
        $rating = trim($_POST["rating"] ?? "");
        $city = trim($_POST["city"] ?? "");
        $status = trim($_POST["status"] ?? "");
        $showtime = trim($_POST["showtime"] ?? "");
        $image = trim($_POST["image"] ?? "");

        $errors = [];

        if ($title === "") {
            $errors["title"] = "Movie title is required.";
        } elseif (!preg_match("/^[A-Za-z0-9:' ]+$/", $title)) {
            $errors["title"] = "Only letters, digits, spaces, : and ' are allowed.";
        } elseif (strlen($title) < 2 || strlen($title) > 60) {
            $errors["title"] = "Title must be 2 to 60 characters.";
        }

        if ($language === "") {
            $errors["language"] = "Language is required.";
        } elseif (!preg_match("/^[A-Za-z ]+$/", $language)) {
            $errors["language"] = "Only letters and spaces are allowed.";
        } elseif (strlen($language) > 30) {
            $errors["language"] = "Language must be at most 30 characters.";
        }

        if ($duration === "") {
            $errors["duration"] = "Duration is required.";
        } elseif (filter_var($duration, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 500]]) === false) {
            $errors["duration"] = "Duration must be a whole number from 1 to 500 minutes.";
        }

        if ($genre === "") {
            $errors["genre"] = "Genre is required.";
        } elseif (!preg_match("/^[A-Za-z, -]+$/", $genre) || strlen($genre) > 100) {
            $errors["genre"] = "Use letters, commas, spaces and hyphens only (max 100 characters).";
        }

        if (!in_array($rating, ["U", "A"], true)) {
            $errors["rating"] = "Please select a rating (U or A).";
        }

        if (!in_array($city, ["Dhaka", "Chittagong", "Sylhet"], true)) {
            $errors["city"] = "Please select a city.";
        }

        if (!in_array($status, ["now", "soon"], true)) {
            $errors["status"] = "Please select a status.";
        }

        if ($showtime === "") {
            $errors["showtime"] = "Showtime is required.";
        } elseif (!preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $showtime)) {
            $errors["showtime"] = "Showtime must be a valid time.";
        }
        if ($image === "") {
            $errors["image"] = "Image file name is required.";
        } elseif (!preg_match("/^[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp)$/i", $image) || strlen($image) > 100) {
            $errors["image"] = "Use a file name like poster.jpg (letters, digits, _ or -, no spaces).";
        } elseif (!file_exists(__DIR__ . "/../assets/images/" . $image)) {
            $errors["image"] = "This image was not found in the assets/images folder.";
        }
        if ($action === "update" && $id <= 0) {
            $errors["general"] = "Invalid movie id.";
        }

        if (!empty($errors)) {
            $_SESSION["errors"] = $errors;
            if ($action === "update") {
                $redirect = "../view/admin.php?page=movies&edit=" . $id; // stay in edit mode
            }
        } else {
    
            $hour = (int)substr($showtime, 0, 2);
            if ($hour < 12) {
                $timeSlot = "morning";
            } elseif ($hour < 17) {
                $timeSlot = "afternoon";
            } elseif ($hour < 21) {
                $timeSlot = "evening";
            } else {
                $timeSlot = "night";
            }

            if ($action === "add") {
                if (addMovie($title, $language, $duration, $genre, $rating, $city, $status, $showtime, $timeSlot, $image)) {     $_SESSION["success"] = "Movie added successfully!";
                } else {
                    $_SESSION["errors"] = ["general" => "Could not save the movie."];
                }
            } else {
               if (updateMovie($title, $language, $duration, $genre, $rating, $city, $status, $showtime, $timeSlot, $image, $id)) {    $_SESSION["success"] = "Movie updated successfully!";
                } else {
                    $_SESSION["errors"] = ["general" => "Could not update the movie."];
                }
            }
        }
    }
}

header("Location: " . $redirect);
exit();
?>
