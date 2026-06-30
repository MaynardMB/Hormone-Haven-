<?php
// welcome.php - simple protected page shown after a successful login
session_start();
// If no user is logged in, send them back to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html?error=" . urlencode("Please log in first."));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hormone Haven — Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --blush:      #FBF1EE;
        --rose:        #C9637D;
        --rose-deep:   #9C4762;
        --plum:        #4A2C3A;
        --sage:        #9DAE8C;
        --cream-card:  #FFFFFF;
        --line:        #F0DCDF;
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        min-height: 100vh;
        background: var(--blush);
        background-image:
            radial-gradient(circle at 8% 12%, rgba(201,99,125,0.10) 0%, transparent 45%),
            radial-gradient(circle at 92% 85%, rgba(157,174,140,0.12) 0%, transparent 50%);
        font-family: 'Work Sans', Arial, sans-serif;
        color: var(--plum);
        padding: 32px 20px 60px;
    }

    .wrap {
        max-width: 920px;
        margin: 0 auto;
    }

    /* ---------- Header ---------- */
    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 36px;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: 'Fraunces', serif;
        font-weight: 600;
        font-size: 22px;
        color: var(--rose-deep);
        letter-spacing: 0.2px;
    }

    .brand svg { flex-shrink: 0; }

    .logout-link {
        font-size: 14px;
        font-weight: 500;
        color: var(--rose-deep);
        text-decoration: none;
        border: 1.5px solid var(--rose);
        padding: 8px 18px;
        border-radius: 999px;
        transition: background 0.2s ease, color 0.2s ease;
    }
    .logout-link:hover {
        background: var(--rose);
        color: #fff;
    }

    /* ---------- Hero / welcome card ---------- */
    .hero {
        background: var(--cream-card);
        border-radius: 24px;
        padding: 38px 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        box-shadow: 0 10px 30px rgba(156,71,98,0.08);
        margin-bottom: 32px;
        flex-wrap: wrap;
    }

    .hero-text .eyebrow {
        font-size: 13px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--sage);
        font-weight: 600;
        margin: 0 0 8px;
    }

    .hero-text h1 {
        font-family: 'Fraunces', serif;
        font-weight: 600;
        font-size: 32px;
        margin: 0 0 8px;
        color: var(--plum);
    }

    .hero-text p {
        margin: 0;
        font-size: 15px;
        color: #7A5C68;
        max-width: 360px;
    }

    .cycle-ring { flex-shrink: 0; }

    /* ---------- Action cards ---------- */
    .section-label {
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--rose-deep);
        margin: 0 0 16px 4px;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 32px;
    }

    @media (max-width: 760px) {
        .grid { grid-template-columns: 1fr; }
        .hero { padding: 30px; }
    }

    .action-card {
        background: var(--cream-card);
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 26px 24px;
        text-decoration: none;
        color: var(--plum);
        display: flex;
        flex-direction: column;
        gap: 14px;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(156,71,98,0.12);
        border-color: var(--rose);
    }

    .icon-badge {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #FBE9ED;
    }
    .icon-badge.sage { background: #EEF2E9; }

    .action-card h3 {
        font-family: 'Fraunces', serif;
        font-size: 18px;
        font-weight: 600;
        margin: 0;
    }

    .action-card p {
        font-size: 13.5px;
        line-height: 1.5;
        color: #7A5C68;
        margin: 0;
        flex-grow: 1;
    }

    .action-card .go {
        font-size: 13px;
        font-weight: 600;
        color: var(--rose-deep);
    }

    /* ---------- Footer note ---------- */
    .footer-note {
        text-align: center;
        font-size: 12.5px;
        color: #B98C9A;
        margin-top: 12px;
    }
</style>
</head>
<body>

<div class="wrap">

    <div class="top-bar">
        <div class="brand">
            <svg width="26" height="26" viewBox="0 0 26 26" fill="none">
                <circle cx="13" cy="13" r="11" stroke="#C9637D" stroke-width="2"/>
                <path d="M13 6 A7 7 0 0 1 20 13" stroke="#9DAE8C" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Hormone Haven
        </div>
        <a href="logout.php" class="logout-link">Log out</a>
    </div>

    <div class="hero">
        <div class="hero-text">
            <p class="eyebrow">Member dashboard</p>
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p>You're logged in. Here's what you can manage today — your cycle data, your classes, and your bookings, all in one place.</p>
        </div>

        <!-- Signature element: a soft cycle ring, echoing the app's core idea of tracking phases -->
        <svg class="cycle-ring" width="120" height="120" viewBox="0 0 120 120">
            <circle cx="60" cy="60" r="50" fill="none" stroke="#F3DCE1" stroke-width="10"/>
            <circle cx="60" cy="60" r="50" fill="none" stroke="#C9637D" stroke-width="10"
                    stroke-dasharray="235 314" stroke-linecap="round" transform="rotate(-90 60 60)"/>
            <circle cx="60" cy="60" r="50" fill="none" stroke="#9DAE8C" stroke-width="10"
                    stroke-dasharray="40 314" stroke-dashoffset="-235" stroke-linecap="round" transform="rotate(-90 60 60)"/>
            <text x="60" y="56" text-anchor="middle" font-family="Fraunces, serif" font-size="13" fill="#4A2C3A" font-weight="600">Day 18</text>
            <text x="60" y="72" text-anchor="middle" font-family="Work Sans, sans-serif" font-size="9" fill="#9C4762">of cycle</text>
        </svg>
    </div>

    <p class="section-label">Your tools</p>

    <div class="grid">

        <a href="health-profile.php" class="action-card">
            <div class="icon-badge">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M12 21s-7-4.4-9.5-9C.8 8.4 2.6 5 6 5c2 0 3.5 1.2 4.5 2.5C11.5 6.2 13 5 15 5c3.4 0 5.2 3.4 3.5 7-2.5 4.6-9.5 9-9.5 9z" stroke="#C9637D" stroke-width="1.6"/>
                </svg>
            </div>
            <h3>Health Profile &amp; Cycle Logs</h3>
            <p>View your progress charts, update cycle and stress entries, or remove old logs.</p>
            <span class="go">Open profile &rarr;</span>
        </a>

        <a href="book-class.php" class="action-card">
            <div class="icon-badge sage">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="5" width="18" height="16" rx="2" stroke="#9DAE8C" stroke-width="1.6"/>
                    <path d="M3 9h18M8 3v4M16 3v4" stroke="#9DAE8C" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </div>
            <h3>Book a Fitness Class</h3>
            <p>Reserve a spot in a small, low-intensity group session — capped at 6 people.</p>
            <span class="go">Browse classes &rarr;</span>
        </a>

        <a href="my-bookings.php" class="action-card">
            <div class="icon-badge">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M5 3h14v18l-7-4-7 4V3z" stroke="#C9637D" stroke-width="1.6" stroke-linejoin="round"/>
                </svg>
            </div>
            <h3>Manage My Bookings</h3>
            <p>Reschedule a class to a better time, or cancel a booking to free up your spot.</p>
            <span class="go">View bookings &rarr;</span>
        </a>

    </div>

    <p class="footer-note">Your data is private — only you can see your health profile and logs.</p>

</div>

</body>
</html>