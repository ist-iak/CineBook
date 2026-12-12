<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function renderTemplate($path, $values)
{
    $template = file_get_contents($path);
    if ($template === false) {
        die("Unable to load page template.");
    }

    $replacements = [];
    foreach ($values as $key => $value) {
        $replacements["{{" . $key . "}}"] = (string) $value;
    }

    return strtr($template, $replacements);
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "logout") {
    unset($_SESSION["cbRole"]);
    session_regenerate_id(true);
    header("Location: ../login/login.php");
    exit;
}

if (!isset($_SESSION["adminMovies"])) {
    $_SESSION["adminMovies"] = [
        ["id" => "m1", "title" => "Interstellar", "language" => "English", "showtime" => "17:00"],
        ["id" => "m2", "title" => "Oppenheimer", "language" => "English", "showtime" => "17:00"],
        ["id" => "m3", "title" => "Parasite", "language" => "Korean", "showtime" => "17:00"]
    ];
}

$showtimes = [
    ["Interstellar", "Star Cineplex", "Nov 20, 2026", "5:00 PM", "Tk 500"],
    ["Interstellar", "Navana Hall", "Nov 20, 2026", "8:00 PM", "Tk 450"],
    ["Oppenheimer", "Star Cineplex", "Nov 21, 2026", "5:00 PM", "Tk 600"],
    ["Oppenheimer", "Surma Cinema", "Nov 21, 2026", "11:00 AM", "Tk 400"],
    ["Parasite", "Navana Hall", "Nov 22, 2026", "10:00 PM", "Tk 450"],
    ["Parasite", "Surma Cinema", "Nov 22, 2026", "5:00 PM", "Tk 400"]
];
$bookings = [
    ["CB-1001", "Istiak", "Interstellar", "2", "Tk 1,000", "Confirmed"],
    ["CB-1002", "Nayem", "Oppenheimer", "3", "Tk 1,800", "Confirmed"],
    ["CB-1003", "Abida", "Parasite", "1", "Tk 450", "Cancelled"]
];

$view = $_GET["view"] ?? $_POST["view"] ?? "dashboard";
if (!in_array($view, ["dashboard", "movies", "showtimes", "bookings"], true)) {
    $view = "dashboard";
}
$title = trim($_POST["title"] ?? "");
$language = trim($_POST["language"] ?? "");
$movieShowtime = trim($_POST["movieShowtime"] ?? "");
$editId = trim($_POST["editId"] ?? "");
$titleError = "";
$languageError = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    if ($action === "save_movie") {
        if ($title === "") {
            $titleError = "Movie title is required.";
        } elseif (!preg_match("/^[A-Za-z0-9:' -]{2,60}$/", $title)) {
            $titleError = "Use 2 to 60 letters, digits, spaces, apostrophes, or hyphens.";
        }

        if ($language === "") {
            $languageError = "Language is required.";
        } elseif (!preg_match("/^[A-Za-z ]{2,40}$/", $language)) {
            $languageError = "Enter a language using letters and spaces.";
        }

        if ($titleError === "" && $languageError === "") {
            $movies = $_SESSION["adminMovies"];
            $found = false;
            foreach ($movies as &$movie) {
                if ($editId !== "" && $movie["id"] === $editId) {
                    $movie["title"] = $title;
                    $movie["language"] = $language;
                    $movie["showtime"] = $movieShowtime;
                    $found = true;
                    break;
                }
            }
            unset($movie);
            if (!$found) {
                $movies[] = [
                    "id" => uniqid("m"),
                    "title" => $title,
                    "language" => $language,
                    "showtime" => $movieShowtime
                ];
            }
            $_SESSION["adminMovies"] = $movies;
            $message = $found ? "Movie updated." : "Movie added.";
            $title = "";
            $language = "";
            $movieShowtime = "";
            $editId = "";
        }
    } elseif ($action === "delete_movie") {
        $id = $_POST["movieId"] ?? "";
        $movies = $_SESSION["adminMovies"];
        $movieToDelete = null;
        foreach ($movies as $movie) {
            if ($movie["id"] === $id) {
                $movieToDelete = $movie;
                break;
            }
        }
        if ($movieToDelete !== null) {
            $hasBooking = false;
            foreach ($bookings as $booking) {
                if ($booking[2] === $movieToDelete["title"] && $booking[5] !== "Cancelled") {
                    $hasBooking = true;
                    break;
                }
            }
            if ($hasBooking) {
                $message = "This movie has bookings and cannot be deleted.";
            } else {
                $_SESSION["adminMovies"] = array_values(array_filter($movies, function ($movie) use ($id) {
                    return $movie["id"] !== $id;
                }));
                $message = "Movie removed.";
            }
        }
    }
}

