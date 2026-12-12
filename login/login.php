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

require_once __DIR__ . "/../config.php";

$email = "";
$emailError = "";
$passwordError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    if ($email === "") {
        $emailError = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email address.";
    }

    if ($password === "") {
        $passwordError = "Password is required.";
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must be at least 8 characters.";
    }

    if ($emailError === "" && $passwordError === "") {
        $demoAccounts = [
            "user@gmail.com" => ["password" => "userpass", "role" => "user", "path" => "../user/user.php"],
            "admin@gmail.com" => ["password" => "adminpass", "role" => "admin", "path" => "../admin/admin.php"],
            "super@gmail.com" => ["password" => "sadminpass", "role" => "superadmin", "path" => "../superAdmin/superadmin.php"]
        ];

        $account = null;
        if (isset($demoAccounts[$email]) && $demoAccounts[$email]["password"] === $password) {
            $account = $demoAccounts[$email];
        } else {
            $stmt = $conn->prepare("SELECT password_hash FROM users WHERE email = ?");
            if (!$stmt) {
                die("Database query failed: " . $conn->error);
            }
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->bind_result($passwordHash);
            if ($stmt->fetch() && (password_verify($password, $passwordHash) || hash_equals($passwordHash, $password))) {
                $account = ["role" => "user", "path" => "../user/user.php"];
                if (!password_verify($password, $passwordHash)) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $upgrade = $conn->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
                    if (!$upgrade) {
                        die("Database query failed: " . $conn->error);
                    }
                    $upgrade->bind_param("ss", $newHash, $email);
                    $upgrade->execute();
                    $upgrade->close();
                }
            }
            $stmt->close();
        }

        if ($account === null) {
            $passwordError = "Wrong email or password.";
        } else {
            session_regenerate_id(true);
            $_SESSION["cbRole"] = $account["role"];
            header("Location: " . $account["path"]);
            exit;
        }
    }
}

echo renderTemplate(__DIR__ . "/login_view.php", [
    "EMAIL" => h($email),
    "EMAIL_CLASS" => $emailError !== "" ? "errorBorder" : "",
    "EMAIL_ERROR" => h($emailError),
    "PASSWORD_CLASS" => $passwordError !== "" ? "errorBorder" : "",
    "PASSWORD_ERROR" => h($passwordError)
]);
