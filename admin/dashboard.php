<?php
/**
 * Filename   : dashboard.php
 * Author     : Salim Nazir / JA Square
 * Email      : salnazi@gmail.com
 * Powered By : JA Square
 * Path       : /public_html/event-management-system/dashboard.php
 * Module     : Advanced Analytics Dashboard (M3 Upgraded)
 */
include 'header.php';

// 1. Data Aggregation
$event_stats   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total, SUM(CASE WHEN status='Ongoing' THEN 1 ELSE 0 END) as live FROM {$table_prefix}events"));
$guest_total   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM {$table_prefix}attendees"))['total'];
$reg_stats     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total, SUM(CASE WHEN payment_status='Paid' THEN 1 ELSE 0 END) as paid FROM {$table_prefix}registrations"));
$checkin_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM {$table_prefix}check_ins"))['total'];

// 2. Attendance Efficiency Calculation
$attendance_pct = ($reg_stats['total'] > 0) ? round(($checkin_count / $reg_stats['total']) * 100) : 0;

// 3. Fetch Recent Activity
$recent_events = mysqli_query($conn, "SELECT * FROM {$table_prefix}events ORDER BY created_at DESC LIMIT 4");
?>

<style>
    /* 2-Grid Layout for Mobile and 4-Grid for Desktop */
    .dashboard-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr); /* Default 2 columns for mobile */
        gap: 16px;
        margin-bottom: 32px;
    }

    @media (min-width: 900px) {
        .dashboard-container {
            grid-template-columns: repeat(4, 1fr); /* 4 columns for desktop */
            gap: 24px;
        }
    }

    .kpi-card {
        background: white;
        border-radius: 24px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        border: 1px solid #e6e1e5;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    /* Colorful Icon Box Styling */
    .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }

    .icon-box .material-icons-sharp { font-size: 24px; }

    /* Specific Icon Colors */
    .bg-blue   { background: #e7f0ff; color: #0061ff; }
    .bg-purple { background: #f3edff; color: #6750a4; }
    .bg-green  { background: #e6f4ea; color: #1e7e34; }
    .bg-orange { background: #fff4e5; color: #b25e00; }

    .kpi-title { font-size: 13px; font-weight: 500; color: #49454f; margin-bottom: 4px; }
    .kpi-value { font-size: 24px; font-weight: 700; color: #1c1b1f; }

    /* Layout: Trends & Recent */
    .dashboard-mid-section {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }

    @media (min-width: 1000px) {
        .dashboard-mid-section { grid-template-columns: 2fr 1fr; }
    }

    .glass-panel {
        background: white;
        border: 1px solid #cac4d0;
        border-radius: 28px;
        padding: 24px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 500;
        margin: 0 0 20px 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .activity-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 0;
        border-bottom: 1px solid #f2f0f4;
    }

    .attendance-circle {
        width: 100px; height: 100px;
        border-radius: 50%;
        background: radial-gradient(closest-side, white 82%, transparent 80% 100%),
                    conic-gradient(var(--m3-primary) <?php echo $attendance_pct; ?>%, #e6e1e5 0);
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; font-weight: 600; margin-bottom: 12px;
    }
</style>

<div class="dashboard-container">
    <div class="kpi-card">
        <div class="icon-box bg-blue">
            <span class="material-icons-sharp">event</span>
        </div>
        <div class="kpi-title">Total Events</div>
        <div class="kpi-value"><?php echo $event_stats['total']; ?></div>
    </div>

    <div class="kpi-card">
        <div class="icon-box bg-purple">
            <span class="material-icons-sharp">groups</span>
        </div>
        <div class="kpi-title">Global Guests</div>
        <div class="kpi-value"><?php echo $guest_total; ?></div>
    </div>

    <div class="kpi-card">
        <div class="icon-box bg-orange">
            <span class="material-icons-sharp">confirmation_number</span>
        </div>
        <div class="kpi-title">Tickets Sold</div>
        <div class="kpi-value"><?php echo $reg_stats['total']; ?></div>
    </div>

    <div class="kpi-card">
        <div class="icon-box bg-green">
            <span class="material-icons-sharp">task_alt</span>
        </div>
        <div class="kpi-title">Check-ins</div>
        <div class="kpi-value"><?php echo $checkin_count; ?></div>
    </div>
</div>

<div class="dashboard-mid-section">
    <div class="glass-panel">
        <h3 class="section-title">
            <span class="material-icons-sharp" style="color: var(--m3-primary);">history</span>
            Recent Event Activity
        </h3>
        <?php while($ev = mysqli_fetch_assoc($recent_events)): ?>
        <div class="activity-row">
            <div>
                <div style="font-weight: 500; font-size: 15px;"><?php echo htmlspecialchars($ev['event_title']); ?></div>
                <div style="font-size: 12px; color: #79747e;"><?php echo date('M d', strtotime($ev['event_date'])); ?></div>
            </div>
            <span class="material-icons-sharp" style="color: #cac4d0;">chevron_right</span>
        </div>
        <?php endwhile; ?>
    </div>

    <div class="glass-panel" style="text-align: center; display: flex; flex-direction: column; align-items: center;">
        <h3 class="section-title">Attendance</h3>
        <div class="attendance-circle"><?php echo $attendance_pct; ?>%</div>
        <p style="font-size: 12px; color: #79747e;">Turnout Health Score</p>
    </div>
</div>



<?php include 'footer.php'; ?>