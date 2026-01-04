<?php
/**
 * Filename    : add_event.php
 * Path        : /admin/add_event.php
 * Module      : Event Creation & Editing Engine
 */
include 'header.php';

$message = "";
$is_edit = false;
$edit_id = 0;

// Initialize variables for the form
$title = $desc = $date = $time = $venue = $cap = $status = "";

// --- 1. FETCH DATA IF EDITING ---
if (isset($_GET['edit_id'])) {
    $is_edit = true;
    $edit_id = intval($_GET['edit_id']);
    $fetch_sql = "SELECT * FROM {$table_prefix}events WHERE id = $edit_id";
    $fetch_res = mysqli_query($conn, $fetch_sql);
    
    if ($row = mysqli_fetch_assoc($fetch_res)) {
        $title  = $row['event_title'];
        $desc   = $row['event_description'];
        $date   = $row['event_date'];
        $time   = $row['event_time'];
        $venue  = $row['venue'];
        $cap    = $row['capacity'];
        $status = $row['status'];
    }
}

// --- 2. HANDLE SUBMISSION (INSERT OR UPDATE) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title   = mysqli_real_escape_string($conn, $_POST['event_title']);
    $desc    = mysqli_real_escape_string($conn, $_POST['event_description']);
    $date    = $_POST['event_date'];
    $time    = $_POST['event_time'];
    $venue   = mysqli_real_escape_string($conn, $_POST['venue']);
    $cap     = (int)$_POST['capacity'];
    $status  = $_POST['status'];

    if (isset($_POST['is_edit_mode']) && $_POST['is_edit_mode'] == "1") {
        // UPDATE EXISTING
        $current_id = intval($_POST['event_id']);
        $sql = "UPDATE {$table_prefix}events SET 
                event_title='$title', 
                event_description='$desc', 
                event_date='$date', 
                event_time='$time', 
                venue='$venue', 
                capacity=$cap, 
                status='$status' 
                WHERE id=$current_id";
        $action_label = "updated";
    } else {
        // INSERT NEW
        $sql = "INSERT INTO {$table_prefix}events (event_title, event_description, event_date, event_time, venue, capacity, status) 
                VALUES ('$title', '$desc', '$date', '$time', '$venue', $cap, '$status')";
        $action_label = "created";
    }

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert-success'>✅ Event $action_label successfully! <a href='events_list.php'>View List</a></div>";
        if(!$is_edit) { // Clear form if it was a new entry
            $title = $desc = $venue = $cap = "";
        }
    } else {
        $message = "<div class='alert-error'>❌ Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<style>
    .form-container { max-width: 800px; background: white; border-radius: 28px; padding: 32px; border: 1px solid #cac4d0; }
    .m3-field { position: relative; margin-bottom: 24px; }
    .m3-input, .m3-select, .m3-textarea { width: 100%; padding: 16px; border: 1px solid var(--m3-outline); border-radius: 8px; font-size: 16px; box-sizing: border-box; background: transparent; outline: none; }
    .m3-input:focus, .m3-textarea:focus { border: 2px solid var(--m3-primary); }
    .m3-label { position: absolute; left: 12px; top: -10px; background: white; padding: 0 4px; font-size: 12px; color: var(--m3-primary); font-weight: 500; }
    .btn-row { display: flex; justify-content: flex-end; gap: 12px; margin-top: 20px; }
    .m3-btn-filled { background: var(--m3-primary); color: white; padding: 12px 24px; border-radius: 100px; border: none; font-weight: 500; cursor: pointer; }
    .m3-btn-text { background: transparent; color: var(--m3-primary); padding: 12px 24px; border-radius: 100px; border: none; font-weight: 500; cursor: pointer; text-decoration: none; }
    .alert-success { background: #e6f4ea; color: #1e7e34; padding: 16px; border-radius: 12px; margin-bottom: 24px; }
    .alert-error { background: #fce8e6; color: #d93025; padding: 16px; border-radius: 12px; margin-bottom: 24px; }
</style>

<div style="margin-bottom: 24px;">
    <h2 style="margin: 0; font-size: 24px; font-weight: 400;"><?php echo $is_edit ? 'Edit Event' : 'Create New Event'; ?></h2>
    <p style="color: #49454f;"><?php echo $is_edit ? 'Update the details for this gathering' : 'Fill in the details to schedule a new gathering'; ?></p>
</div>

<?php echo $message; ?>

<form action="" method="POST" class="form-container">
    <input type="hidden" name="is_edit_mode" value="<?php echo $is_edit ? '1' : '0'; ?>">
    <input type="hidden" name="event_id" value="<?php echo $edit_id; ?>">

    <div class="m3-field">
        <label class="m3-label">Event Title</label>
        <input type="text" name="event_title" class="m3-input" required value="<?php echo htmlspecialchars($title); ?>" placeholder="e.g. Annual Tech Conference">
    </div>

    <div class="m3-field">
        <label class="m3-label">Description</label>
        <textarea name="event_description" class="m3-textarea" rows="3" placeholder="Brief summary of the event..."><?php echo htmlspecialchars($desc); ?></textarea>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
        <div class="m3-field">
            <label class="m3-label">Date</label>
            <input type="date" name="event_date" class="m3-input" required value="<?php echo $is_edit ? $date : date('Y-m-d'); ?>">
        </div>
        <div class="m3-field">
            <label class="m3-label">Time</label>
            <input type="time" name="event_time" class="m3-input" required value="<?php echo $is_edit ? $time : '10:00'; ?>">
        </div>
    </div>

    <div class="m3-field">
        <label class="m3-label">Venue</label>
        <input type="text" name="venue" class="m3-input" required value="<?php echo htmlspecialchars($venue); ?>" placeholder="Room number or Hall name">
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
        <div class="m3-field">
            <label class="m3-label">Capacity</label>
            <input type="number" name="capacity" class="m3-input" required value="<?php echo $cap; ?>" placeholder="Max guests">
        </div>
        <div class="m3-field">
            <label class="m3-label">Status</label>
            <select name="status" class="m3-select">
                <option value="Upcoming" <?php if($status == 'Upcoming') echo 'selected'; ?>>Upcoming</option>
                <option value="Ongoing" <?php if($status == 'Ongoing') echo 'selected'; ?>>Ongoing</option>
                <option value="Completed" <?php if($status == 'Completed') echo 'selected'; ?>>Completed</option>
                <option value="Cancelled" <?php if($status == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
            </select>
        </div>
    </div>

    <div class="btn-row">
        <a href="events_list.php" class="m3-btn-text">Cancel</a>
        <button type="submit" class="m3-btn-filled">
            <?php echo $is_edit ? 'Update Event' : 'Create Event'; ?>
        </button>
    </div>
</form>

<?php include 'footer.php'; ?>