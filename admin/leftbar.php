<?php
/**
 * Filename   : leftbar.php
 * Path       : /public_html/event-management-system/admin/leftbar.php
 * Module     : Admin Side Navigation (Material Design 3)
 */

// Detect current page for active state highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
    :root {
        --nav-width: 280px;
        --m3-secondary-container: #e8def8;
        --m3-on-secondary-container: #1d192b;
    }

    .left-navigation {
        width: var(--nav-width);
        background: #f7f2fa; /* M3 Surface Tone */
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        display: flex;
        flex-direction: column;
        padding: 12px;
        box-sizing: border-box;
        border-right: 1px solid #cac4d0;
        z-index: 1000;
    }

    .nav-brand {
        padding: 24px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--m3-primary);
    }

    .nav-brand span {
        font-size: 28px;
    }

    .nav-brand h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 500;
        letter-spacing: 0.5px;
    }

    .nav-menu {
        flex: 1;
        margin-top: 20px;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        margin-bottom: 4px;
        text-decoration: none;
        color: #49454f; /* M3 On-Surface Variant */
        border-radius: 100px; /* Pills style */
        font-weight: 500;
        font-size: 14px;
        transition: all 0.2s ease;
    }

    .nav-item:hover {
        background-color: rgba(103, 80, 164, 0.08);
        color: var(--m3-primary);
    }

    /* Active State (M3 Selection) */
    .nav-item.active {
        background-color: var(--m3-secondary-container);
        color: var(--m3-on-secondary-container);
    }

    .nav-item .material-icons-sharp {
        font-size: 22px;
    }

    .nav-footer {
        padding-top: 20px;
        border-top: 1px solid #cac4d0;
        margin-top: auto;
    }

    .logout-item {
        color: #b3261e; /* M3 Error Color */
    }

    .logout-item:hover {
        background-color: #f9dedc;
    }

    /* Adjust main content spacing when this is included */
    body {
        padding-left: var(--nav-width);
    }

    @media (max-width: 1024px) {
        .left-navigation {
            width: 80px;
        }
        .nav-brand h2, .nav-item span:not(.material-icons-sharp) {
            display: none;
        }
        body {
            padding-left: 80px;
        }
    }
</style>

<aside class="left-navigation">
    <div class="nav-brand">
        <span class="material-icons-sharp">auto_awesome</span>
        <h2>JA Square</h2>
    </div>

    <nav class="nav-menu">
        <a href="dashboard.php" class="nav-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">dashboard</span>
            <span>Dashboard</span>
        </a>

        <a href="manage_events.php" class="nav-item <?php echo ($current_page == 'manage_events.php' || $current_page == 'manage_registrations.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">event</span>
            <span>Events</span>
        </a>

        <a href="attendees.php" class="nav-item <?php echo ($current_page == 'attendees.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">groups</span>
            <span>Attendee Master</span>
        </a>

        <a href="scan_checkin.php" class="nav-item <?php echo ($current_page == 'scan_checkin.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">qr_code_scanner</span>
            <span>Gate Check-in</span>
        </a>

        <a href="reports.php" class="nav-item <?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">analytics</span>
            <span>Reports</span>
        </a>
    </nav>

    <div class="nav-footer">
        <a href="settings.php" class="nav-item <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">settings</span>
            <span>Settings</span>
        </a>
        <a href="logout.php" class="nav-item logout-item">
            <span class="material-icons-sharp">logout</span>
            <span>Logout</span>
        </a>
    </div>
</aside>