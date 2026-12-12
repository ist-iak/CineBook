<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CineBook Login</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="page-container">
    <div class="welcome-section">
      <div class="brand"><span class="brand-name">Cine<span>Book</span></span></div>
    </div>
    <div class="login-section">
      <div class="login-box">
        <div class="top-links">
          <a href="../registration/registration.php">← Create account</a>
          <span>WELCOME BACK</span>
        </div>
        <h1>Log in to CineBook</h1>
        <p class="subtitle">Enter your details to access your account.</p>
        <form method="post" novalidate>
          <div class="form-group">
            <label for="email">Email address</label>
            <input type="text" id="email" name="email" placeholder="you@example.com" value="{{EMAIL}}" class="{{EMAIL_CLASS}}">
            <span class="error">{{EMAIL_ERROR}}</span>
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="At least 8 characters" class="{{PASSWORD_CLASS}}">
            <span class="error">{{PASSWORD_ERROR}}</span>
          </div>
          <p class="forgot-row"><span>Forgot password? Contact the administrator.</span></p>
          <button type="submit">Log in →</button>
        </form>
        <p class="create-account">New to CineBook? <a href="../registration/registration.php">Create an account</a></p>
        <div class="preview-section">
          <span>Demo: user@gmail.com / userpass</span>
          <span>admin@gmail.com / adminpass</span>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
