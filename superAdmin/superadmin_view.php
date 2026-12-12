<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook - Super Admin Dashboard</title>
    <link rel="stylesheet" href="superadmin.css">
</head>
<body>
    <aside class="sidebar">
        <div class="brand"><span class="brand-icon">🎬</span><span>Cine<span class="brand-red">Book</span></span></div>
        <nav class="navigation">{{NAV_LINKS}}</nav>
        <form class="logout-form" method="post">
            <button class="logout-btn" type="submit" name="action" value="logout">Log out</button>
        </form>
        <div class="sidebar-bottom"><p>Super Admin Dashboard</p><span>Manage your CineBook platform</span></div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <a class="back-btn" href="../login/login.php">← Back</a>
                <div><p class="eyebrow">CINEBOOK MANAGEMENT</p><h1>{{PAGE_TITLE}}</h1></div>
            </div>
        </header>
        <section class="page-section {{DASHBOARD_HIDDEN}}">
            <div class="welcome">
                <div><p class="eyebrow">WELCOME TO CINEBOOK</p><h2>System Overview</h2><p>Manage cinema halls and monitor your platform.</p></div>
                <span class="welcome-icon">🎟️</span>
            </div>
            <div class="stats">
                <div class="stat"><div class="stat-top">Customers <span class="stat-icon">♙</span></div><b>{{USER_COUNT}}</b></div>
                <div class="stat"><div class="stat-top">Cinema Halls <span class="stat-icon">▣</span></div><b>{{HALL_COUNT}}</b></div>
                <div class="stat"><div class="stat-top">Movies <span class="stat-icon">▧</span></div><b>{{MOVIE_COUNT}}</b></div>
                <div class="stat"><div class="stat-top">Earnings (10%) <span class="stat-icon">৳</span></div><b>Tk {{EARNINGS}}</b></div>
            </div>
            <div class="panel">
                <div class="panel-heading"><div><h2>Quick Actions</h2><p>Choose what you want to manage.</p></div></div>
                <div class="quick-actions">
                    <a class="action-card" href="?view=halls"><span>＋</span><strong>Manage Cinema Halls</strong><small>Add new halls or review existing halls.</small></a>
                    <a class="action-card" href="?view=admins"><span>♙</span><strong>View Admins</strong><small>See the administrators registered in the system.</small></a>
                </div>
            </div>
        </section>
        <section class="page-section {{HALLS_HIDDEN}}">
            {{NOTICE}}
            <div class="content-grid">
                <div class="panel">
                    <div class="panel-heading"><div><h2>Add a Cinema Hall</h2><p>Enter the details of the new cinema hall.</p></div></div>
                    <form method="post" action="?view=halls" novalidate>
                        <input type="hidden" name="view" value="halls">
                        <input type="hidden" name="action" value="add_hall">
                        <div class="form-group">
                            <label for="hallName">Hall name</label>
                            <input type="text" id="hallName" name="hallName" value="{{HALL_NAME}}" placeholder="Enter hall name" class="{{HALL_NAME_CLASS}}">
                            <span class="error">{{HALL_NAME_ERROR}}</span>
                        </div>
                        <div class="form-group">
                            <label for="city">City</label>
                            <select id="city" name="city" class="{{CITY_CLASS}}">
                                {{CITY_OPTIONS}}
                            </select>
                            <span class="error">{{CITY_ERROR}}</span>
                        </div>
                        <div class="form-row">
                            <div class="form-group"><label for="total">Total seats</label><input type="number" id="total" name="total" value="{{TOTAL}}" placeholder="1 to 500" class="{{TOTAL_CLASS}}"><span class="error">{{TOTAL_ERROR}}</span></div>
                            <div class="form-group"><label for="vip">VIP seats</label><input type="number" id="vip" name="vip" value="{{VIP}}" placeholder="0 to total" class="{{VIP_CLASS}}"><span class="error">{{VIP_ERROR}}</span></div>
                        </div>
                        <button type="submit" class="primary-btn">＋ Add Hall</button>
                    </form>
                </div>
                <div class="panel info-panel">
                    <div class="info-icon">🏢</div><h2>Hall Management</h2>
                    <p>Keep track of cinema locations and seat capacity from one place.</p>
                    <div class="info-note">A hall with existing bookings cannot be deleted.</div>
                </div>
            </div>
            <div class="panel table-panel">
                <div class="panel-heading"><div><h2>Registered Halls</h2><p>All cinema halls in the system.</p></div><span class="count-pill">{{HALL_COUNT}} halls</span></div>
                <div class="table-wrap"><table>
                    <thead><tr><th>HALL NAME</th><th>CITY</th><th>TOTAL SEATS</th><th>VIP SEATS</th><th>ACTION</th></tr></thead>
                    <tbody>{{HALL_ROWS}}</tbody>
                </table></div>
            </div>
        </section>
        <section class="page-section {{ADMINS_HIDDEN}}">
            <div class="panel table-panel">
                <div class="panel-heading"><div><h2>Registered Admins</h2><p>Administrators currently listed in the demo system.</p></div><span class="count-pill">{{USER_COUNT}} admins</span></div>
                <div class="table-wrap"><table>
                    <thead><tr><th>NAME</th><th>EMAIL</th><th>PHONE</th><th>STATUS</th></tr></thead>
                    <tbody>{{ADMIN_ROWS}}</tbody>
                </table></div>
            </div>
        </section>
    </main>
</body>
</html>
