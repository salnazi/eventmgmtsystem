<?php
/**
 * Filename    : events_list.php
 * Path        : admin/events_list.php
 * Module      : Event Directory (Table View)
 */

include 'header.php';

// Fetch all events from the database
$sql = "SELECT * FROM {$table_prefix}events ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);
?>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        padding: 0 10px;
    }

    /* M3 Table Card Container */
    .table-card {
        background: white;
        border: 1px solid #cac4d0;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .m3-table {
        width: 100%;
        border-collapse: collapse;
    }

    .m3-table th {
        background: #f3edf7;
        padding: 16px;
        text-align: left;
        font-size: 14px;
        font-weight: 500;
        color: #1d1b20;
    }

    .m3-table td {
        padding: 16px;
        border-bottom: 1px solid #f2f0f4;
        font-size: 14px;
        color: #49454f;
        vertical-align: middle;
    }

    /* Status Chips */
    .status-chip {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-upcoming { background: #eaddff; color: #21005d; }
    .status-ongoing { background: #ffd9e2; color: #3e001d; }
    .status-completed { background: #e6e1e5; color: #49454f; }
    .status-cancelled { background: #fce8e6; color: #b3261e; }

    /* Action Buttons */
    .action-link {
        text-decoration: none;
        color: var(--m3-primary);
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 8px 12px;
        border-radius: 100px;
        transition: background 0.2s;
    }

    .action-link:hover {
        background: #eaddff;
    }

    .action-link.edit-btn { color: #6750A4; }
    .action-link.reg-btn { color: #006a6a; }

    /* FAB */
    .fab-btn {
        position: fixed;
        bottom: 32px;
        right: 32px;
        background: var(--m3-primary-container);
        color: var(--m3-on-primary-container);
        padding: 16px 24px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 100;
    }
</style>

<div class="page-header">
    <div>
        <h2 style="margin: 0; font-weight: 400;">Events Directory</h2>
        <p style="margin: 4px 0 0 0; font-size: 13px; color: #666;">View and manage all scheduled gatherings</p>
    </div>
</div>

<div class="table-card">
    <table class="m3-table">
        <thead>
            <tr>
                <th>Status</th>
                <th>Event Title</th>
                <th>Date & Time</th>
                <th>Venue</th>
                <th>Capacity</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): 
                    $status_class = 'status-' . strtolower($row['status']);
                ?>
                <tr>
                    <td>
                        <span class="status-chip <?php echo $status_class; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                    <td style="font-weight: 500; color: #1c1b1f;">
                        <?php echo htmlspecialchars($row['event_title']); ?>
                    </td>
                    <td>
                        <div style="font-weight: 500;"><?php echo date('M d, Y', strtotime($row['event_date'])); ?></div>
                        <div style="font-size: 12px; color: #777;"><?php echo date('h:i A', strtotime($row['event_time'])); ?></div>
                    </td>
                    <td><?php echo htmlspecialchars($row['venue']); ?></td>
                    <td>
                        <span style="background: #f3edf7; padding: 4px 8px; border-radius: 4px;">
                            <?php echo $row['capacity']; ?> Max
                        </span>
                    </td>
                    <td style="text-align: right; white-space: nowrap;">
                        <a href="attendees.php?event_filter=<?php echo $row['id']; ?>" class="action-link reg-btn">
                            <span class="material-icons-sharp" style="font-size: 18px;">people</span>
                            GUESTS
                        </a>
                        <a href="add_event.php?edit_id=<?php echo $row['id']; ?>" class="action-link edit-btn">
                            <span class="material-icons-sharp" style="font-size: 18px;">edit</span>
                            EDIT
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 48px; color: #777;">
                        No events found in the database.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<a href="add_event.php" class="fab-btn">
    <span class="material-icons-sharp">add</span>
    <span style="font-weight: 500;">CREATE EVENT</span>
</a>

<?php include 'footer.php'; ?>