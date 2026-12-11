
<!DOCTYPE html>
<html>
<head>

    <title>Campus Event Management System</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>

    <style>

    .navbar {
        position:absolute;
        top:0;
        left:0;
        width:100%;
        padding:25px 7%;
        display:flex;
        justify-content:space-between;
        align-items:center;
    }

    .navbar h2 {
        font-size:22px;
    }

    .nav-links {
        display:flex;
        gap:15px;
    }

    .hero-content {
        padding-top:90px;
    }

    .hero-tag {
        display:inline-block;
        background:rgba(255,255,255,.12);
        padding:9px 18px;
        border-radius:30px;
        margin-bottom:25px;
        color:#c7d2fe;
    }

    .hero-buttons {
        display:flex;
        justify-content:center;
        gap:12px;
        flex-wrap:wrap;
    }

    .feature-section {
        background:#f5f7fc;
        color:#1e293b;
        padding:65px 7%;
        text-align:center;
    }

    .feature-grid {
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:22px;
        margin-top:35px;
    }

    .feature-box {
        background:white;
        padding:30px 22px;
        border-radius:15px;
        box-shadow:0 4px 20px rgba(0,0,0,.05);
    }

    .feature-box h3 {
        margin:12px 0;
    }

    footer {
        background:#111827;
        color:#cbd5e1;
        padding:25px;
        text-align:center;
    }

    @media(max-width:700px) {
        .navbar {
            padding:18px;
        }
        .navbar h2 {
            font-size:17px;
        }
        .feature-grid {
            grid-template-columns:1fr;
        }
        .hero-content {
            padding-top:100px;
        }
    }

    </style>

</head>

<body>

<section class="hero">

    <nav class="navbar">

        <h2>◆ Campus Event</h2>

        <div class="nav-links">

            <a href="login.php" class="btn btn-secondary">
                Login
            </a>

            <a href="register.php" class="btn">
                Register
            </a>

        </div>

    </nav>

    <div class="hero-content">

        <div class="hero-tag">
            Welcome to Campus Event Platform
        </div>

        <h1>
            Discover Events.<br>
            Connect. Participate.
        </h1>

        <p>
            Explore exciting campus events, register online
            and keep track of your attendance with ease.
        </p>

        <div class="hero-buttons">

            <a href="register.php" class="btn"
               style="background:white;color:#3730a3;">
                Get Started →
            </a>

            <a href="login.php" class="btn"
               style="background:rgba(255,255,255,.15);">
                Login to Account
            </a>

        </div>

    </div>

</section>

<section class="feature-section">

    <h1>Everything You Need</h1>

    <p style="color:#64748b;margin-top:10px;">
        A smarter way to manage campus events.
    </p>

    <div class="feature-grid">

        <div class="feature-box">
            <div style="font-size:35px;">📅</div>
            <h3>Explore Events</h3>
            <p>Discover exciting events happening on your campus.</p>
        </div>

        <div class="feature-box">
            <div style="font-size:35px;">📝</div>
            <h3>Easy Registration</h3>
            <p>Register for your favorite events online.</p>
        </div>

        <div class="feature-box">
            <div style="font-size:35px;">✓</div>
            <h3>Track Attendance</h3>
            <p>Keep track of your event participation.</p>
        </div>

    </div>

</section>

<footer>
    <p>© 2026 Campus Event Registration & Attendance System.</p>
    <p>Developed By NurJamal, Shihab, Takia, Sharmin, Samaun</p>
</footer>

</body>
</html>
