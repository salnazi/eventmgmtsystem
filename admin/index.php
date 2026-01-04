<?php
/**
 * Filename   : index.php
 * Author     : Salim Nazir / JA Square
 * Email      : salnazi@gmail.com
 * Powered By : JA Square
 * Path       : /public_html/event-management-system/index.php
 * Module     : Database-Driven Authentication
 */
include 'db_connect.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_input = mysqli_real_escape_string($conn, $_POST['username']);
    $pass_input = $_POST['password'];

    // Query the users table using the global prefix
    $sql = "SELECT * FROM {$table_prefix}users WHERE username = '$user_input' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
        
        // Verify the hashed password from db_setup.php
        if (password_verify($pass_input, $user_data['password'])) {
            $_SESSION['user_id'] = $user_data['id'];
            $_SESSION['user_name'] = $user_data['full_name'];
            $_SESSION['user_role'] = $user_data['role'];
            
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "Username not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Event Management System</title>
    
    <script src="https://jafmarketplace.in/wts/wts_receiver.php?slug=demo_projects"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Sharp" rel="stylesheet">
    
    <style>
        :root {
            --m3-surface: #fef7ff;
            --m3-primary: #6750a4;
            --m3-on-primary: #ffffff;
            --m3-outline: #79747e;
            --m3-error: #b3261e;
        }

        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: var(--m3-surface);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 28px;
            border: 1px solid #cac4d0;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .logo-area {
            color: var(--m3-primary);
            margin-bottom: 24px;
        }

        .logo-area .material-icons-sharp {
            font-size: 48px;
        }

        h2 {
            font-size: 24px;
            font-weight: 400;
            color: #1c1b1f;
            margin: 0 0 8px 0;
        }

        p {
            font-size: 14px;
            color: #49454f;
            margin-bottom: 32px;
        }

        .input-group {
            position: relative;
            margin-bottom: 24px;
            text-align: left;
        }

        .m3-input {
            width: 100%;
            padding: 16px;
            border: 1px solid var(--m3-outline);
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
            background: transparent;
            outline: none;
            transition: 0.2s;
        }

        .m3-input:focus {
            border: 2px solid var(--m3-primary);
        }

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

        .m3-btn {
            width: 100%;
            padding: 14px;
            background-color: var(--m3-primary);
            color: white;
            border: none;
            border-radius: 100px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
        }

        .m3-btn:hover {
            box-shadow: 0 2px 6px rgba(103, 80, 164, 0.4);
            opacity: 0.9;
        }

        .error-box {
            background-color: #fffbfa;
            color: var(--m3-error);
            padding: 12px;
            border: 1px solid var(--m3-error);
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="logo-area">
            <span class="material-icons-sharp">admin_panel_settings</span>
        </div>
        
        <h2>Sign in</h2>
        <p>Event Management System</p>

        <?php if($error): ?>
            <div class="error-box">
                <span class="material-icons-sharp" style="font-size: 18px;">error</span>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <label class="input-label">Username</label>
                <input type="text" name="username" class="m3-input" required placeholder="admin" value='admin' autocomplete="off">
            </div>

            <div class="input-group">
                <label class="input-label">Password</label>
                <input type="password" name="password" class="m3-input" required placeholder="••••••••" value='admin123'>
            </div>

            <button type="submit" class="m3-btn">Continue</button>
        </form>

        <div style="margin-top: 24px; font-size: 12px; color: #79747e;">
            Demo Access: <b>admin</b> / <b>admin123</b>
        </div>
    </div>

</body>
</html>