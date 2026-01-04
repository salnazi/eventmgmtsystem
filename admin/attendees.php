<?php
/**
 * Filename    : attendees.php
 * Path        : admin/attendees.php
 */

// Disable "Deprecated" warnings for PHP 8+ compatibility with phpqrcode
error_reporting(E_ALL & ~E_DEPRECATED); 
ini_set('display_errors', 1);

include 'header.php'; 

// Path logic
$qr_lib = 'phpqrcode/qrlib.php';
if (file_exists($qr_lib)) { include_once $qr_lib; }

$message = "";

// --- 1. HANDLE DELETE ---
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    if (mysqli_query($conn, "DELETE FROM {$table_prefix}attendees WHERE id = $del_id")) {
        echo "<script>window.location.href='attendees.php?msg=deleted';</script>";
        exit;
    }
}

// --- 2. HANDLE EDIT ---
if (isset($_POST['edit_guest'])) {
    $id = intval($_POST['attendee_id']);
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $org = mysqli_real_escape_string($conn, $_POST['company_org']);

    if(mysqli_query($conn, "UPDATE {$table_prefix}attendees SET full_name='$name', email='$email', phone='$phone', company_org='$org' WHERE id=$id")){
        $message = "<div class='msg-toast success'>Guest details updated.</div>";
    }
}

