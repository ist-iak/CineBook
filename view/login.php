<?php
session_start();

if (isset($_SESSION["role"])) {
    if ($_SESSION["role"] === "superadmin") {
        header("Location: superadmin.php");
    } elseif ($_SESSION["role"] === "admin") {
        header("Location: admin.php");
    } else {
        header("Location: user.php");
    }
    exit();
}

$errors = $_SESSION["errors"] ?? [];
unset($_SESSION["errors"]);

if (isset($_COOKIE["user_email"])) {
    $email = $_COOKIE["user_email"];
} else {
    $email = "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CineBook Login</title>
  <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>

  <div class="page-container">
    <div class="welcome-section">      
      <div class="brand">
        <span class="brand-name">Cine<span>Book</span></span>
      </div>
    </div>
   
    <div class="login-section">
      <div class="login-box">
        <div class="top-links">
          <a href="#">← Back to home</a>
          <span>WELCOME BACK</span>
        </div>

        <h1>Log in to CineBook</h1>

        <p class="subtitle"> Enter your details to access your account.</p>

        <form method="POST" action="../controller/loginController.php" novalidate>

          <div class="form-group">
  <label for="email">Email address</label>
  <input type="text" id="email" name="email" placeholder="you@example.com"
    value="<?php echo htmlspecialchars($email); ?>"
    class="<?php echo isset($errors["email"]) ? 'errorBorder' : ''; ?>">
  <span class="error"><?php echo htmlspecialchars($errors["email"] ?? ""); ?></span>
</div>

<div class="form-group">
  <label>
    <input type="checkbox" name="remember"
      <?php if ($email !== "") echo "checked"; ?>>
    Remember my email
  </label>
</div>
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="At least 8 characters"
              class="<?php echo isset($errors["password"]) ? 'errorBorder' : ''; ?>">
            <span class="error"><?php echo htmlspecialchars($errors["password"] ?? ""); ?></span>
          </div>

          <div class="forgot-row">
            <span>Forgot password? Please contact the administrator.</span>
          </div>

          <button type="submit"> Log in  → </button>

        </form>
        <p class="create-account">New to CineBook? <a href="registration.php">Create an account</a> </p>

      </div>
    </div>
  </div>
</body>
</html>
