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

$message = "";
$name = "";
$email = "";
$gender = "";
$nameError = "";
$emailError = "";
$passwordError = "";
$genderError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $gender = trim($_POST["gender"] ?? "");

    if ($name === "") {
        $nameError = "Full name is required.";
    } elseif (strlen($name) < 2) {
        $nameError = "Full name must be at least 2 characters.";
    }

    if ($email === "") {
        $emailError = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address.";
    }

    if ($password === "") {
        $passwordError = "Password is required.";
    } elseif (
        strlen($password) < 8 ||
        !preg_match('/[A-Za-z]/', $password) ||
        !preg_match('/\d/', $password)
    ) {
        $passwordError = "Password must be at least 8 characters and include a letter and a number.";
    }

    if ($gender === "") {
        $genderError = "Please select your gender.";
    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $genderError = "Please select a valid gender option.";
    }

    if ($nameError === "" && $emailError === "") {
        $check = $conn->prepare("SELECT id FROM users WHERE full_name = ? OR email = ?");
        if (!$check) {
            die("Database query failed: " . $conn->error);
        }
        $check->bind_param("ss", $name, $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $emailError = "That name or email is already registered.";
        }
        $check->close();
    }

    if ($nameError === "" && $emailError === "" && $passwordError === "" && $genderError === "") {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare(
            "INSERT INTO users (full_name, email, password_hash, gender) VALUES (?, ?, ?, ?)"
        );
        if (!$stmt) {
            die("Database query failed: " . $conn->error);
        }
        $stmt->bind_param("ssss", $name, $email, $passwordHash, $gender);
        if ($stmt->execute()) {
            $message = "Account created successfully. You can now log in.";
            $name = "";
            $email = "";
            $gender = "";
        } else {
            $message = "Could not create the account: " . $stmt->error;
        }
        $stmt->close();
    }
}

$genderOptions = "";
foreach (["Male", "Female", "Other"] as $option) {
    $checked = $gender === $option ? "checked" : "";
    $genderOptions .= '<label><input type="radio" name="gender" value="' . h($option) . '" ' . $checked . '> ' . h($option) . '</label>';
}

echo renderTemplate(__DIR__ . "/registration_view.php", [
    "NAME" => h($name),
    "NAME_CLASS" => $nameError !== "" ? "errorBorder" : "",
    "NAME_ERROR" => h($nameError),
    "EMAIL" => h($email),
    "EMAIL_CLASS" => $emailError !== "" ? "errorBorder" : "",
    "EMAIL_ERROR" => h($emailError),
    "PASSWORD_CLASS" => $passwordError !== "" ? "errorBorder" : "",
    "PASSWORD_ERROR" => h($passwordError),
    "GENDER_OPTIONS" => $genderOptions,
    "GENDER_ERROR" => h($genderError),
    "MESSAGE" => $message !== "" ? '<p class="success">' . h($message) . '</p>' : ""
]);
