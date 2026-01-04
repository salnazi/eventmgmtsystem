<?php
/**
 * Filename    : scan_checkin.php
 * Path        : /admin/scan_checkin.php
 * Module      : Professional Glassmorphic Scanner Terminal
 */
include 'header.php';

$message = "";
$attendee_data = null;

// --- 1. VERIFY LOGIC ---
if (isset($_POST['verify_ticket']) || isset($_GET['auto_verify'])) {
    $ticket = mysqli_real_escape_string($conn, $_POST['ticket_number'] ?? $_GET['auto_verify']);
    
    // FIX: Corrected the JOIN condition for events table (e.id = r.event_id)
    $sql = "SELECT r.id as reg_id, r.ticket_number, a.full_name, e.event_title 
            FROM {$table_prefix}registrations r
            JOIN {$table_prefix}attendees a ON r.attendee_id = a.id
            JOIN {$table_prefix}events e ON e.id = r.event_id 
            WHERE r.ticket_number = '$ticket' LIMIT 1";
            
    $res = mysqli_query($conn, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $attendee_data = mysqli_fetch_assoc($res);
    } else {
        $message = "<div class='m3-alert error'>Invalid Ticket: $ticket</div>";
    }
}

// --- 2. CHECK-IN LOGIC ---
if (isset($_POST['confirm_checkin'])) {
    $reg_id = $_POST['reg_id'];
    $ins = "INSERT INTO {$table_prefix}check_ins (registration_id, device_info) VALUES ('$reg_id', 'Terminal-01')";
    if (mysqli_query($conn, $ins)) {
        $message = "<div class='m3-alert success'>Check-in Confirmed!</div>";
    }
}
?>

<script src="https://unpkg.com/html5-qrcode"></script>

<style>
    /* Shallow Layout to fit tablet screens without scrolling */
    body { overflow-y: hidden; } 

    .main-terminal {
        max-width: 900px;
        height: 420px; /* Vertically shallow */
        margin: 20px auto;
        display: flex;
        background: rgba(255, 255, 255, 0.7); /* Glassmorphism */
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 32px; /* High-density corners */
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1); /* Soft elevation */
    }

    /* Left: Hardware Scanning Zone (50%) */
    .qr-zone {
        flex: 1;
        background: #f8f9fa; /* Light grey differentiate from software zone */
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-right: 1px solid #eee;
    }

    #reader {
        width: 220px !important;
        height: 220px !important;
        border-radius: 20px;
        overflow: hidden;
        border: none !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    /* Right: Software/Input Zone (50%) */
    .input-zone {
        flex: 1;
        padding: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .manual-box {
        width: 100%;
        max-width: 280px; /* Locked small width */
    }

    .m3-input-compact {
        width: 100%;
        padding: 16px;
        border: 2px solid #e0e0e0;
        border-radius: 16px;
        font-size: 18px;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        box-sizing: border-box;
        transition: 0.3s;
        margin-bottom: 16px;
    }

    .m3-input-compact:focus {
        border-color: var(--m3-primary);
        outline: none;
        background: white;
    }

    .verify-btn {
        width: 100%;
        background: var(--m3-primary);
        color: white;
        border: none;
        padding: 14px 28px;
        border-radius: 100px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    /* Verified Card (Glassmorphism Variant) */
    .verified-card {
        width: 100%;
        max-width: 320px;
        background: #f3edf7;
        padding: 24px;
        border-radius: 24px;
        border: 1px solid var(--m3-primary);
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn { from { opacity:0; transform: scale(0.9); } to { opacity:1; transform: scale(1); } }

    .m3-alert { position: absolute; top: 80px; left: 50%; transform: translateX(-50%); z-index: 100; padding: 12px 24px; border-radius: 100px; font-weight: 500; }
    .success { background: #e6f4ea; color: #1e7e34; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .error { background: #fce8e6; color: #d93025; }
</style>

<div style="text-align: center; margin-top: 15px;">
    <h3 style="font-weight: 500; color: #1c1b1f; margin: 0;">Gate Entry Terminal</h3>
</div>

<?php echo $message; ?>

<div class="main-terminal">
    <div class="qr-zone">
        <div id="reader"></div>
        <p style="margin-top: 15px; color: #777; font-size: 12px; font-weight: 500;">ALIGN QR CODE IN WINDOW</p>
    </div>

    <div class="input-zone">
        <?php if (!$attendee_data): ?>
            <div class="manual-box">
                <div style="font-size: 13px; color: #666; margin-bottom: 15px; font-weight: 500;">WAITING FOR SCAN OR INPUT</div>
                <form method="POST">
                    <input type="text" name="ticket_number" class="m3-input-compact" placeholder="TICKET ID" required autofocus autocomplete="off">
                    <button type="submit" name="verify_ticket" class="verify-btn">VERIFY GUEST</button>
                </form>
            </div>
        <?php else: ?>
            <div class="verified-card">
                <div style="color: var(--m3-primary); font-size: 11px; font-weight: 800; letter-spacing: 1px; margin-bottom: 10px;">GUEST VERIFIED</div>
                <h2 style="margin: 0; font-size: 22px; font-weight: 400;"><?php echo htmlspecialchars($attendee_data['full_name']); ?></h2>
                <p style="margin: 5px 0 20px; color: #666; font-size: 14px;"><?php echo $attendee_data['event_title']; ?></p>
                
                <form method="POST">
                    <input type="hidden" name="reg_id" value="<?php echo $attendee_data['reg_id']; ?>">
                    <button type="submit" name="confirm_checkin" class="verify-btn" style="background: #1e8e3e;">GRANT ACCESS</button>
                </form>
                <a href="scan_checkin.php" style="display:block; margin-top: 15px; font-size: 12px; color: #666; text-decoration: none;">CANCEL</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function onScanSuccess(decodedText) {
        // Stop scanning and redirect
        html5QrcodeScanner.clear();
        window.location.href = "scan_checkin.php?auto_verify=" + decodedText;
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", 
        { 
            fps: 20, 
            qrbox: { width: 180, height: 180 },
            aspectRatio: 1.0 
        },
        false
    );
    html5QrcodeScanner.render(onScanSuccess);
</script>

<?php include 'footer.php'; ?>