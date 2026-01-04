<?php
/**
 * Filename   : manage_registrations.php
 * Path       : /public_html/event-management-system/admin/manage_registrations.php
 * Module     : Registration Management (Fixed Responsive Layout)
 */

include 'header.php';

if (!isset($_GET['event_id'])) {
    echo "<script>window.location.href='events_list.php';</script>";
    exit();
}

$event_id = intval($_GET['event_id']);

$event_res = mysqli_query($conn, "SELECT event_title, event_date FROM {$table_prefix}events WHERE id = $event_id");
$event = mysqli_fetch_assoc($event_res);

if (!$event) {
    die("Error: Event not found.");
}

$query = "SELECT r.ticket_number, r.registration_date, r.payment_status, 
                 a.full_name, a.email, a.phone, a.company_org
          FROM {$table_prefix}registrations r
          JOIN {$table_prefix}attendees a ON r.attendee_id = a.id
          WHERE r.event_id = $event_id
          ORDER BY r.registration_date DESC";

$registrations = mysqli_query($conn, $query);
?>

<style>
    /* 1. Fix Root Overflow */
    html, body {
        max-width: 100%;
        overflow-x: hidden;
    }

    /* 2. Responsive Header Section */
    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap; /* Allows search box to drop down on small screens */
        gap: 20px;
        margin-bottom: 32px;
    }

    .title-group {
        min-width: 300px;
        flex: 1;
    }

    .search-container {
        position: relative;
        width: 100%;
        max-width: 350px;
    }

    .search-input {
        width: 100%;
        padding: 14px 14px 14px 52px;
        border-radius: 100px;
        border: 1px solid var(--m3-outline);
        background: white;
        font-size: 16px;
        outline: none;
        transition: 0.2s;
        box-sizing: border-box; /* Ensures padding doesn't increase width */
    }

    .search-input:focus {
        border-color: var(--m3-primary);
        box-shadow: 0 0 0 2px var(--m3-secondary-container);
    }

    .search-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #49454f;
    }

    /* 3. Table Responsive Wrapper (Crucial) */
    .table-container {
        width: 100%;
        overflow-x: auto; /* Enables horizontal scrolling for the table ONLY */
        background: white;
        border-radius: 28px;
        border: 1px solid #e6e1e5;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        box-sizing: border-box;
    }

    .card-table {
        width: 100%;
        min-width: 700px; /* Forces table to keep structure on small screens */
        border-collapse: collapse;
    }

    th { background: #f3edf7; padding: 20px; text-align: left; font-weight: 500; font-size: 14px; color: #49454f; white-space: nowrap; }
    td { padding: 18px 20px; border-bottom: 1px solid #f1f1f1; vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    tr:hover { background: #fbf8fd; }

    .qr-thumb {
        width: 44px; height: 44px; border-radius: 8px; border: 1px solid #eee;
        cursor: pointer; transition: 0.2s;
    }

    .status-pill {
        padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 700;
        letter-spacing: 0.5px;
        display: inline-block;
    }
    .status-paid { background: #e6f4ea; color: #1e7e34; }
    .status-free { background: #f3edf7; color: var(--m3-primary); }

    /* 4. Modal Fixes */
    #qrModal {
        display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6);
        backdrop-filter: blur(8px); z-index: 3000; align-items: center; justify-content: center;
        padding: 20px;
    }
    .modal-card {
        background: white; padding: 40px; border-radius: 32px; text-align: center;
        box-shadow: 0 24px 48px rgba(0,0,0,0.3); max-width: 400px; width: 100%;
        box-sizing: border-box;
    }

    /* Mobile adjustments for the main content area inside header.php wrapper */
    @media (max-width: 768px) {
        .header-section { align-items: flex-start; }
        .title-group h1 { font-size: 24px; }
        .search-container { max-width: 100%; }
    }
</style>

<div class="header-section">
    <div class="title-group">
        <a href="manage_events.php" style="text-decoration:none; color:var(--m3-primary); display:flex; align-items:center; gap:5px; margin-bottom:10px; font-weight: 500;">
            <span class="material-icons-sharp" style="font-size: 20px;">arrow_back</span> Back to Events
        </a>
        <h1 style="margin:0; font-weight:400;"><?php echo htmlspecialchars($event['event_title']); ?></h1>
        <p style="margin:5px 0 0; color:#49454f;">Registered Attendees for this session</p>
    </div>

    <div class="search-container">
        <span class="material-icons-sharp search-icon">search</span>
        <input type="text" id="regSearch" class="search-input" placeholder="Quick search..." onkeyup="filterRegistrations()">
    </div>
</div>

<div class="table-container">
    <table class="card-table" id="regTable">
        <thead>
            <tr>
                <th>Ticket ID</th>
                <th>Attendee</th>
                <th>Contact</th>
                <th>Payment</th>
                <th>QR</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($registrations)): ?>
            <tr>
                <td style="font-family: monospace; font-weight: 700; color: var(--m3-primary);"><?php echo $row['ticket_number']; ?></td>
                <td>
                    <div style="font-weight: 500; color: #1c1b1f;"><?php echo htmlspecialchars($row['full_name']); ?></div>
                    <div style="font-size: 12px; color: #79747e;"><?php echo htmlspecialchars($row['company_org'] ?: 'Personal'); ?></div>
                </td>
                <td>
                    <div style="font-size:13px;"><?php echo htmlspecialchars($row['email']); ?></div>
                </td>
                <td>
                    <span class="status-pill <?php echo ($row['payment_status'] == 'Paid') ? 'status-paid' : 'status-free'; ?>">
                        <?php echo strtoupper($row['payment_status']); ?>
                    </span>
                </td>
                <td>
                    <img src="qrcodes/<?php echo $row['ticket_number']; ?>.png" 
                         class="qr-thumb" 
                         onclick="openQRModal('<?php echo $row['ticket_number']; ?>', '<?php echo addslashes($row['full_name']); ?>')">
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div id="qrModal" onclick="closeModal()">
    <div class="modal-card" onclick="event.stopPropagation()">
        <h2 id="modalName" style="margin-top:0; font-weight:400;">Attendee</h2>
        <div style="padding: 20px; background: #f8f9fa; border-radius: 24px; margin: 20px 0; border: 1px solid #eee;">
            <img id="modalImg" src="" style="width: 200px; height: 200px; display: block; margin: 0 auto; max-width: 100%;">
            <div id="modalTicket" style="margin-top:15px; font-family:monospace; font-weight:700; font-size:20px;">ID</div>
        </div>
        <button onclick="closeModal()" style="background:var(--m3-primary); color:white; border:none; padding:12px 30px; border-radius:100px; cursor:pointer; width: 100%;">CLOSE</button>
    </div>
</div>

<script>
    function filterRegistrations() {
        let input = document.getElementById('regSearch').value.toUpperCase();
        let tr = document.getElementById('regTable').getElementsByTagName('tr');
        for (let i = 1; i < tr.length; i++) {
            let text = tr[i].textContent || tr[i].innerText;
            tr[i].style.display = text.toUpperCase().indexOf(input) > -1 ? "" : "none";
        }
    }
    function openQRModal(id, name) {
        document.getElementById('modalImg').src = 'qrcodes/' + id + '.png';
        document.getElementById('modalName').innerText = name;
        document.getElementById('modalTicket').innerText = id;
        document.getElementById('qrModal').style.display = 'flex';
    }
    function closeModal() {
        document.getElementById('qrModal').style.display = 'none';
    }
</script>

<?php include 'footer.php'; ?>