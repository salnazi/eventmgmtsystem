<?php
/**
 * Filename    : reports.php
 * Path        : /admin/reports.php
 * Module      : Upgraded Analytics & Attendance Reports (M3)
 * Logic       : LIVE events at the very top, followed by newest dates.
 */
include 'header.php';

$today = date('Y-m-d');

// 1. Calculate Overall Capacity vs Utilization
$total_cap_sql = mysqli_query($conn, "SELECT SUM(capacity) as total_cap FROM {$table_prefix}events");
$total_capacity = mysqli_fetch_assoc($total_cap_sql)['total_cap'] ?: 0;

$total_checkin_sql = mysqli_query($conn, "SELECT COUNT(*) as total FROM {$table_prefix}check_ins");
$total_checkin = mysqli_fetch_assoc($total_checkin_sql)['total'] ?: 0;

$attendance_rate = ($total_capacity > 0) ? round(($total_checkin / $total_capacity) * 100, 1) : 0;

// 2. Fetch Event-wise Breakdown 
// Custom Sort: 1st priority is Today's events, 2nd is Date DESC, 3rd is ID DESC
$report_sql = "SELECT 
                e.id,
                e.event_title, 
                e.event_date,
                e.capacity,
                (e.event_date = '$today') as is_live,
                (SELECT COUNT(*) FROM {$table_prefix}check_ins c 
                 JOIN {$table_prefix}registrations r2 ON c.registration_id = r2.id 
                 WHERE r2.event_id = e.id) as checked_in
               FROM {$table_prefix}events e
               ORDER BY is_live DESC, e.event_date DESC, e.id DESC"; 
$report_res = mysqli_query($conn, $report_sql);
?>

<style>
    .report-container { display: grid; grid-template-columns: 320px 1fr; gap: 24px; align-items: start; }
    .summary-card { background: #f3edf7; color: #21005d; padding: 40px 24px; border-radius: 28px; text-align: center; border: 1px solid rgba(103, 80, 164, 0.1); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    
    .progress-circle {
        width: 140px; height: 140px; border-radius: 50%; margin: 0 auto 24px;
        background: radial-gradient(closest-side, #f3edf7 82%, transparent 83% 100%),
                    conic-gradient(var(--m3-primary) <?php echo $attendance_rate; ?>%, #e6e1e5 0);
        display: flex; flex-direction: column; align-items: center; justify-content: center;
    }

    .table-holder { background: #ffffff; border: 1px solid #cac4d0; border-radius: 24px; overflow: hidden; }
    .m3-report-table { width: 100%; border-collapse: collapse; }
    .m3-report-table th { background: #f7f2fa; padding: 18px 24px; text-align: left; font-size: 13px; font-weight: 600; color: #49454f; border-bottom: 1px solid #cac4d0; }
    .m3-report-table td { padding: 20px 24px; border-bottom: 1px solid #f2f0f4; font-size: 14px; vertical-align: middle; }

    .bar-bg { width: 120px; height: 6px; background: #e6e1e5; border-radius: 10px; overflow: hidden; margin-top: 6px; }
    .bar-fill { height: 100%; background: var(--m3-primary); border-radius: 10px; transition: width 1s ease; }

    /* Live Row Highlighting */
    .row-live { background-color: rgba(0, 123, 255, 0.03); }

    .status-ongoing { color: #007bff; font-weight: 800; font-size: 12px; display: flex; align-items: center; justify-content: center; gap: 4px; }
    .status-past { color: #146c2e; display: flex; align-items: center; justify-content: center; }
    
    /* Live Pulse Dot */
    .pulse-dot {
        width: 8px; height: 8px; background: #007bff; border-radius: 50%;
        box-shadow: 0 0 0 rgba(0, 123, 255, 0.4);
        animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(0, 123, 255, 0); }
        100% { box-shadow: 0 0 0 0 rgba(0, 123, 255, 0); }
    }
</style>

<div style="margin-bottom: 32px;">
    <h2 style="margin: 0; font-size: 28px; font-weight: 400; color: #1c1b1f;">System Analytics</h2>
    <p style="color: #49454f; margin-top: 4px;">Monitor real-time event check-ins and capacity status</p>
</div>

<div class="report-container">
    <div class="summary-card">
        <div class="progress-circle">
            <span style="font-size: 28px; font-weight: 600; color: var(--m3-primary);"><?php echo $attendance_rate; ?>%</span>
            <span style="font-size: 11px; font-weight: 700; text-transform: uppercase; opacity: 0.7;">Occupancy</span>
        </div>
        <h3 style="margin: 0; font-weight: 500;">Venue Utilization</h3>
        <div style="display: flex; justify-content: space-around; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 24px; margin-top: 20px;">
            <div>
                <div style="font-size: 22px; font-weight: 600;"><?php echo $total_capacity; ?></div>
                <div style="font-size: 10px; font-weight: 700; color: #79747e; text-transform: uppercase;">Total Seats</div>
            </div>
            <div>
                <div style="font-size: 22px; font-weight: 600;"><?php echo $total_checkin; ?></div>
                <div style="font-size: 10px; font-weight: 700; color: #79747e; text-transform: uppercase;">Occupied</div>
            </div>
        </div>
    </div>

    <div class="table-holder">
        <table class="m3-report-table">
            <thead>
                <tr>
                    <th>EVENT DETAILS</th>
                    <th>DATE</th>
                    <th>CAPACITY UTILIZATION</th>
                    <th style="text-align: center;">STATUS</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($report_res)): 
                    $util_rate = ($row['capacity'] > 0) ? round(($row['checked_in'] / $row['capacity']) * 100) : 0;
                    $is_today = ($row['event_date'] == $today);
                    $is_past = ($row['event_date'] < $today);
                ?>
                <tr class="<?php echo $is_today ? 'row-live' : ''; ?>">
                    <td>
                        <div style="font-weight: 600; color: #1c1b1f; display: flex; align-items: center; gap: 8px;">
                            <?php if($is_today): ?><div class="pulse-dot"></div><?php endif; ?>
                            <?php echo htmlspecialchars($row['event_title']); ?>
                        </div>
                    </td>
                    <td style="color: #49454f; font-weight: 500;">
                        <?php echo ($is_today) ? '<b>Today</b>' : date('d M, Y', strtotime($row['event_date'])); ?>
                    </td>
                    <td>
                        <div style="display: flex; justify-content: space-between; align-items: center; width: 120px;">
                            <span style="font-size: 12px; font-weight: 600;"><?php echo $util_rate; ?>%</span>
                            <span style="font-size: 11px; color: #79747e;"><?php echo $row['checked_in']; ?> / <?php echo $row['capacity']; ?></span>
                        </div>
                        <div class="bar-bg"><div class="bar-fill" style="width: <?php echo $util_rate; ?>%;"></div></div>
                    </td>
                    <td style="text-align: center;">
                        <?php if ($is_today): ?>
                            <div class="status-ongoing">
                                <span class="material-icons-sharp" style="font-size: 18px;">sensors</span> LIVE
                            </div>
                        <?php elseif ($is_past): ?>
                            <div class="status-past">
                                <span class="material-icons-sharp" style="font-size: 20px;">check_circle</span>
                            </div>
                        <?php else: ?>
                            <span class="material-icons-sharp" style="color: #cac4d0;">update</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>