// --- 3. HANDLE ADD GUEST ---
if (isset($_POST['add_guest'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $org     = mysqli_real_escape_string($conn, $_POST['company_org']);
    $event_id = $_POST['event_id'];

    $sql_att = "INSERT INTO {$table_prefix}attendees (full_name, email, phone, company_org) VALUES ('$name', '$email', '$phone', '$org')";
    
    if (mysqli_query($conn, $sql_att)) {
        $attendee_id = mysqli_insert_id($conn);
        $ticket_id = "TIC-" . strtoupper(substr(md5(time() . $email), 0, 8));
        $qr_path = 'qrcodes/' . $ticket_id . '.png';
        if (!file_exists('qrcodes')) { mkdir('qrcodes', 0777, true); }
        if (file_exists($qr_lib)) { QRcode::png($ticket_id, $qr_path, 'L', 4, 2); }

        $sql_reg = "INSERT INTO {$table_prefix}registrations (event_id, attendee_id, ticket_number) VALUES ('$event_id', '$attendee_id', '$ticket_id')";
        mysqli_query($conn, $sql_reg);
        $message = "<div class='msg-toast success'>✅ Guest added & Ticket $ticket_id generated!</div>";
    }
}

// --- 4. PAGINATION & FILTER LOGIC ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$filter_event = isset($_GET['event_filter']) ? $_GET['event_filter'] : '';
$where_clause = "";
if ($filter_event !== '') {
    $where_clause = " WHERE r.event_id = " . intval($filter_event);
}

// Get Total Records for Pagination
$total_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM {$table_prefix}attendees a LEFT JOIN {$table_prefix}registrations r ON a.id = r.attendee_id $where_clause");
$total_row = mysqli_fetch_assoc($total_res);
$total_pages = ceil($total_row['total'] / $limit);

// Fetch Data with Pagination and Join
$sql = "SELECT a.*, r.ticket_number, e.event_title 
        FROM {$table_prefix}attendees a 
        LEFT JOIN {$table_prefix}registrations r ON a.id = r.attendee_id 
        LEFT JOIN {$table_prefix}events e ON r.event_id = e.id
        $where_clause
        ORDER BY a.id DESC 
        LIMIT $limit OFFSET $offset";

$result = mysqli_query($conn, $sql);
$events_res = mysqli_query($conn, "SELECT id, event_title FROM {$table_prefix}events");
?>

<style>
    /* M3 Styles */
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; padding: 0 10px; }
    .header-left { display: flex; align-items: center; gap: 20px; }
    .header-right { display: flex; align-items: center; gap: 12px; }

    .m3-select { padding: 10px 16px; border-radius: 100px; border: 1px solid #79747e; background: #fff; font-size: 14px; cursor: pointer; }
    .search-box { padding: 10px 20px; border-radius: 100px; border: 1px solid #ccc; width: 220px; outline: none; }

    .table-card { background: white; border: 1px solid #cac4d0; border-radius: 24px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .m3-table { width: 100%; border-collapse: collapse; }
    .m3-table th { background: #f3edf7; padding: 16px; text-align: left; font-size: 14px; font-weight: 500; }
    .m3-table td { padding: 16px; border-bottom: 1px solid #f2f0f4; font-size: 14px; }
    
    .event-pill { background: #eaddff; color: #21005d; padding: 4px 12px; border-radius: 100px; font-size: 11px; font-weight: 500; }
    .action-btn { cursor: pointer; padding: 8px; border-radius: 50%; transition: 0.2s; font-size: 20px; vertical-align: middle; }
    .action-btn:hover { background: #eaddff; }
    
    /* Pagination */
    .pagination-container { display: flex; justify-content: center; align-items: center; gap: 8px; margin: 30px 0; }
    .page-link { padding: 8px 16px; border-radius: 100px; text-decoration: none; color: #49454f; background: #f3edf7; font-size: 14px; }
    .page-link.active { background: var(--m3-primary); color: white; }
    
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); display: none; align-items: center; justify-content: center; z-index: 2000; backdrop-filter: blur(5px); }
    .modal-card { background: #fffbfe; width: 90%; max-width: 400px; padding: 28px; border-radius: 28px; }
    .show-modal { display: flex; }
    .m3-input { width: 100%; padding: 14px; margin: 8px 0 16px; border-radius: 12px; border: 1px solid #79747e; box-sizing: border-box; }
    .msg-toast { padding: 12px 20px; border-radius: 12px; background: #e6f4ea; color: #1e7e34; margin-bottom: 20px; border: 1px solid #1e7e34; }
    .qr-thumb { width: 40px; height: 40px; border-radius: 6px; border: 1px solid #eee; }
</style>

<?php echo $message; ?>

<div class="page-header">
    <div class="header-left">
        <div>
            <h2 style="font-weight: 400; margin:0;">Guest Directory</h2>
            <p style="margin:0; font-size:13px; color:#666;">Manage attendees and tickets</p>
        </div>
        <select class="m3-select" onchange="location.href='attendees.php?event_filter=' + this.value">
            <option value="">All Events</option>
            <?php 
            mysqli_data_seek($events_res, 0);
            while($ev = mysqli_fetch_assoc($events_res)): ?>
                <option value="<?php echo $ev['id']; ?>" <?php echo ($filter_event == $ev['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($ev['event_title']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    
    <div class="header-right">
        <input type="text" id="guestSearch" class="search-box" placeholder="Search guests...">
        <button onclick="openModal('addGuestModal')" class="material-icons-sharp" style="background: var(--m3-primary); color: white; border:none; padding:12px; border-radius:50%; cursor:pointer;">person_add</button>
    </div>
</div>

<div class="table-card">
    <table class="m3-table">
        <thead>
            <tr>
                <th>QR</th>
                <th>Guest Name</th>
                <th>Assigned Event</th>
                <th>Ticket ID</th>
                <th>Email / Phone</th>
                <th>Organization</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody id="attendeeBody">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <?php if($row['ticket_number']): ?>
                            <img src="qrcodes/<?php echo $row['ticket_number']; ?>.png" class="qr-thumb" alt="QR">
                        <?php else: ?>
                            <span class="material-icons-sharp" style="color:#ccc">qr_code</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight: 500;"><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><span class="event-pill"><?php echo htmlspecialchars($row['event_title'] ?? 'N/A'); ?></span></td>
                    <td><code style="background:#f3edf7; padding:4px 8px; border-radius:4px;"><?php echo $row['ticket_number'] ?? 'N/A'; ?></code></td>
                    <td>
                        <div style="font-size:13px;"><?php echo htmlspecialchars($row['email']); ?></div>
                        <div style="font-size:11px; color:#777;"><?php echo htmlspecialchars($row['phone']); ?></div>
                    </td>
                    <td><?php echo htmlspecialchars($row['company_org']); ?></td>
                    <td style="text-align: right;">
                        <span class="material-icons-sharp action-btn" onclick='openEditModal(<?php echo json_encode($row); ?>)'>edit</span>
                        <span class="material-icons-sharp action-btn" style="color: #b3261e;" onclick="confirmDelete(<?php echo $row['id']; ?>)">delete_outline</span>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" style="text-align:center; padding:40px; color:#777;">No guests found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="pagination-container">
    <?php if($page > 1): ?>
        <a href="?page=<?php echo $page-1; ?>&event_filter=<?php echo $filter_event; ?>" class="page-link">Prev</a>
    <?php endif; ?>

    <?php for($i=1; $i<=$total_pages; $i++): ?>
        <a href="?page=<?php echo $i; ?>&event_filter=<?php echo $filter_event; ?>" class="page-link <?php echo ($i == $page) ? 'active' : ''; ?>">
            <?php echo $i; ?>
        </a>
    <?php endfor; ?>

    <?php if($page < $total_pages): ?>
        <a href="?page=<?php echo $page+1; ?>&event_filter=<?php echo $filter_event; ?>" class="page-link">Next</a>
    <?php endif; ?>
</div>

<div class="modal-overlay" id="addGuestModal">
    <div class="modal-card">
        <h3 style="margin-top:0; font-weight:400;">Add New Guest</h3>
        <form method="POST">
            <input type="text" name="full_name" class="m3-input" placeholder="Full Name" required>
            <input type="email" name="email" class="m3-input" placeholder="Email Address" required>
            <input type="text" name="phone" class="m3-input" placeholder="Phone Number">
            <input type="text" name="company_org" class="m3-input" placeholder="Organization">
            <label style="font-size:12px; color:var(--m3-primary)">Assign to Event</label>
            <select name="event_id" class="m3-input" style="background:white;">
                <?php mysqli_data_seek($events_res, 0); while($ev = mysqli_fetch_assoc($events_res)): ?>
                    <option value="<?php echo $ev['id']; ?>"><?php echo htmlspecialchars($ev['event_title']); ?></option>
                <?php endwhile; ?>
            </select>
            <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:10px;">
                <button type="button" onclick="closeModal('addGuestModal')" style="background:none; border:none; cursor:pointer;">CANCEL</button>
                <button type="submit" name="add_guest" style="background:var(--m3-primary); color:white; border:none; padding:12px 24px; border-radius:100px; cursor:pointer;">SAVE</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="deleteModal">
    <div class="modal-card" style="text-align:center;">
        <span class="material-icons-sharp" style="font-size: 48px; color: #b3261e;">warning</span>
        <h3 style="font-weight:400;">Delete this guest?</h3>
        <div style="display:flex; justify-content:center; gap:16px; margin-top:24px;">
            <button onclick="closeModal('deleteModal')" style="background:none; border:none; cursor:pointer;">CANCEL</button>
            <a id="confirmDelBtn" href="#" style="background:#b3261e; color:white; padding:10px 24px; border-radius:100px; text-decoration:none; font-size:14px;">DELETE</a>
        </div>
    </div>
</div>

<div class="modal-overlay" id="editGuestModal">
    <div class="modal-card">
        <h3 style="margin-top:0; font-weight:400;">Update Details</h3>
        <form method="POST">
            <input type="hidden" name="attendee_id" id="edit_id">
            <input type="text" name="full_name" id="edit_name" class="m3-input" placeholder="Name" required>
            <input type="email" name="email" id="edit_email" class="m3-input" placeholder="Email" required>
            <input type="text" name="phone" id="edit_phone" class="m3-input" placeholder="Phone">
            <input type="text" name="company_org" id="edit_org" class="m3-input" placeholder="Organization">
            <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:10px;">
                <button type="button" onclick="closeModal('editGuestModal')" style="background:none; border:none; color:var(--m3-primary); cursor:pointer;">CANCEL</button>
                <button type="submit" name="edit_guest" style="background:var(--m3-primary); color:white; border:none; padding:12px 24px; border-radius:100px; cursor:pointer;">SAVE CHANGES</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).classList.add('show-modal'); }
    function closeModal(id) { document.getElementById(id).classList.remove('show-modal'); }

    function confirmDelete(id) {
        document.getElementById('confirmDelBtn').href = "attendees.php?delete_id=" + id;
        openModal('deleteModal');
    }

    function openEditModal(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_name').value = data.full_name;
        document.getElementById('edit_email').value = data.email;
        document.getElementById('edit_phone').value = data.phone;
        document.getElementById('edit_org').value = data.company_org;
        openModal('editGuestModal');
    }

    // Client-side quick search for the current page
    document.getElementById('guestSearch').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#attendeeBody tr');
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(filter) ? '' : 'none';
        });
    });
</script>

<?php include 'footer.php'; ?>