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

$movies = [
    ["id" => 1, "title" => "Interstellar", "language" => "English", "duration" => 169, "genre" => ["Sci-Fi", "Drama"], "rating" => "U", "image" => "../images/interstellar.jpg", "city" => "Dhaka", "time" => "afternoon", "status" => "now"],
    ["id" => 2, "title" => "Oppenheimer", "language" => "English", "duration" => 180, "genre" => ["Drama", "History"], "rating" => "A", "image" => "../images/oppenheimer.jpg", "city" => "Dhaka", "time" => "evening", "status" => "now"],
    ["id" => 3, "title" => "Parasite", "language" => "Korean", "duration" => 132, "genre" => ["Thriller", "Drama"], "rating" => "A", "image" => "../images/parasite.jpg", "city" => "Sylhet", "time" => "night", "status" => "now"],
    ["id" => 4, "title" => "Dune", "language" => "English", "duration" => 155, "genre" => ["Sci-Fi", "Adventure"], "rating" => "U", "image" => "../images/dune.jpg", "city" => "Dhaka", "time" => "afternoon", "status" => "now"],
    ["id" => 5, "title" => "Inception", "language" => "English", "duration" => 148, "genre" => ["Sci-Fi", "Action"], "rating" => "A", "image" => "../images/inception.jpg", "city" => "Chittagong", "time" => "morning", "status" => "now"],
    ["id" => 6, "title" => "The Dark Knight", "language" => "English", "duration" => 152, "genre" => ["Action", "Crime"], "rating" => "A", "image" => "../images/dark-knight.jpg", "city" => "Dhaka", "time" => "night", "status" => "now"],
    ["id" => 7, "title" => "Avatar", "language" => "English", "duration" => 162, "genre" => ["Sci-Fi", "Adventure"], "rating" => "U", "image" => "../images/avatar.jpg", "city" => "Sylhet", "time" => "evening", "status" => "now"],
    ["id" => 8, "title" => "Avengers Endgame", "language" => "English", "duration" => 181, "genre" => ["Action", "Superhero"], "rating" => "U", "image" => "../images/endgame.jpg", "city" => "Chittagong", "time" => "afternoon", "status" => "now"],
    ["id" => 9, "title" => "Avengers: Doomsday", "language" => "English", "duration" => 140, "genre" => ["Action", "Adventure"], "rating" => "U", "image" => "../images/doomsday.jpg", "city" => "Dhaka", "time" => "evening", "status" => "soon"],
    ["id" => 10, "title" => "God Valley", "language" => "Japanese", "duration" => 150, "genre" => ["Action", "Crime"], "rating" => "A", "image" => "../images/godValley.jpg", "city" => "Sylhet", "time" => "night", "status" => "soon"],
    ["id" => 11, "title" => "Dune: Part Three", "language" => "English", "duration" => 148, "genre" => ["Action", "Drama"], "rating" => "A", "image" => "../images/dune3.jpg", "city" => "Dhaka", "time" => "afternoon", "status" => "soon"]
];

if (!isset($_SESSION["cinebookCart"])) {
    $_SESSION["cinebookCart"] = [];
}
$cart = $_SESSION["cinebookCart"];
$message = "";
$view = $_GET["view"] ?? $_POST["view"] ?? "now";
if (!in_array($view, ["now", "soon", "cart", "details"], true)) {
    $view = "now";
}
$listView = $_GET["list"] ?? $_POST["list"] ?? "now";
if (!in_array($listView, ["now", "soon"], true)) {
    $listView = "now";
}
$search = trim($_GET["search"] ?? "");
$city = $_GET["city"] ?? "";
$slot = $_GET["slot"] ?? "";

$movieById = function ($id) use ($movies) {
    foreach ($movies as $movie) {
        if ($movie["id"] === (int) $id) {
            return $movie;
        }
    }
    return null;
};

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $id = (int) ($_POST["movieId"] ?? 0);
    if ($action === "add" || $action === "buy") {
        $selected = $movieById($id);
        if ($selected !== null) {
            if (in_array($id, $cart, true)) {
                $message = "This movie is already in your cart.";
            } else {
                $cart[] = $id;
                $_SESSION["cinebookCart"] = $cart;
                $message = $selected["title"] . " added to your cart.";
            }
            if ($action === "buy") {
                $view = "cart";
            } else {
                $view = "details";
            }
            $listView = $_POST["list"] ?? "now";
        }
    } elseif ($action === "remove") {
        $cart = array_values(array_filter($cart, function ($cartId) use ($id) {
            return $cartId !== $id;
        }));
        $_SESSION["cinebookCart"] = $cart;
        $view = "cart";
    } elseif ($action === "checkout") {
        $view = "cart";
        $message = "Checkout will be available later.";
    }
}

$selectedMovie = $view === "details" ? $movieById($_GET["movie"] ?? $_POST["movieId"] ?? 0) : null;
if ($view === "details" && $selectedMovie === null) {
    $view = $listView;
}

$displayMovies = [];
foreach ($movies as $movie) {
    if ($view === "soon") {
        if ($movie["status"] === "soon") {
            $displayMovies[] = $movie;
        }
    } elseif ($view === "now" && $movie["status"] === "now") {
        $matchesSearch = $search === "" || stripos($movie["title"], $search) !== false;
        $matchesCity = $city === "" || $movie["city"] === $city;
        $matchesTime = $slot === "" || $movie["time"] === $slot;
        if ($matchesSearch && $matchesCity && $matchesTime) {
            $displayMovies[] = $movie;
        }
    }
}

