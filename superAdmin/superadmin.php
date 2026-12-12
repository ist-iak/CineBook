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

if (!isset($_SESSION["superAdminData"])) {
    $_SESSION["superAdminData"] = [
        "users" => [
            ["id" => 1, "name" => "Hall Admin", "email" => "admin@cinebook.com", "phone" => "01700000002", "status" => "Active"],
            ["id" => 2, "name" => "City Cinema Admin", "email" => "city@cinebook.com", "phone" => "01800000004", "status" => "Active"]
        ],
        "halls" => [
            ["id" => 1, "name" => "Star Cineplex", "city" => "Dhaka", "total" => 120, "vip" => 30, "bookings" => 12],
            ["id" => 2, "name" => "Navana Hall", "city" => "Chittagong", "total" => 100, "vip" => 25, "bookings" => 0],
            ["id" => 3, "name" => "Surma Cinema", "city" => "Sylhet", "total" => 75, "vip" => 15, "bookings" => 0]
        ],
        "movies" => [
            ["id" => 1, "title" => "Interstellar"],
            ["id" => 2, "title" => "Oppenheimer"],
            ["id" => 3, "title" => "Parasite"]
        ],
        "bookings" => [
            ["id" => 1, "amount" => 1200, "status" => "Confirmed"],
            ["id" => 2, "amount" => 800, "status" => "Confirmed"],
            ["id" => 3, "amount" => 500, "status" => "Cancelled"]
        ]
    ];
}

$data = $_SESSION["superAdminData"];
$view = $_GET["view"] ?? $_POST["view"] ?? "dashboard";
if (!in_array($view, ["dashboard", "halls", "admins"], true)) {
    $view = "dashboard";
}
$hallName = trim($_POST["hallName"] ?? "");
$city = trim($_POST["city"] ?? "");
$total = trim($_POST["total"] ?? "");
$vip = trim($_POST["vip"] ?? "");
$errors = ["hallName" => "", "city" => "", "total" => "", "vip" => ""];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    if ($action === "add_hall") {
        if ($hallName === "") {
            $errors["hallName"] = "Hall name is required.";
        } elseif (!preg_match("/^[A-Za-z0-9 ]{3,60}$/", $hallName)) {
            $errors["hallName"] = "Use 3 to 60 letters, numbers, and spaces.";
        }

        $allowedCities = ["Dhaka", "Chittagong", "Sylhet", "Rajshahi", "Khulna"];
        if (!in_array($city, $allowedCities, true)) {
            $errors["city"] = "Please select a city.";
        }

        if ($total === "" || filter_var($total, FILTER_VALIDATE_INT) === false || (int) $total < 1 || (int) $total > 500) {
            $errors["total"] = "Enter a whole number from 1 to 500.";
        }

        if ($vip === "" || filter_var($vip, FILTER_VALIDATE_INT) === false || (int) $vip < 0) {
            $errors["vip"] = "Enter a whole number, 0 or more.";
        } elseif ($total !== "" && filter_var($total, FILTER_VALIDATE_INT) !== false && (int) $vip > (int) $total) {
            $errors["vip"] = "VIP seats cannot exceed total seats.";
        }

        if (!in_array("", $errors, true)) {
            $message = "Please correct the highlighted fields.";
        } else {
            $ids = array_column($data["halls"], "id");
            $data["halls"][] = [
                "id" => $ids ? max($ids) + 1 : 1,
                "name" => $hallName,
                "city" => $city,
                "total" => (int) $total,
                "vip" => (int) $vip,
                "bookings" => 0
            ];
            $_SESSION["superAdminData"] = $data;
            $hallName = "";
            $city = "";
            $total = "";
            $vip = "";
            $message = "Hall added successfully.";
        }
    } elseif ($action === "delete_hall") {
        $id = (int) ($_POST["hallId"] ?? 0);
        foreach ($data["halls"] as $index => $hall) {
            if ($hall["id"] === $id) {
                if ($hall["bookings"] > 0) {
                    $message = "This hall has bookings and cannot be deleted.";
                } else {
                    array_splice($data["halls"], $index, 1);
                    $_SESSION["superAdminData"] = $data;
                    $message = "Hall removed.";
                }
                break;
            }
        }
    }
}

