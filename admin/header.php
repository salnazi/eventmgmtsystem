<?php
/**
 * Filename   : header.php
 * Author     : Salim Nazir / JA Square
 * Email      : salnazi@gmail.com
 * Powered By : JA Square
 * Path       : /public_html/event-management-system/header.php
 * Module     : Global Header - Layout Overlap Fix
 */
include 'db_connect.php';

// --- SESSION SECURITY CHECK ---
$current_page = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION['user_id']) && $current_page !== 'index.php') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventMgmt | JA Square</title>
    
    <script src="https://jafmarketplace.in/wts/wts_receiver.php?slug=demo_projects"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    
    <style>
        :root {
            --m3-surface: #fef7ff;
            --m3-surface-container: #f3edf7;
            --m3-primary: #6750a4;
            --m3-secondary-container: #e8def8;
            --m3-outline: #79747e;
        }

        /* Prevent scroll on body to manage internal containers */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            background-color: var(--m3-surface);
            color: #1c1b1f;
            display: flex;
            height: 100vh;
            width: 100vw;
            overflow: hidden; /* Critical for fixed sidebar/header */
        }

        /* --- NAVIGATION RAIL --- */
        .nav-rail {
            width: 80px;
            background-color: var(--m3-surface-container);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 12px 0;
            gap: 12px;
            border-right: 1px solid #e6e1e5;
            flex-shrink: 0;
            height: 100%;
        }

        .nav-item {
            width: 56px; height: 56px;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            text-decoration: none; color: #49454f;
            border-radius: 16px; position: relative;
        }

        .nav-item.active::before {
            content: ''; position: absolute; top: 4px;
            width: 100%; height: 32px;
            background-color: var(--m3-secondary-container);
            border-radius: 100px; z-index: 1;
        }

        .nav-item .material-icons-sharp, .nav-item-label { z-index: 2; }
        .nav-item-label { font-size: 11px; font-weight: 500; margin-top: 4px; }

        /* --- MAIN VIEWPORT --- */
        .main-viewport {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden; /* Contains the scroll within main-body */
        }

        /* FIXED TOP BAR - Corrected to not overlap */
        .top-app-bar {
            height: 64px;
            min-height: 64px;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--m3-surface);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            z-index: 100;
        }

        /* SCROLLABLE CONTENT AREA */
        .main-body {
            flex: 1;
            overflow-y: auto; /* Scroll happens here, not on body */
            padding: 24px;
            /* Extra bottom padding to ensure FAB doesn't hide content */
            padding-bottom: 100px; 
            box-sizing: border-box;
        }

        /* Common M3 Form Elements */
        .m3-field { position: relative; margin-bottom: 24px; }
        .m3-input { 
            width: 100%; padding: 16px; border: 1px solid var(--m3-outline); 
            border-radius: 8px; font-size: 16px; box-sizing: border-box;
            background: white;
        }
        .m3-label { 
            position: absolute; left: 12px; top: -10px; background: white; 
            padding: 0 4px; font-size: 12px; color: var(--m3-primary); 
            font-weight: 500;
        }
    </style>
</head>
<body>

    <nav class="nav-rail">
        <div style="margin-bottom: 20px;">
            <span class="material-icons-sharp" style="color: var(--m3-primary); font-size: 32px;">event_seat</span>
        </div>
        <a href="dashboard.php" class="nav-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">dashboard</span>
            <span class="nav-item-label">Home</span>
        </a>
        <a href="events_list.php" class="nav-item <?php echo ($current_page == 'events_list.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">calendar_today</span>
            <span class="nav-item-label">Events</span>
        </a>
        <a href="attendees.php" class="nav-item <?php echo ($current_page == 'attendees.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">groups</span>
            <span class="nav-item-label">Guests</span>
        </a>
        <a href="scan_checkin.php" class="nav-item <?php echo ($current_page == 'scan_checkin.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">qr_code_scanner</span>
            <span class="nav-item-label">Check-in</span>
        </a>
        <a href="reports.php" class="nav-item <?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">analytics</span>
            <span class="nav-item-label">Reports</span>
        </a>
        <div style="flex-grow: 1;"></div> 
        <!--<a href="settings.php" class="nav-item <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
            <span class="material-icons-sharp">settings</span>
            <span class="nav-item-label">Settings</span>
        </a>-->
        <a href="logout.php" class="nav-item">
            <span class="material-icons-sharp">logout</span>
            <span class="nav-item-label">Logout</span>
        </a>
    </nav>

    <div class="main-viewport">
        <header class="top-app-bar">
            <h1 style="font-size: 22px; font-weight: 400; margin: 0;">Event Management</h1>
            <div style="display: flex; align-items: center; gap: 16px;">
                <span class="material-icons-sharp" style="color: var(--m3-outline); cursor: pointer;">search</span>
                <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--m3-primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 500;">
                    <?php echo isset($_SESSION['user_name']) ? strtoupper(substr($_SESSION['user_name'], 0, 1)) : 'A'; ?>
                </div>
            </div>
        </header>

        <main class="main-body">