$movies = $_SESSION["adminMovies"];
$editingMovie = null;
if (isset($_GET["edit"])) {
    foreach ($movies as $movie) {
        if ($movie["id"] === $_GET["edit"]) {
            $editingMovie = $movie;
            break;
        }
    }
}
if ($editingMovie !== null && $_SERVER["REQUEST_METHOD"] !== "POST") {
    $title = $editingMovie["title"];
    $language = $editingMovie["language"];
    $movieShowtime = $editingMovie["showtime"];
    $editId = $editingMovie["id"];
}
$pageTitles = [
    "dashboard" => "Admin Dashboard",
    "movies" => "Movie Management",
    "showtimes" => "Showtimes",
    "bookings" => "Bookings"
];

$navLinks = "";
foreach ($pageTitles as $key => $label) {
    $active = $view === $key ? "active" : "";
    $linkLabel = $key === "dashboard" ? "Dashboard" : $label;
    $navLinks .= '<a class="nav-btn ' . $active . '" href="?view=' . h($key) . '">' . h($linkLabel) . '</a>';
}

$movieRows = "";
foreach ($movies as $movie) {
    $id = h($movie["id"]);
    $movieRows .= '<tr><td>' . h($movie["title"]) . '</td><td>' . h($movie["language"]) . '</td><td>' .
        h($movie["showtime"] ?: "Not set") . '</td><td><a class="edit-btn" href="?view=movies&amp;edit=' . $id .
        '">Edit</a><form class="inline-form" method="post" action="?view=movies"><input type="hidden" name="view" value="movies">' .
        '<input type="hidden" name="action" value="delete_movie"><input type="hidden" name="movieId" value="' . $id .
        '"><button class="delete-btn" type="submit">Delete</button></form></td></tr>';
}
if ($movieRows === "") {
    $movieRows = '<tr><td colspan="4">No movies available.</td></tr>';
}

$showtimeRows = "";
foreach ($showtimes as $row) {
    $showtimeRows .= "<tr>";
    foreach ($row as $cell) {
        $showtimeRows .= "<td>" . h($cell) . "</td>";
    }
    $showtimeRows .= "</tr>";
}
$bookingRows = "";
foreach ($bookings as $row) {
    $bookingRows .= "<tr>";
    foreach ($row as $cell) {
        $bookingRows .= "<td>" . h($cell) . "</td>";
    }
    $bookingRows .= "</tr>";
}

echo renderTemplate(__DIR__ . "/admin_view.php", [
    "NAV_LINKS" => $navLinks,
    "PAGE_TITLE" => h($pageTitles[$view]),
    "DASHBOARD_HIDDEN" => $view === "dashboard" ? "" : "hidden",
    "MOVIES_HIDDEN" => $view === "movies" ? "" : "hidden",
    "SHOWTIMES_HIDDEN" => $view === "showtimes" ? "" : "hidden",
    "BOOKINGS_HIDDEN" => $view === "bookings" ? "" : "hidden",
    "MOVIE_COUNT" => (string) count($movies),
    "NOTICE" => $message !== "" ? '<p class="notice">' . h($message) . '</p>' : "",
    "FORM_HEADING" => $editId !== "" ? "Edit Movie" : "Add a Movie",
    "EDIT_ID" => h($editId),
    "TITLE" => h($title),
    "TITLE_ERROR" => h($titleError),
    "LANGUAGE" => h($language),
    "LANGUAGE_ERROR" => h($languageError),
    "MOVIE_SHOWTIME" => h($movieShowtime),
    "SUBMIT_LABEL" => $editId !== "" ? "Update Movie" : "Add Movie",
    "CANCEL_EDIT" => $editId !== "" ? '<a class="secondary-btn" href="?view=movies">Cancel Edit</a>' : "",
    "MOVIE_ROWS" => $movieRows,
    "SHOWTIME_ROWS" => $showtimeRows,
    "BOOKING_ROWS" => $bookingRows
]);
