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
        <div class="brand"><span>Cine<span>Book</span></span></div>
        <div class="welcome-copy">
            <p class="eyebrow">WELCOME TO CINEBOOK</p>
            <h1>Every great story<br>starts with a ticket.</h1>
            <p class="intro">Discover films, choose your favourite seat, and enjoy the show.</p>
        </div>
    </section>
    <section class="form-panel">
        <div class="form-content">
            <p class="form-kicker">CREATE AN ACCOUNT</p>
            <h2>Join CineBook</h2>
            <p class="subtitle">Your next cinema experience is just a minute away.</p>
            <form method="post" novalidate>
                <div class="form-group">
                    <label for="name">Full name</label>
                    <input type="text" id="name" name="name" placeholder="Your full name" value="{{NAME}}" class="{{NAME_CLASS}}">
                    <span class="error">{{NAME_ERROR}}</span>
                </div>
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
                <div class="form-group">
                    <label>Gender</label>
                    <div class="options">
                        {{GENDER_OPTIONS}}
                    </div>
                    <span class="error">{{GENDER_ERROR}}</span>
                    {{MESSAGE}}
                </div>
                <button type="submit">Create account <span aria-hidden="true">→</span></button>
            </form>
            <p class="login-note">Already have an account? <a href="../login/login.php">Log in</a></p>
        </div>
    </section>
</main>
</body>
</html>