$heading = $view === "soon" ? "Coming Soon" : ($view === "cart" ? "My Cart" : ($view === "details" && $selectedMovie ? $selectedMovie["title"] : "Now Showing"));
$navLinks = '<a class="nav-btn ' . ($view === "now" ? "active" : "") . '" href="?view=now">▶ Now Showing</a>' .
    '<a class="nav-btn ' . ($view === "soon" ? "active" : "") . '" href="?view=soon">▣ Coming Soon</a>' .
    '<a class="nav-btn ' . ($view === "cart" ? "active" : "") . '" href="?view=cart">🛒 Cart (' . count($cart) . ')</a>';

$content = "";
if ($view === "now") {
    $cityOptions = '<option value="">All locations</option>';
    foreach (["Dhaka", "Chittagong", "Sylhet"] as $option) {
        $selected = $city === $option ? "selected" : "";
        $cityOptions .= '<option value="' . h($option) . '" ' . $selected . '>' . h($option) . '</option>';
    }
    $timeOptions = '<option value="">All times</option>';
    foreach (["morning" => "Morning", "afternoon" => "Afternoon", "evening" => "Evening", "night" => "Night"] as $value => $label) {
        $selected = $slot === $value ? "selected" : "";
        $timeOptions .= '<option value="' . h($value) . '" ' . $selected . '>' . h($label) . '</option>';
    }
    $content .= '<form class="filter-box" method="get" action="user.php"><input type="hidden" name="view" value="now">' .
        '<div class="form-group"><label for="search">Search by Title</label><input type="text" id="search" name="search" value="' .
        h($search) . '" placeholder="Movie title"></div><div class="form-group"><label for="city">Location</label><select id="city" name="city">' .
        $cityOptions . '</select></div><div class="form-group"><label for="slot">Time</label><select id="slot" name="slot">' .
        $timeOptions . '</select></div><button class="search-btn" type="submit">Search</button></form>';
}

if ($view === "now" || $view === "soon") {
    $movieCards = "";
    foreach ($displayMovies as $movie) {
        $id = h((string) $movie["id"]);
        $movieLink = "?view=details&amp;movie=" . $id . "&amp;list=" . h($view);
        $genreTags = "";
        foreach ($movie["genre"] as $genre) {
            $genreTags .= "<span>" . h($genre) . "</span>";
        }
        $movieCards .= '<article class="movie-card"><a class="poster" href="' . $movieLink . '">' .
            '<img src="' . h($movie["image"]) . '" alt="' . h($movie["title"]) . '">' .
            '<span class="badges"><span class="badge">' . h($movie["rating"]) . '</span><span class="badge red-badge">2D</span></span></a>' .
            '<h3><a href="' . $movieLink . '">' . h($movie["title"]) . '</a></h3><div class="tags">' . $genreTags .
            '</div><p class="movie-info">' . h($movie["language"]) . ' / ' . h((string) $movie["duration"]) . ' min</p></article>';
    }
    if ($movieCards === "") {
        $movieCards = "<p>No movies found.</p>";
    }
    $content .= '<section class="movies">' . $movieCards . '</section>';
} elseif ($view === "details" && $selectedMovie !== null) {
    $content .= '<section class="details-box visible-box"><h2>' . h($selectedMovie["title"]) . '</h2>' .
        '<img src="' . h($selectedMovie["image"]) . '" alt="' . h($selectedMovie["title"]) . '">' .
        '<p>Language: ' . h($selectedMovie["language"]) . '</p><p>Duration: ' . h((string) $selectedMovie["duration"]) .
        ' minutes</p><p>Genre: ' . h(implode(", ", $selectedMovie["genre"])) . '</p><p>Rating: ' . h($selectedMovie["rating"]) .
        '</p><form class="inline-form" method="post"><input type="hidden" name="view" value="details"><input type="hidden" name="list" value="' .
        h($listView) . '"><input type="hidden" name="movieId" value="' . h((string) $selectedMovie["id"]) .
        '"><button class="add-btn" name="action" value="add">Add to Cart</button><button class="buy-btn" name="action" value="buy">Buy Now</button></form>' .
        '<a class="back-btn" href="?view=' . h($listView) . '">Back</a></section>';
} else {
    $cartItems = "";
    foreach ($cart as $cartId) {
        $cartMovie = $movieById($cartId);
        if ($cartMovie === null) {
            continue;
        }
        $id = h((string) $cartMovie["id"]);
        $cartItems .= '<article class="cart-item"><img src="' . h($cartMovie["image"]) . '" alt="' .
            h($cartMovie["title"]) . '"><div class="cart-details"><h3>' . h($cartMovie["title"]) . '</h3><p>' .
            h($cartMovie["language"]) . '</p><div class="cart-actions"><form method="post"><input type="hidden" name="view" value="cart">' .
            '<input type="hidden" name="movieId" value="' . $id . '"><button class="remove-btn" name="action" value="remove">Remove</button></form>' .
            '<form method="post"><input type="hidden" name="view" value="cart"><input type="hidden" name="movieId" value="' .
            $id . '"><button class="buy-btn" name="action" value="checkout">Buy Now</button></form></div></div></article>';
    }
    if ($cartItems === "") {
        $cartItems = "<h3>Your cart is empty.</h3>";
    }
    $content .= '<section class="cart-box visible-box">' . $cartItems . '</section>';
}

echo renderTemplate(__DIR__ . "/user_view.php", [
    "NAV_LINKS" => $navLinks,
    "HEADING" => h($heading),
    "NOTICE" => $message !== "" ? '<p class="notice">' . h($message) . '</p>' : "",
    "CONTENT" => $content
]);
