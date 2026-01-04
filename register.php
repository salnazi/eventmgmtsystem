<?php
/**
 * Filename   : register.php
 * Path       : /public_html/event-management-system/register.php
 * Module     : Public Event Registration (Fixed Variable Warning)
 */
include 'db_connect.php'; // Changed as requested

// Initialize variables to avoid Undefined Variable warnings
$success_msg = "";
$error_msg = "";
$qr_api_url = "";
$ticket_number = "";

// 1. Setup QR Folder
$qr_folder = 'admin/qrcodes/';
if (!file_exists($qr_folder)) {
    mkdir($qr_folder, 0777, true);
}

// 2. Validate Event ID
if (!isset($_GET['event_id'])) {
    header("Location: index.php");
    exit();
}

$event_id = intval($_GET['event_id']);
$event_res = mysqli_query($conn, "SELECT * FROM {$table_prefix}events WHERE id = $event_id");
$event = mysqli_fetch_assoc($event_res);

if (!$event) {
    die("Event not found.");
}

// 3. Handle Registration Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);

    // Check if attendee already exists
    $check_user = mysqli_query($conn, "SELECT id FROM {$table_prefix}attendees WHERE email = '$email'");
    
    if (mysqli_num_rows($check_user) > 0) {
        $row = mysqli_fetch_assoc($check_user);
        $attendee_id = $row['id'];
    } else {
        mysqli_query($conn, "INSERT INTO {$table_prefix}attendees (full_name, email, phone, company_org) VALUES ('$full_name', '$email', '$phone', '$company')");
        $attendee_id = mysqli_insert_id($conn);
    }

    // Check if already registered
    $check_reg = mysqli_query($conn, "SELECT id FROM {$table_prefix}registrations WHERE event_id = $event_id AND attendee_id = $attendee_id");
    
    if (mysqli_num_rows($check_reg) > 0) {
        $error_msg = "You are already registered for this event.";
    } else {
        // Generate Ticket ID
        $ticket_number = "TIC-" . strtoupper(substr(md5(time().$email), 0, 6));
        
        // Generate QR Code URL
        $qr_data = $ticket_number;
        $qr_api_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . $qr_data;
        
        // Save QR locally
        $local_qr_path = $qr_folder . $ticket_number . ".png";
        @file_put_contents($local_qr_path, file_get_contents($qr_api_url));

        $sql = "INSERT INTO {$table_prefix}registrations (event_id, attendee_id, ticket_number, payment_status) VALUES ($event_id, $attendee_id, '$ticket_number', 'Free')";
        
        if (mysqli_query($conn, $sql)) {
            $success_msg = "Registration Successful!";
        } else {
            $error_msg = "Error processing registration.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | <?php echo htmlspecialchars($event['event_title']); ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    
    <style>
        :root {
            --m3-surface: #fef7ff;
            --m3-primary: #6750a4;
            --m3-outline: #79747e;
            --m3-error: #b3261e;
        }

        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('hero.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .reg-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 32px;
            box-shadow: 0 24px 48px rgba(0,0,0,0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
        }

        .event-header h1 { font-size: 26px; font-weight: 500; margin: 0 0 10px; color: #1c1b1f; }
        
        .event-info-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eaddff;
            color: #21005d;
            padding: 8px 16px;
            border-radius: 100px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .input-group { position: relative; margin-bottom: 20px; text-align: left; }

        .m3-input {
            width: 100%;
            padding: 16px;
            border: 1px solid var(--m3-outline);
            border-radius: 12px;
            font-size: 16px;
            box-sizing: border-box;
            background: white;
            outline: none;
        }

        .m3-input:focus { border: 2px solid var(--m3-primary); }

        .input-label {
            position: absolute;
            left: 12px;
            top: -10px;
            background: white;
            padding: 0 4px;
            font-size: 12px;
            color: var(--m3-primary);
            font-weight: 500;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--m3-primary);
            color: white;
            border: none;
            border-radius: 100px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
        }

        .ticket-box {
            background: white;
            padding: 20px;
            border-radius: 20px;
            border: 2px dashed var(--m3-primary);
            margin: 20px 0;
        }

        .msg { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .error { background: #fffbfa; color: var(--m3-error); border: 1px solid var(--m3-error); }
    </style>
</head>
<body>

    <div class="reg-card">
        <?php if($success_msg): ?>
            <div class="event-header">
                <span class="material-icons-sharp" style="font-size: 50px; color: #1e7e34;">check_circle</span>
                <h1>Success!</h1>
                <p>Registration for <b><?php echo htmlspecialchars($event['event_title']); ?></b> confirmed.</p>
            </div>

            <div class="ticket-box">
                <img src="<?php echo $qr_api_url; ?>" alt="QR" style="width: 180px;">
                <h2 style="margin: 10px 0; letter-spacing: 2px;"><?php echo $ticket_number; ?></h2>
                <p style="font-size: 12px; color: #79747e;">Save this QR code for entry</p>
            </div>

            <a href="index.php" style="text-decoration:none; color:var(--m3-primary); font-weight:500;">Return to Home</a>

        <?php else: ?>
            <div class="event-header">
                <h1>Register</h1>
                <div class="event-info-pill">
                    <span class="material-icons-sharp" style="font-size: 16px;">event</span>
                    <?php echo htmlspecialchars($event['event_title']); ?>
                </div>
            </div>

            <?php if($error_msg): ?>
                <div class="msg error"><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="input-group">
                    <label class="input-label">Full Name</label>
                    <input type="text" name="full_name" class="m3-input" required placeholder="John Doe">
                </div>
                <div class="input-group">
                    <label class="input-label">Email</label>
                    <input type="email" name="email" class="m3-input" required placeholder="john@example.com">
                </div>
                <div class="input-group">
                    <label class="input-label">Phone</label>
                    <input type="text" name="phone" class="m3-input" placeholder="Optional">
                </div>
                <div class="input-group">
                    <label class="input-label">Company</label>
                    <input type="text" name="company" class="m3-input" placeholder="Optional">
                </div>
                <button type="submit" class="btn-submit">Confirm Registration</button>
            </form>
            <br>
            <a href="index.php" style="color: #79747e; font-size: 14px; text-decoration: none;">Cancel</a>
        <?php endif; ?>
    </div>

</body>
</html>