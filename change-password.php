<?php
session_start();

// Check if logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['user'];

// Load users
$users = [];
if (file_exists('users.json')) {
    $json = file_get_contents('users.json');
    $users = json_decode($json, true) ?? [];
}

if (!isset($users[$username])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_new_password = $_POST['confirm_new_password'] ?? '';
    
    // Validation
    if (empty($current_password)) {
        $error = 'Current password is required!';
    } elseif (empty($new_password)) {
        $error = 'New password is required!';
    } elseif (strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters!';
    } elseif ($new_password !== $confirm_new_password) {
        $error = 'New passwords do not match!';
    } else {
        // Verify current password
        if (password_verify($current_password, $users[$username]['password'])) {
            // Update password
            $users[$username]['password'] = password_hash($new_password, PASSWORD_DEFAULT);
            file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
            
            $_SESSION['flash_success'] = 'Password changed successfully!';
            header('Location: profile.php');
            exit;
        } else {
            $error = 'Current password is incorrect!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - User Profile System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
        }
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
            margin-bottom: 10px;
        }
        button:hover {
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: #6c757d;
            text-align: center;
            display: block;
            text-decoration: none;
            color: white;
            padding: 12px;
            border-radius: 5px;
            font-weight: 600;
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #c33;
        }
        .success {
            background: #efe;
            color: #3c3;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #3c3;
        }
        .file-note {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Change Password</h1>
        
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="current_password">Current Password *</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>
            
            <div class="form-group">
                <label for="new_password">New Password *</label>
                <input type="password" id="new_password" name="new_password" required>
                <div class="file-note">Minimum 6 characters</div>
            </div>
            
            <div class="form-group">
                <label for="confirm_new_password">Confirm New Password *</label>
                <input type="password" id="confirm_new_password" name="confirm_new_password" required>
            </div>
            
            <button type="submit">Change Password</button>
        </form>
        
        <a href="profile.php" class="btn-secondary">Back to Profile</a>
    </div>
</body>
</html>
