<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook - Movies</title>
    <link rel="stylesheet" href="user.css">
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="logo"><span class="logo-icon">🎬</span><span>Cine<span class="red">Book</span></span></div>
            <nav>{{NAV_LINKS}}</nav>
            <form class="logout-form" method="post">
                <button class="logout-btn" type="submit" name="action" value="logout">Log out</button>
            </form>
            <div class="sidebar-bottom"><p>Enjoy your movie!</p></div>
        </aside>
        <main class="main">
            <header class="topbar"><h2>{{HEADING}}</h2></header>
            {{NOTICE}}
            {{CONTENT}}
        </main>
    </div>
</body>
</html>
