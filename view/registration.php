<?php
session_start();
$errors = $_SESSION["errors"] ?? [];
$success = $_SESSION["success"] ?? "";
unset($_SESSION["errors"], $_SESSION["success"]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook - Create an Account</title>
    <link rel="stylesheet" href="../assets/css/registration.css">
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
            <form method="POST" action="../controller/registerController.php" novalidate>
                <div class="form-group">
                    <label for="name">Full name</label>
                   <input type="text" id="name" name="name" placeholder="Your full name"
    onkeyup="checkField('name', this.value, 'nameMsg')"
    class="<?php echo isset($errors["name"]) ? 'errorBorder' : ''; ?>">
<span class="error" id="nameMsg"><?php echo htmlspecialchars($errors["name"] ?? ""); ?></span>
                </div>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="text" id="email" name="email" placeholder="you@example.com"
    onkeyup="checkField('email', this.value, 'emailMsg')"
    class="<?php echo isset($errors["email"]) ? 'errorBorder' : ''; ?>">
<span class="error" id="emailMsg"><?php echo htmlspecialchars($errors["email"] ?? ""); ?></span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password"
                        class="<?php echo isset($errors["password"]) ? 'errorBorder' : ''; ?>">
                    <span class="error"><?php echo htmlspecialchars($errors["password"] ?? ""); ?></span>
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <div class="options">
                        <label><input type="radio" name="gender" value="Male"> Male</label>
                        <label><input type="radio" name="gender" value="Female"> Female</label>
                        <label><input type="radio" name="gender" value="Other"> Other</label>
                    </div>
                    <span class="error"><?php echo htmlspecialchars($errors["gender"] ?? ""); ?></span>

                    <?php if (isset($errors["db"])): ?>
                        <span class="error"><?php echo htmlspecialchars($errors["db"]); ?></span>
                    <?php endif; ?>
                    <?php if ($success !== ""): ?>
                        <p class="success"><?php echo htmlspecialchars($success); ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit">
                    Create account <span aria-hidden="true">→</span>
                </button>
            </form>
            <p class="login-note">
                Already have an account?
                <a href="login.php">Log in</a>
            </p>
        </div>
    </section>
</main>
<script src="../assets/js/registration.js"></script>
</body>
</html>