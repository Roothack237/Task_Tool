<?php
require_once 'config.php';
require_once 'auth.php';
requireLogin();

if (!isset($_GET['board_id'])) {
    header("Location: boards.php");
    exit();
}

$board_id = (int)$_GET['board_id'];
$user_id = $_SESSION['user_id'];

// Verify ownership
$stmt = $conn->prepare("SELECT name FROM boards WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $board_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header("Location: boards.php");
    exit();
}
$board = $result->fetch_assoc();
$stmt->close();

$tasks = ['todo' => [], 'in_progress' => [], 'done' => []];
$stmt = $conn->prepare("SELECT id, title, status FROM tasks WHERE board_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $board_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $tasks[$row['status']][] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($board['name']) ?> - Tasks</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="boards.php" style="color:white; text-decoration:none;">Task Manager</a></div>
        <div class="nav-links">
            <a href="boards.php">Boards</a>
            <a href="progress.php">Progress</a>
            <a href="settings.php">Settings</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container container-full">
        <div class="board-header">
            <h1>Board: <?= htmlspecialchars($board['name']) ?></h1>
            <form id="add-task-form">
                <input type="hidden" id="board_id" value="<?= $board_id ?>">
                <input type="text" id="task_title" placeholder="New Task Title" required>
                <button type="submit" class="btn">Add Task</button>
            </form>
        </div>

        <div class="kanban-board">
            <!-- To Do Column -->
            <div class="kanban-column" id="col-todo" data-status="todo">
                <h3 class="col-todo-header">To Do</h3>
                <div class="task-list">
                    <?php foreach ($tasks['todo'] as $task): ?>
                        <div class="task-card" draggable="true" data-id="<?= $task['id'] ?>">
                            <span><?= htmlspecialchars($task['title']) ?></span>
                            <button class="delete-task-btn" onclick="deleteTask(<?= $task['id'] ?>)">×</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- In Progress Column -->
            <div class="kanban-column" id="col-in_progress" data-status="in_progress">
                <h3 class="col-in-progress-header">In Progress</h3>
                <div class="task-list">
                    <?php foreach ($tasks['in_progress'] as $task): ?>
                        <div class="task-card" draggable="true" data-id="<?= $task['id'] ?>">
                            <span><?= htmlspecialchars($task['title']) ?></span>
                            <button class="delete-task-btn" onclick="deleteTask(<?= $task['id'] ?>)">×</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Done Column -->
            <div class="kanban-column" id="col-done" data-status="done">
                <h3 class="col-done-header">Done</h3>
                <div class="task-list">
                    <?php foreach ($tasks['done'] as $task): ?>
                        <div class="task-card" draggable="true" data-id="<?= $task['id'] ?>">
                            <span><?= htmlspecialchars($task['title']) ?></span>
                            <button class="delete-task-btn" onclick="deleteTask(<?= $task['id'] ?>)">×</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
