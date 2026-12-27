<?php
session_start();
require_once __DIR__ . "/../model/movieModel.php";

if (($_SESSION["role"] ?? "") !== "user") {
    header("Location: login.php");
    exit();
}

$errors = $_SESSION["errors"] ?? [];
$success = $_SESSION["success"] ?? "";
unset($_SESSION["errors"], $_SESSION["success"]);

$cart = $_SESSION["cart"] ?? [];

$page = $_GET["page"] ?? "now";
if (!in_array($page, ["now", "soon", "cart"], true)) {
    $page = "now";
}

$search = trim($_GET["search"] ?? "");
$city = trim($_GET["city"] ?? "");
$slot = trim($_GET["slot"] ?? "");

$movieId = (int)($_GET["movie"] ?? 0);
$details = ($movieId > 0) ? getMovieById($movieId) : null;

if ($details !== null) {
    $pageTitle = $details["title"];
} elseif ($page === "cart") {
    $pageTitle = "My Cart";
} elseif ($page === "soon") {
    $pageTitle = "Coming Soon";
} else {
    $pageTitle = "Now Showing";
}

$movies = [];
$cartMovies = [];
if ($details === null && $page === "now") {
    $movies = searchMovies("now", $search, $city, $slot);
} elseif ($details === null && $page === "soon") {
    $movies = searchMovies("soon", "", "", "");
} elseif ($details === null && $page === "cart") {
    foreach ($cart as $cartId) {
        $cartMovie = getMovieById((int)$cartId);
        if ($cartMovie !== null) {
            $cartMovies[] = $cartMovie;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook - Movies</title>
    <link rel="stylesheet" href="../assets/css/user.css">
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="logo">
                <span class="logo-icon">🎬</span>
                <span>Cine<span class="red">Book</span></span>
            </div>
            <nav>
                <form method="GET" action="user.php" class="nav-form">
                    <button type="submit" name="page" value="now" class="nav-btn <?php echo ($details === null && $page === 'now') ? 'active' : ''; ?>">▶ Now Showing</button>
                    <button type="submit" name="page" value="soon" class="nav-btn <?php echo ($details === null && $page === 'soon') ? 'active' : ''; ?>">▣ Coming Soon</button>
                    <button type="submit" name="page" value="cart" class="nav-btn <?php echo ($details === null && $page === 'cart') ? 'active' : ''; ?>">🛒 Cart (<span id="cartCount"><?php echo count($cart); ?></span>)</button>
                </form>
            </nav>
            <div class="sidebar-bottom">
                <p>Enjoy your movie, <?php echo htmlspecialchars($_SESSION["name"] ?? ""); ?>!</p>
                <a class="logout-link" href="../controller/loginController.php?action=logout">Logout</a>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <h2 id="pageTitle"><?php echo htmlspecialchars($pageTitle); ?></h2>
            </header>

            <?php if ($success !== ""): ?>
                <p class="flash-success"><?php echo htmlspecialchars($success); ?></p>
            <?php endif; ?>
            <?php if (isset($errors["general"])): ?>
                <p class="flash-error"><?php echo htmlspecialchars($errors["general"]); ?></p>
            <?php endif; ?>

            <?php if ($details !== null): ?>
                <section class="details-box show">
                    <h2><?php echo htmlspecialchars($details["title"]); ?></h2>
                    <?php if ($details["image"] !== ""): ?>
                        <img src="../assets/images/<?php echo htmlspecialchars($details["image"]); ?>" alt="<?php echo htmlspecialchars($details["title"]); ?>">
                    <?php endif; ?>
                    <p>Language: <?php echo htmlspecialchars($details["language"]); ?></p>
                    <p>Duration: <?php echo (int)$details["duration"]; ?> minutes</p>
                    <p>Genre: <?php echo htmlspecialchars($details["genre"]); ?></p>
                    <p>Rating: <?php echo htmlspecialchars($details["rating"]); ?></p>

                    <form method="POST" action="../controller/cartController.php" class="inline-form">
                        <input type="hidden" name="id" value="<?php echo (int)$details["id"]; ?>">
                        <button type="submit" name="action" value="add" class="add-btn">Add to Cart</button>
                        <button type="submit" name="action" value="buy" class="buy-btn">Buy Now</button>
                    </form>
                    <a class="back-btn back-link" href="user.php?page=<?php echo ($details["status"] === "soon") ? "soon" : "now"; ?>">Back</a>
                </section>

            <?php elseif ($page === "cart"): ?>
                <section class="cart-box show">
                    <?php if (empty($cartMovies)): ?>
                        <h3>Your cart is empty.</h3>
                    <?php else: ?>
                        <?php foreach ($cartMovies as $m): ?>
                            <div class="cart-item">
                                <?php if ($m["image"] !== ""): ?>
                                    <img src="../assets/images/<?php echo htmlspecialchars($m["image"]); ?>" alt="<?php echo htmlspecialchars($m["title"]); ?>">
                                <?php endif; ?>
                                <div class="cart-details">
                                    <h3><?php echo htmlspecialchars($m["title"]); ?></h3>
                                    <p><?php echo htmlspecialchars($m["language"]); ?></p>
                                    <div class="cart-actions">
                                        <form method="POST" action="../controller/cartController.php" class="inline-form">
                                            <input type="hidden" name="id" value="<?php echo (int)$m["id"]; ?>">
                                            <button type="submit" name="action" value="remove" class="remove-btn">Remove</button>
                                            <button type="submit" name="action" value="checkout" class="buy-btn">Buy Now</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </section>

            <?php else: ?>
                <?php if ($page === "now"): ?>
                    <form method="GET" action="user.php" class="filter-box">
                        <input type="hidden" name="page" value="now">
                        <div class="form-group">
                            <label for="search">Search by Title</label>
                            <input type="text" id="search" name="search" placeholder="Movie title" value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="form-group">
                            <label for="city">Location</label>
                            <select id="city" name="city">
                                <option value="">All locations</option>
                                <?php foreach (["Dhaka", "Chittagong", "Sylhet"] as $c): ?>
                                    <option value="<?php echo $c; ?>" <?php echo ($city === $c) ? "selected" : ""; ?>><?php echo $c; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="slot">Time</label>
                            <select id="slot" name="slot">
                                <option value="">All times</option>
                                <?php foreach (["morning" => "Morning", "afternoon" => "Afternoon", "evening" => "Evening", "night" => "Night"] as $value => $label): ?>
                                    <option value="<?php echo $value; ?>" <?php echo ($slot === $value) ? "selected" : ""; ?>><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="search-btn">Search</button>
                    </form>
                <?php endif; ?>

                <section class="movies">
                    <?php if (empty($movies)): ?>
                        <p>No movies found.</p>
                    <?php else: ?>
                        <?php foreach ($movies as $m): ?>
                            <div class="movie-card">
                                <div class="poster">
                                    <?php if ($m["image"] !== ""): ?>
                                        <img src="../assets/images/<?php echo htmlspecialchars($m["image"]); ?>" alt="<?php echo htmlspecialchars($m["title"]); ?>">
                                    <?php endif; ?>
                                    <div class="badges">
                                        <span class="badge"><?php echo htmlspecialchars($m["rating"]); ?></span>
                                        <span class="badge red-badge">2D</span>
                                    </div>
                                </div>
                                <h3><a href="user.php?movie=<?php echo (int)$m["id"]; ?>" class="movie-link"><?php echo htmlspecialchars($m["title"]); ?></a></h3>
                                <div class="tags">
                                    <?php foreach (explode(",", $m["genre"]) as $g): ?>
                                        <span><?php echo htmlspecialchars(trim($g)); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <p class="movie-info"><?php echo htmlspecialchars($m["language"]); ?> / <?php echo (int)$m["duration"]; ?> min</p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
