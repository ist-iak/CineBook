<?php
session_start();
require_once __DIR__ . "/../model/userModel.php";
require_once __DIR__ . "/../model/hallModel.php";
require_once __DIR__ . "/../model/movieModel.php";
require_once __DIR__ . "/../model/bookingModel.php";

if (($_SESSION["role"] ?? "") !== "superadmin") {
    header("Location: login.php");
    exit();
}

$errors = $_SESSION["errors"] ?? [];
$success = $_SESSION["success"] ?? "";
unset($_SESSION["errors"], $_SESSION["success"]);

$page = $_GET["page"] ?? "dashboard";
if (!in_array($page, ["dashboard", "halls", "admins"], true)) {
    $page = "dashboard";
}

if ($page === "halls") {
    $pageTitle = "Cinema Halls";
} elseif ($page === "admins") {
    $pageTitle = "Administrators";
} else {
    $pageTitle = "Dashboard Overview";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook - Super Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/superadmin.css">
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-icon">🎬</span>
            <span>Cine<span class="brand-red">Book</span></span>
        </div>

        <nav class="navigation">
            <form method="GET" action="superadmin.php" class="nav-form">
                <button type="submit" name="page" value="dashboard" class="nav-btn <?php echo ($page === 'dashboard') ? 'active' : ''; ?>">▦ Dashboard</button>
                <button type="submit" name="page" value="halls" class="nav-btn <?php echo ($page === 'halls') ? 'active' : ''; ?>">▣ Cinema Halls</button>
                <button type="submit" name="page" value="admins" class="nav-btn <?php echo ($page === 'admins') ? 'active' : ''; ?>">♙ Admins</button>
            </form>
        </nav>

       <div class="sidebar-bottom">
    <p>Super Admin Dashboard</p>
    <span>Manage your CineBook platform</span><br>
    <a class="logout-link" href="../controller/loginController.php?action=logout">Logout</a>
</div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <div>
                    <p class="eyebrow">CINEBOOK MANAGEMENT</p>
                    <h1 id="pageTitle"><?php echo htmlspecialchars($pageTitle); ?></h1>
                </div>
            </div>
        </header>

        <?php if ($page === "dashboard"): ?>
        <section class="page-section">
            <div class="welcome">
                <div>
                    <p class="eyebrow">WELCOME TO CINEBOOK</p>
                    <h2>System Overview</h2>
                    <p>Manage cinema halls and monitor your platform.</p>
                </div>
                <span class="welcome-icon">🎟️</span>
            </div>

            <div class="stats">
                <div class="stat"><div class="stat-top">Customers <span class="stat-icon">♙</span></div><b><?php echo countUsersByRole("user"); ?></b></div>
                <div class="stat"><div class="stat-top">Cinema Halls <span class="stat-icon">▣</span></div><b><?php echo countHalls(); ?></b></div>
                <div class="stat"><div class="stat-top">Movies <span class="stat-icon">▧</span></div><b><?php echo countMovies(); ?></b></div>
                <div class="stat"><div class="stat-top">Earnings (10%) <span class="stat-icon">৳</span></div><b>Tk <?php echo round(getRevenue() * 0.1); ?></b></div>
            </div>

            <div class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Quick Actions</h2>
                        <p>Choose what you want to manage.</p>
                    </div>
                </div>
                <form method="GET" action="superadmin.php" class="nav-form">
                    <div class="quick-actions">
                        <button type="submit" name="page" value="halls" class="action-card">
                            <span>＋</span>
                            <strong>Manage Cinema Halls</strong>
                            <small>Add new halls or review existing halls.</small>
                        </button>
                        <button type="submit" name="page" value="admins" class="action-card">
                            <span>♙</span>
                            <strong>View Admins</strong>
                            <small>See the administrators registered in the system.</small>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <?php elseif ($page === "halls"): ?>
        <?php $halls = getHalls(); ?>
        <section class="page-section">
            <div class="content-grid">
                <div class="panel">
                    <div class="panel-heading">
                        <div>
                            <h2>Add a Cinema Hall</h2>
                            <p>Enter the details of the new cinema hall.</p>
                        </div>
                    </div>

                    <form method="POST" action="../controller/hallController.php" novalidate>
                        <input type="hidden" name="action" value="add">
                        <div class="form-group">
                            <label for="hallName">Hall name</label>
                            <input type="text" id="hallName" name="hallName" placeholder="Enter hall name"
                                class="<?php echo isset($errors["hallName"]) ? 'errorBorder' : ''; ?>">
                            <span class="error"><?php echo htmlspecialchars($errors["hallName"] ?? ""); ?></span>
                        </div>

                        <div class="form-group">
                            <label for="city">City</label>
                            <select id="city" name="city" class="<?php echo isset($errors["city"]) ? 'errorBorder' : ''; ?>">
                                <option value="">Select a city</option>
                                <?php foreach (["Dhaka", "Chittagong", "Sylhet", "Rajshahi", "Khulna"] as $c): ?>
                                    <option value="<?php echo $c; ?>"><?php echo $c; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="error"><?php echo htmlspecialchars($errors["city"] ?? ""); ?></span>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="total">Total seats</label>
                                <input type="text" id="total" name="total" placeholder="1 to 500"
                                    class="<?php echo isset($errors["total"]) ? 'errorBorder' : ''; ?>">
                                <span class="error"><?php echo htmlspecialchars($errors["total"] ?? ""); ?></span>
                            </div>
                            <div class="form-group">
                                <label for="vip">VIP seats</label>
                                <input type="text" id="vip" name="vip" placeholder="0 to total"
                                    class="<?php echo isset($errors["vip"]) ? 'errorBorder' : ''; ?>">
                                <span class="error"><?php echo htmlspecialchars($errors["vip"] ?? ""); ?></span>
                            </div>
                        </div>

                        <?php if ($success !== ""): ?>
                            <p class="result"><?php echo htmlspecialchars($success); ?></p>
                        <?php endif; ?>
                        <?php if (isset($errors["general"])): ?>
                            <span class="error"><?php echo htmlspecialchars($errors["general"]); ?></span>
                        <?php endif; ?>
                        <button type="submit" class="primary-btn">＋ Add Hall</button>
                    </form>
                </div>

                <div class="panel info-panel">
                    <div class="info-icon">🏢</div>
                    <h2>Hall Management</h2>
                    <p>Keep track of cinema locations and seat capacity from one place.</p>
                    <div class="info-note">A hall with existing bookings cannot be deleted.</div>
                </div>
            </div>

            <div class="panel table-panel">
                <div class="panel-heading">
                    <div>
                        <h2>Registered Halls</h2>
                        <p>All cinema halls in the system.</p>
                    </div>
                    <span class="count-pill"><?php echo count($halls); ?> halls</span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>HALL NAME</th><th>CITY</th><th>TOTAL SEATS</th><th>VIP SEATS</th><th>ACTION</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($halls)): ?>
                                <tr><td colspan="5" class="empty-row">No halls have been added yet.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($halls as $h): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($h["name"]); ?></strong></td>
                                <td><?php echo htmlspecialchars($h["city"]); ?></td>
                                <td><?php echo (int)$h["total_seats"]; ?></td>
                                <td><?php echo (int)$h["vip_seats"]; ?></td>
                                <td>
                                    <form method="POST" action="../controller/hallController.php" class="inline-form">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int)$h["id"]; ?>">
                                        <button type="submit" class="small-btn">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <?php else: ?>
        <?php $admins = getUsersByRole("admin"); ?>
        <section class="page-section">
            <div class="panel table-panel">
                <div class="panel-heading">
                    <div>
                        <h2>Registered Admins</h2>
                        <p>Administrators registered in the system.</p>
                    </div>
                    <span class="count-pill"><?php echo count($admins); ?> admins</span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>NAME</th><th>EMAIL</th><th>GENDER</th><th>JOINED</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($admins)): ?>
                                <tr><td colspan="4" class="empty-row">No administrators registered yet.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($admins as $a): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($a["full_name"]); ?></strong></td>
                                <td><?php echo htmlspecialchars($a["email"]); ?></td>
                                <td><?php echo htmlspecialchars($a["gender"]); ?></td>
                                <td><?php echo htmlspecialchars(date("M d, Y", strtotime($a["created_at"]))); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <?php endif; ?>
    </main>
</body>
</html>
