<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">Cine<span>Book</span></div>
        <p class="side-label">MENU</p>
        {{NAV_LINKS}}
        <form class="logout-form" method="post">
            <button class="logout-btn" type="submit" name="action" value="logout">Log out</button>
        </form>
        <div class="side-bottom">Admin Dashboard</div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <a class="back-btn" href="../login/login.php">← Back</a>
            <span class="top-title">{{PAGE_TITLE}}</span>
        </header>
        <section class="page {{DASHBOARD_HIDDEN}}">
            <h1>Dashboard</h1>
            <p class="subtext">Overview of cinema operations</p>
            <div class="stats">
                <div class="stat-card"><span>Movies</span><strong>{{MOVIE_COUNT}}</strong></div>
                <div class="stat-card"><span>Showtimes</span><strong>6</strong></div>
                <div class="stat-card"><span>Bookings</span><strong>24</strong></div>
                <div class="stat-card"><span>Revenue</span><strong>Tk 18,450</strong></div>
            </div>
            <div class="panel">
                <h2>Quick Overview</h2>
                <p>Manage movies and view the current sample showtime and booking records.</p>
                <div class="quick-actions option-cards">
                    <a class="option-card" href="?view=movies">Manage Movies</a>
                    <a class="option-card" href="?view=showtimes">View Showtimes</a>
                    <a class="option-card" href="?view=bookings">View Bookings</a>
                </div>
            </div>
        </section>
        <section class="page {{MOVIES_HIDDEN}}">
            <h1>Movie Management</h1>
            <p class="subtext">Add, edit, or remove movies</p>
            {{NOTICE}}
            <div class="panel">
                <h2>{{FORM_HEADING}}</h2>
                <form method="post" action="?view=movies">
                    <input type="hidden" name="view" value="movies">
                    <input type="hidden" name="action" value="save_movie">
                    <input type="hidden" name="editId" value="{{EDIT_ID}}">
                    <div class="form-grid">
                        <div class="field">
                            <label for="title">Movie Title</label>
                            <input id="title" name="title" type="text" value="{{TITLE}}" placeholder="Enter movie title">
                            <span class="error">{{TITLE_ERROR}}</span>
                        </div>
                        <div class="field">
                            <label for="language">Language</label>
                            <input id="language" name="language" type="text" value="{{LANGUAGE}}" placeholder="English">
                            <span class="error">{{LANGUAGE_ERROR}}</span>
                        </div>
                        <div class="field">
                            <label for="movieShowtime">Showtime</label>
                            <input type="time" id="movieShowtime" name="movieShowtime" value="{{MOVIE_SHOWTIME}}">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="primary-btn" type="submit">{{SUBMIT_LABEL}}</button>
                        {{CANCEL_EDIT}}
                    </div>
                </form>
            </div>
            <div class="panel">
                <h2>Movies</h2>
                <div class="table-wrap"><table>
                    <thead><tr><th>Title</th><th>Language</th><th>Showtimes</th><th>Action</th></tr></thead>
                    <tbody>{{MOVIE_ROWS}}</tbody>
                </table></div>
            </div>
        </section>
        <section class="page {{SHOWTIMES_HIDDEN}}">
            <h1>Showtimes</h1>
            <p class="subtext">Sample schedule records</p>
            <div class="panel"><div class="table-wrap"><table>
                <thead><tr><th>Movie</th><th>Cinema Hall</th><th>Date</th><th>Time</th><th>Ticket Price</th></tr></thead>
                <tbody>{{SHOWTIME_ROWS}}</tbody>
            </table></div></div>
        </section>
        <section class="page {{BOOKINGS_HIDDEN}}">
            <h1>Bookings</h1>
            <p class="subtext">Sample booking records</p>
            <div class="panel"><div class="table-wrap"><table>
                <thead><tr><th>Booking ID</th><th>Customer</th><th>Movie</th><th>Tickets</th><th>Amount</th><th>Status</th></tr></thead>
                <tbody>{{BOOKING_ROWS}}</tbody>
            </table></div></div>
        </section>
    </main>
</body>
</html>
