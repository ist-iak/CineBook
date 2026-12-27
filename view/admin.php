<?php
session_start();
require_once __DIR__ . "/../model/movieModel.php";
require_once __DIR__ . "/../model/showtimeModel.php";
require_once __DIR__ . "/../model/bookingModel.php";

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: login.php");
    exit();
}

$errors = $_SESSION["errors"] ?? [];
$success = $_SESSION["success"] ?? "";
unset($_SESSION["errors"], $_SESSION["success"]);

$page = $_GET["page"] ?? "dashboard";
if (!in_array($page, ["dashboard", "movies", "showtimes", "bookings"], true)) {
    $page = "dashboard";
}

$edit = null;
if ($page === "movies" && isset($_GET["edit"])) {
    $edit = getMovieById((int)$_GET["edit"]);
}
$rating = $edit["rating"] ?? "";
$editCity = $edit["city"] ?? "";
$editStatus = $edit["status"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">Cine<span>Book</span></div>
        <p class="side-label">MENU</p>
        <form method="GET" action="admin.php" class="nav-form">
            <button type="submit" name="page" value="dashboard" class="nav-btn <?php echo ($page === 'dashboard') ? 'active' : ''; ?>">Dashboard</button>
            <button type="submit" name="page" value="movies" class="nav-btn <?php echo ($page === 'movies') ? 'active' : ''; ?>">Movies</button>
            <button type="submit" name="page" value="showtimes" class="nav-btn <?php echo ($page === 'showtimes') ? 'active' : ''; ?>">Showtimes</button>
            <button type="submit" name="page" value="bookings" class="nav-btn <?php echo ($page === 'bookings') ? 'active' : ''; ?>">Bookings</button>
        </form>
        <div class="side-bottom">
    <p>Welcome, <?php echo htmlspecialchars($_SESSION["name"] ?? ""); ?>!</p>
    <a class="logout-link" href="../controller/loginController.php?action=logout">Logout</a>
</div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div><span class="top-title">Admin Dashboard</span></div>
        </header>

        <?php if ($page === "dashboard"): ?>
        <section class="page">
            <h1>Dashboard</h1>
            <p class="subtext">Overview of cinema operations</p>
            <div class="stats">
                <div class="stat-card"><span>Movies</span><strong><?php echo countMovies(); ?></strong></div>
                <div class="stat-card"><span>Showtimes</span><strong><?php echo countShowtimes(); ?></strong></div>
                <div class="stat-card"><span>Bookings</span><strong><?php echo countBookings(); ?></strong></div>
                <div class="stat-card"><span>Revenue</span><strong>Tk <?php echo number_format(getRevenue()); ?></strong></div>
            </div>
            <div class="panel">
                <h2>Quick Overview</h2>
                <p>Manage movies and view the current showtime and booking records.</p>
                <form method="GET" action="admin.php" class="nav-form">
                    <div class="quick-actions option-cards">
                        <button type="submit" name="page" value="movies" class="option-card"><span>Manage Movies</span></button>
                        <button type="submit" name="page" value="showtimes" class="option-card"><span>View Showtimes</span></button>
                        <button type="submit" name="page" value="bookings" class="option-card"><span>View Bookings</span></button>
                    </div>
                </form>
            </div>
        </section>

        <?php elseif ($page === "movies"): ?>
        <section class="page">
            <h1>Movie Management</h1>
            <p class="subtext">Add, edit, or remove movies</p>
            <div class="panel">
                <h2><?php echo $edit ? "Edit Movie" : "Add a Movie"; ?></h2>
                <form method="POST" action="../controller/movieController.php" novalidate>
                    <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'add'; ?>">
                    <?php if ($edit): ?>
                        <input type="hidden" name="id" value="<?php echo (int)$edit["id"]; ?>">
                    <?php endif; ?>
                    <div class="form-grid">
                        <div class="field">
                            <label for="title">Movie Title</label>
                            <input id="title" name="title" type="text" placeholder="Enter movie title"
                                value="<?php echo htmlspecialchars($edit["title"] ?? ""); ?>"
                                class="<?php echo isset($errors["title"]) ? 'errorBorder' : ''; ?>">
                            <span class="error"><?php echo htmlspecialchars($errors["title"] ?? ""); ?></span>
                        </div>
                        <div class="field">
                            <label for="language">Language</label>
                            <input id="language" name="language" type="text" placeholder="English"
                                value="<?php echo htmlspecialchars($edit["language"] ?? ""); ?>"
                                class="<?php echo isset($errors["language"]) ? 'errorBorder' : ''; ?>">
                            <span class="error"><?php echo htmlspecialchars($errors["language"] ?? ""); ?></span>
                        </div>
                        <div class="field">
                            <label for="showtime">Showtime</label>
                            <input id="showtime" name="showtime" type="time"
                                value="<?php echo htmlspecialchars(substr($edit["showtime"] ?? "", 0, 5)); ?>"
                                class="<?php echo isset($errors["showtime"]) ? 'errorBorder' : ''; ?>">
                            <span class="error"><?php echo htmlspecialchars($errors["showtime"] ?? ""); ?></span>
                        </div>
                        <div class="field">
                            <label for="duration">Duration (minutes)</label>
                            <input id="duration" name="duration" type="text" placeholder="120"
                                value="<?php echo htmlspecialchars($edit["duration"] ?? ""); ?>"
                                class="<?php echo isset($errors["duration"]) ? 'errorBorder' : ''; ?>">
                            <span class="error"><?php echo htmlspecialchars($errors["duration"] ?? ""); ?></span>
                        </div>
                        <div class="field">
                            <label for="genre">Genre</label>
                            <input id="genre" name="genre" type="text" placeholder="Sci-Fi, Drama"
                                value="<?php echo htmlspecialchars($edit["genre"] ?? ""); ?>"
                                class="<?php echo isset($errors["genre"]) ? 'errorBorder' : ''; ?>">
                            <span class="error"><?php echo htmlspecialchars($errors["genre"] ?? ""); ?></span>
                        </div>
                        <div class="field">
                            <label for="rating">Rating</label>
                            <select id="rating" name="rating" class="<?php echo isset($errors["rating"]) ? 'errorBorder' : ''; ?>">
                                <option value="">-- Select --</option>
                                <option value="U" <?php echo ($rating === "U") ? "selected" : ""; ?>>U</option>
                                <option value="A" <?php echo ($rating === "A") ? "selected" : ""; ?>>A</option>
                            </select>
                            <span class="error"><?php echo htmlspecialchars($errors["rating"] ?? ""); ?></span>
                        </div>
                        <div class="field">
                            <label for="city">Location</label>
                            <select id="city" name="city" class="<?php echo isset($errors["city"]) ? 'errorBorder' : ''; ?>">
                                <option value="">-- Select --</option>
                                <?php foreach (["Dhaka", "Chittagong", "Sylhet"] as $c): ?>
                                    <option value="<?php echo $c; ?>" <?php echo ($editCity === $c) ? "selected" : ""; ?>><?php echo $c; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="error"><?php echo htmlspecialchars($errors["city"] ?? ""); ?></span>
                        </div>
                        <div class="field">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="<?php echo isset($errors["status"]) ? 'errorBorder' : ''; ?>">
                                <option value="">-- Select --</option>
                                <option value="now" <?php echo ($editStatus === "now") ? "selected" : ""; ?>>Now Showing</option>
                                <option value="soon" <?php echo ($editStatus === "soon") ? "selected" : ""; ?>>Coming Soon</option>
                            </select>
                            <span class="error"><?php echo htmlspecialchars($errors["status"] ?? ""); ?></span>
                        </div>
                                                <div class="field">
                            <label for="image">Image file name</label>
                            <input id="image" name="image" type="text" placeholder="poster.jpg"
                                value="<?php echo htmlspecialchars($edit["image"] ?? ""); ?>"
                                class="<?php echo isset($errors["image"]) ? 'errorBorder' : ''; ?>">
                            <span class="error"><?php echo htmlspecialchars($errors["image"] ?? ""); ?></span>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="primary-btn" type="submit"><?php echo $edit ? "Update Movie" : "Add Movie"; ?></button>
                        <?php if ($edit): ?>
                            <a class="secondary-btn" href="admin.php?page=movies">Cancel Edit</a>
                        <?php endif; ?>
                    </div>
                    <?php if ($success !== ""): ?>
                        <p id="result"><?php echo htmlspecialchars($success); ?></p>
                    <?php endif; ?>
                    <?php if (isset($errors["general"])): ?>
                        <span class="error"><?php echo htmlspecialchars($errors["general"]); ?></span>
                    <?php endif; ?>
                </form>
            </div>
            <div class="panel">
                <h2>Movies</h2>
                <div class="table-wrap"><table>
                    <thead><tr><th>Title</th><th>Language</th><th>Showtime</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php foreach (getAllMovies() as $m): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($m["title"]); ?></td>
                            <td><?php echo htmlspecialchars($m["language"]); ?></td>
                            <td><?php echo htmlspecialchars(date("g:i A", strtotime($m["showtime"]))); ?></td>
                            <td>
                                <form method="GET" action="admin.php" class="inline-form">
                                    <input type="hidden" name="page" value="movies">
                                    <button type="submit" name="edit" value="<?php echo (int)$m["id"]; ?>" class="edit-btn">Edit</button>
                                </form>
                                <form method="POST" action="../controller/movieController.php" class="inline-form">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$m["id"]; ?>">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table></div>
            </div>
        </section>

        <?php elseif ($page === "showtimes"): ?>
        <section class="page">
            <h1>Showtimes</h1>
            <p class="subtext">Schedule records</p>
            <div class="panel"><div class="table-wrap"><table>
                <thead><tr><th>Movie</th><th>Cinema Hall</th><th>Date</th><th>Time</th><th>Ticket Price</th></tr></thead>
                <tbody>
                    <?php foreach (getShowtimes() as $s): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($s["title"]); ?></td>
                        <td><?php echo htmlspecialchars($s["hall_name"]); ?></td>
                        <td><?php echo htmlspecialchars(date("M d, Y", strtotime($s["show_date"]))); ?></td>
                        <td><?php echo htmlspecialchars(date("g:i A", strtotime($s["show_time"]))); ?></td>
                        <td>Tk <?php echo number_format($s["price"]); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table></div></div>
        </section>

        <?php else: ?>
        <section class="page">
            <h1>Bookings</h1>
            <p class="subtext">Booking records</p>
            <div class="panel"><div class="table-wrap"><table>
                <thead><tr><th>Booking ID</th><th>Customer</th><th>Movie</th><th>Tickets</th><th>Amount</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach (getBookings() as $b): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($b["booking_code"]); ?></td>
                        <td><?php echo htmlspecialchars($b["customer"]); ?></td>
                        <td><?php echo htmlspecialchars($b["title"]); ?></td>
                        <td><?php echo (int)$b["tickets"]; ?></td>
                        <td>Tk <?php echo number_format($b["amount"]); ?></td>
                        <td><?php echo htmlspecialchars($b["status"]); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table></div></div>
        </section>
        <?php endif; ?>
    </main>
</body>
</html>