$gross = 0;
foreach ($data["bookings"] as $booking) {
    if ($booking["status"] !== "Cancelled") {
        $gross += $booking["amount"];
    }
}
$pageTitles = ["dashboard" => "Dashboard Overview", "halls" => "Cinema Halls", "admins" => "Administrators"];

$navLinks = "";
foreach ($pageTitles as $key => $label) {
    $active = $view === $key ? "active" : "";
    $prefix = $key === "dashboard" ? "▦ " : ($key === "halls" ? "▣ " : "♙ ");
    $navLinks .= '<a class="nav-btn ' . $active . '" href="?view=' . h($key) . '">' . $prefix . h($label) . '</a>';
}

$cityOptions = '<option value="">Select a city</option>';
foreach (["Dhaka", "Chittagong", "Sylhet", "Rajshahi", "Khulna"] as $option) {
    $selected = $city === $option ? "selected" : "";
    $cityOptions .= '<option value="' . h($option) . '" ' . $selected . '>' . h($option) . '</option>';
}

$hallRows = "";
foreach ($data["halls"] as $hall) {
    $hallRows .= '<tr><td><strong>' . h($hall["name"]) . '</strong></td><td>' . h($hall["city"]) .
        '</td><td>' . h((string) $hall["total"]) . '</td><td>' . h((string) $hall["vip"]) .
        '</td><td><form method="post" action="?view=halls"><input type="hidden" name="view" value="halls">' .
        '<input type="hidden" name="action" value="delete_hall"><input type="hidden" name="hallId" value="' .
        h((string) $hall["id"]) . '"><button class="small-btn" type="submit">Delete</button></form></td></tr>';
}
if ($hallRows === "") {
    $hallRows = '<tr><td colspan="5" class="empty-row">No halls have been added yet.</td></tr>';
}

$adminRows = "";
foreach ($data["users"] as $admin) {
    $adminRows .= '<tr><td><strong>' . h($admin["name"]) . '</strong></td><td>' . h($admin["email"]) .
        '</td><td>' . h($admin["phone"]) . '</td><td><span class="status">' .
        h($admin["status"]) . '</span></td></tr>';
}
if ($adminRows === "") {
    $adminRows = '<tr><td colspan="4" class="empty-row">No administrators registered yet.</td></tr>';
}

echo renderTemplate(__DIR__ . "/superadmin_view.php", [
    "NAV_LINKS" => $navLinks,
    "PAGE_TITLE" => h($pageTitles[$view]),
    "DASHBOARD_HIDDEN" => $view === "dashboard" ? "" : "hidden",
    "HALLS_HIDDEN" => $view === "halls" ? "" : "hidden",
    "ADMINS_HIDDEN" => $view === "admins" ? "" : "hidden",
    "USER_COUNT" => (string) count($data["users"]),
    "HALL_COUNT" => (string) count($data["halls"]),
    "MOVIE_COUNT" => (string) count($data["movies"]),
    "EARNINGS" => h((string) round($gross * 0.1)),
    "NOTICE" => $message !== "" ? '<p class="result">' . h($message) . '</p>' : "",
    "HALL_NAME" => h($hallName),
    "HALL_NAME_CLASS" => $errors["hallName"] !== "" ? "errorBorder" : "",
    "HALL_NAME_ERROR" => h($errors["hallName"]),
    "CITY_OPTIONS" => $cityOptions,
    "CITY_CLASS" => $errors["city"] !== "" ? "errorBorder" : "",
    "CITY_ERROR" => h($errors["city"]),
    "TOTAL" => h($total),
    "TOTAL_CLASS" => $errors["total"] !== "" ? "errorBorder" : "",
    "TOTAL_ERROR" => h($errors["total"]),
    "VIP" => h($vip),
    "VIP_CLASS" => $errors["vip"] !== "" ? "errorBorder" : "",
    "VIP_ERROR" => h($errors["vip"]),
    "HALL_ROWS" => $hallRows,
    "ADMIN_ROWS" => $adminRows
]);
