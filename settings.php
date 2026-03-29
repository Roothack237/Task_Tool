<?php
require_once 'config.php';
require_once 'auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] == 'update_username') {
        $new_username = trim($_POST['new_username']);
        if (!empty($new_username)) {
            $stmt = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
            try {
                $stmt->bind_param("si", $new_username, $user_id);
                $stmt->execute();
                $_SESSION['username'] = $new_username;
                $success = "Username updated successfully.";
            } catch(Exception $e) {
                $error = "Username might already be taken.";
            }
            $stmt->close();
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'update_password') {
        $new_password = trim($_POST['new_password']);
        if (!empty($new_password)) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hashed, $user_id);
            if ($stmt->execute()) {
                $success = "Password updated successfully.";
            } else {
                $error = "Failed to update password.";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="boards.php" style="color:white; text-decoration:none;">Task Manager</a></div>
        <div class="nav-links">
            <a href="boards.php">Boards</a>
            <a href="progress.php">Progress</a>
            <a href="settings.php" class="active">Settings</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container container-small">
        <h1>Settings</h1>
        
        <?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if($success): ?><div class="success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

        <div class="settings-form">
            <h3>Change Username</h3>
            <form method="POST" action="settings.php">
                <input type="hidden" name="action" value="update_username">
                <div class="form-group">
                    <input type="text" name="new_username" placeholder="New Username" required value="<?= htmlspecialchars($_SESSION['username']) ?>">
                </div>
                <button type="submit" class="btn">Update Username</button>
            </form>
        </div>

        <div class="settings-form" style="margin-top: 30px;">
            <h3>Change Password</h3>
            <form method="POST" action="settings.php">
                <input type="hidden" name="action" value="update_password">
                <div class="form-group">
                    <input type="password" name="new_password" placeholder="New Password" required>
                </div>
                <button type="submit" class="btn">Update Password</button>
            </form>
        </div>
    </div>
</body>
</html>
