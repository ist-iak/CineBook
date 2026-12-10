<?php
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
    if ($nameError === "") {
        $checkName = $conn->prepare(
            "SELECT id FROM users WHERE full_name = ?"
        );
        if ($checkName) {
            $checkName->bind_param("s", $name);
            $checkName->execute();
            $checkName->store_result();
            if ($checkName->num_rows > 0) {
                $nameError = "This name is already registered.";
            }
            $checkName->close();
        }
    }    
    if ($email === "") {
        $emailError = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Please enter a valid email address.";
    }
if ($emailError === "") {
    $checkEmail = $conn->prepare(
        "SELECT id FROM users WHERE email = ?"
    );
    if ($checkEmail) {
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $checkEmail->store_result();
        if ($checkEmail->num_rows > 0) {
            $emailError = "That email is already registered.";
        }
        $checkEmail->close();
    }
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

      if (
        $nameError === "" &&
        $emailError === "" &&
        $passwordError === "" &&
        $genderError === ""
    ) {
        $stmt = $conn->prepare(
            "INSERT INTO users (full_name, email, password_hash, gender)
             VALUES (?, ?, ?, ?)"
        );
        if (!$stmt) {
            $message = "Database error: " . $conn->error;
        } else {        
            $stmt->bind_param("ssss", $name, $email, $password, $gender);

            if ($stmt->execute()) {
                $message = "Account created successfully!";

                $name = "";
                $email = "";
                $gender = "";
            }  else {
                $message = "Error creating account: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook - Create an Account</title>
    <link rel="stylesheet" href="registration.css">
</head>

<body>
<main class="page-shell">
    <section class="visual-panel">
        <div class="brand">
            <span>Cine<span>Book</span></span>
        </div>

        <div class="welcome-copy">
            <p class="eyebrow">WELCOME TO CINEBOOK</p>
            <h1>Every great story<br>starts with a ticket.</h1>
            <p class="intro">
                Discover films, choose your favourite seat, and enjoy the show.
            </p>
        </div>
    </section>

    <section class="form-panel">
        <div class="form-content">
            <p class="form-kicker">CREATE AN ACCOUNT</p>
            <h2>Join CineBook</h2>
            <p class="subtitle">
                Your next cinema experience is just a minute away.
            </p>
            <form id="myForm" method="POST" novalidate>
        <div class="form-group">
                    <label for="name">Full name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Your full name"
                        value="<?php echo htmlspecialchars($name); ?>"
                        class="<?php echo ($nameError !== "") ? 'errorBorder' : ''; ?>"
                    ><span class="error">
                        <?php echo htmlspecialchars($nameError); ?>
                    </span>
                </div>
            
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input
                        type="text"
                        id="email"
                        name="email"
                        placeholder="you@example.com"
                        value="<?php echo htmlspecialchars($email); ?>"
                        class="<?php echo ($emailError !== "") ? 'errorBorder' : ''; ?>"
                    >
                    <span class="error">
                        <?php echo htmlspecialchars($emailError); ?>
                    </span>
                </div>         
                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        class="<?php echo ($passwordError !== "") ? 'errorBorder' : ''; ?>"
                    >
                    <span class="error">
                        <?php echo htmlspecialchars($passwordError); ?>
                    </span>
                </div>            
                <div class="form-group">
                    <label>Gender</label>
                    <div class="options">
                        <label>
                            <input type="radio" name="gender" value="Male"
                                <?php echo ($gender === "Male") ? "checked" : ""; ?>>
                            Male
                        </label>
                        <label>
                            <input type="radio" name="gender" value="Female"
                                <?php echo ($gender === "Female") ? "checked" : ""; ?>>
                            Female
                        </label>
                        <label>
                            <input type="radio" name="gender" value="Other"
                                <?php echo ($gender === "Other") ? "checked" : ""; ?>>
                            Other
                        </label>
                    </div>

                    <span class="error">
                        <?php echo htmlspecialchars($genderError); ?>
                    </span>
                    <?php if ($message !== ""): ?>
                        <p class="success">
                            <?php echo htmlspecialchars($message); ?>
                        </p>
                    <?php endif; ?>
                    </div>
                <button type="submit">
                    Create account <span aria-hidden="true">→</span>
                </button>
            </form>
            <p class="login-note">
                Already have an account?
                <a href="../login/login.php">Log in</a>
            </p>
        </div>
    </section>
</main>
</body>
</html>