<?php
require_once 'config.php';
require_once 'auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Get all tasks for the user
$sql = "SELECT status, COUNT(*) as count FROM tasks t JOIN boards b ON t.board_id = b.id WHERE b.user_id = ? GROUP BY status";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$stats = ['todo' => 0, 'in_progress' => 0, 'done' => 0];
while ($row = $result->fetch_assoc()) {
    $stats[$row['status']] = (int)$row['count'];
}
$stmt->close();

$total_tasks = array_sum($stats);
$completed_tasks = $stats['done'];
$percentage = $total_tasks > 0 ? round(($completed_tasks / $total_tasks) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Progress</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="boards.php" style="color:white; text-decoration:none;">Task Manager</a></div>
        <div class="nav-links">
            <a href="boards.php">Boards</a>
            <a href="progress.php" class="active">Progress</a>
            <a href="settings.php">Settings</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container container-small">
        <h1>Overall Progress</h1>
        
        <div class="progress-stats">
            <div class="stat-box">
                <h3>Total Tasks</h3>
                <p><?= $total_tasks ?></p>
            </div>
            <div class="stat-box">
                <h3>Completed</h3>
                <p><?= $completed_tasks ?></p>
            </div>
            <div class="stat-box">
                <h3>Completion Rate</h3>
                <p><?= $percentage ?>%</p>
            </div>
        </div>

        <div class="progress-bar-container">
            <div class="progress-bar" style="width: <?= $percentage ?>%;">
                <?= $percentage > 0 ? $percentage . '%' : '' ?>
            </div>
        </div>
    </div>
</body>
</html>
