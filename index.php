<?php
/**
 * Filename   : index.php
 * Path       : /public_html/event-management-system/index.php
 * Module     : Public Landing Page with Hero Banner Image
 */
// Report all PHP errors

include 'db_connect.php';

// Fetch upcoming events
$events_query = "SELECT * FROM {$table_prefix}events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3";
$events_result = mysqli_query($conn, $events_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | EventHub</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    <script src="https://jafmarketplace.in/wts/wts_receiver.php?slug=demo_projects"></script>
    
    <style>
        :root {
            --m3-surface: #fef7ff;
            --m3-primary: #6750a4;
            --m3-on-primary: #ffffff;
            --m3-surface-container: #f3edf7;
            --m3-outline: #79747e;
        }

        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: var(--m3-surface);
            color: #1c1b1f;
        }

        /* Navigation remains consistent */
        .top-nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            z-index: 1000;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            font-size: 22px;
            color: var(--m3-primary);
        }

        .admin-login-link {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--m3-primary);
            font-size: 14px;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 100px;
            background: var(--m3-surface-container);
            transition: 0.3s;
        }

        .admin-login-link:hover {
            background: #eaddff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        /* UPDATED HERO SECTION WITH IMAGE */
        .hero {
            position: relative;
            padding: 180px 5% 100px;
            text-align: center;
            /* Added dark overlay + image background */
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('hero.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Parallax effect */
            color: white; /* Change text to white for contrast against image */
        }

        .hero h1 {
            font-size: 56px;
            font-weight: 700;
            margin: 0 0 20px;
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .hero p {
            font-size: 20px;
            color: #f1f1f1;
            max-width: 700px;
            margin: 0 auto 32px;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 5%;
        }

        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 32px;
        }

        .event-card {
            background: white;
            border-radius: 28px;
            padding: 32px;
            border: 1px solid #e6e1e5;
            transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .event-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.08);
            border-color: var(--m3-primary);
        }

        .event-date {
            font-size: 12px;
            font-weight: 800;
            color: var(--m3-primary);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .event-title {
            font-size: 24px;
            margin: 0;
            font-weight: 500;
            color: #1c1b1f;
        }

        .venue-info {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            color: #49454f;
        }

        .reg-btn {
            margin-top: 12px;
            background: var(--m3-primary);
            color: white;
            text-align: center;
            padding: 14px;
            border-radius: 100px;
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: 0.3s;
        }

        .reg-btn:hover {
            opacity: 0.9;
            box-shadow: 0 4px 12px rgba(103, 80, 164, 0.3);
        }

        @media (max-width: 600px) {
            .hero h1 { font-size: 36px; }
            .hero { padding: 140px 5% 60px; }
            .top-nav { padding: 0 20px; }
        }
    </style>
</head>
<body>

    <nav class="top-nav">
        <div class="logo">
            <span class="material-icons-sharp" style="font-size: 28px;">rocket_launch</span>
            <span>JA Square Events</span>
        </div>

        <a href="admin/index.php" class="admin-login-link">
            <span class="material-icons-sharp" style="font-size: 20px;">admin_panel_settings</span>
            Admin Login
        </a>
    </nav>

    <section class="hero">
        <h1>Event Conference <?php echo date("Y"); ?></h1>
        <p>Join world-class experts for upcoming summits, hands-on workshops, and networking conferences.</p>
    </section>

    <div class="container">
        <h2 style="font-weight: 400; margin-bottom: 32px; display: flex; align-items: center; gap: 10px;">
            <span class="material-icons-sharp" style="color: var(--m3-primary);">calendar_month</span>
            Upcoming Events
        </h2>
        
        <div class="event-grid">
            <?php if(mysqli_num_rows($events_result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($events_result)): ?>
                    <div class="event-card">
                        <div class="event-date">
                            <?php echo date('M d, Y', strtotime($row['event_date'])); ?> 
                            • <?php echo date('h:i A', strtotime($row['event_time'])); ?>
                        </div>
                        <h3 class="event-title"><?php echo htmlspecialchars($row['event_title']); ?></h3>
                        
                        <div class="venue-info">
                            <span class="material-icons-sharp" style="font-size: 18px;">place</span>
                            <?php echo htmlspecialchars($row['venue']); ?>
                        </div>
                        
                        <a href="register.php?event_id=<?php echo $row['id']; ?>" class="reg-btn">Register Now</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No upcoming events found. Stay tuned for updates!</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>