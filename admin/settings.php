<?php
/**
 * Filename   : settings.php
 * Author     : Salim Nazir / JA Square
 * Email      : salnazi@gmail.com
 * Powered By : JA Square
 * Path       : /public_html/event-management-system/settings.php
 * Module     : Profile & System Configuration
 */
include 'header.php';

$message = "";

// Handle Profile Update
if (isset($_POST['update_profile'])) {
    $new_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $user_id  = $_SESSION['user_id'];

    $sql = "UPDATE {$table_prefix}users SET full_name = '$new_name' WHERE id = '$user_id'";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['user_name'] = $new_name;
        $message = "<div class='m3-alert success'>✅ Profile updated successfully!</div>";
    }
}
?>

<style>
    .settings-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 40px;
    }

    .settings-nav {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .settings-nav-item {
        padding: 12px 16px;
        border-radius: 100px;
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: #49454f;
        font-weight: 500;
        font-size: 14px;
        transition: 0.2s;
    }

    .settings-nav-item.active {
        background-color: var(--m3-secondary-container);
        color: var(--m3-on-secondary-container);
    }

    .settings-card {
        background: white;
        border: 1px solid #cac4d0;
        border-radius: 24px;
        padding: 32px;
    }

    .setting-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 0;
        border-bottom: 1px solid #f2f0f4;
    }

    .setting-row:last-child { border-bottom: none; }

    .m3-alert {
        padding: 16px;
        border-radius: 12px;
        margin-bottom: 24px;
    }
    .success { background: #e6f4ea; color: #1e7e34; }

    /* M3 Toggle Switch */
    .switch {
        position: relative;
        display: inline-block;
        width: 52px;
        height: 32px;
    }

    .switch input { opacity: 0; width: 0; height: 0; }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #79747e;
        transition: .4s;
        border-radius: 32px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 24px; width: 24px;
        left: 4px; bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked + .slider { background-color: var(--m3-primary); }
    input:checked + .slider:before { transform: translateX(20px); }
</style>

<div style="margin-bottom: 32px;">
    <h2 style="margin: 0; font-size: 24px; font-weight: 400;">Settings</h2>
    <p style="color: #49454f;">Manage your account and platform preferences</p>
</div>

<?php echo $message; ?>

<div class="settings-layout">
    <aside class="settings-nav">
        <a href="#" class="settings-nav-item active">
            <span class="material-icons-sharp">person_outline</span> Account Details
        </a>
        <a href="#" class="settings-nav-item">
            <span class="material-icons-sharp">notifications_none</span> Notifications
        </a>
        <a href="#" class="settings-nav-item">
            <span class="material-icons-sharp">security</span> Privacy & Security
        </a>
        <a href="#" class="settings-nav-item">
            <span class="material-icons-sharp">palette</span> Appearance
        </a>
    </aside>

    <div class="settings-card">
        <h3 style="margin-top: 0; font-weight: 500;">Profile Information</h3>
        
        <form method="POST">
            <div class="m3-field" style="margin-top: 24px;">
                <label class="m3-label">Display Name</label>
                <input type="text" name="full_name" class="m3-input" value="<?php echo $_SESSION['user_name']; ?>" required>
            </div>

            <div class="m3-field">
                <label class="m3-label">Admin Email</label>
                <input type="email" class="m3-input" value="salnazi@gmail.com" disabled style="background: #f9f9f9; cursor: not-allowed;">
            </div>

            <button type="submit" name="update_profile" class="m3-btn-filled" style="padding: 12px 32px; border:none; border-radius:100px; background:var(--m3-primary); color:white; cursor:pointer;">
                SAVE CHANGES
            </button>
        </form>

        <hr style="margin: 40px 0; border: 0; border-top: 1px solid #f2f0f4;">

        <h3 style="font-weight: 500;">System Preferences</h3>

        <div class="setting-row">
            <div>
                <div style="font-weight: 500;">Email Notifications</div>
                <div style="font-size: 13px; color: #79747e;">Send automatic ticket confirmations to guests</div>
            </div>
            <label class="switch">
                <input type="checkbox" checked>
                <span class="slider"></span>
            </label>
        </div>

        <div class="setting-row">
            <div>
                <div style="font-weight: 500;">Maintenance Mode</div>
                <div style="font-size: 13px; color: #79747e;">Disable public registration forms during updates</div>
            </div>
            <label class="switch">
                <input type="checkbox">
                <span class="slider"></span>
            </label>
        </div>
    </div>
</div>



<?php include 'footer.php'; ?>