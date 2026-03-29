<?php
require_once 'config.php';
require_once 'auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] == 'add_board') {
        $board_name = trim($_POST['board_name']);
        if (!empty($board_name)) {
            $stmt = $conn->prepare("INSERT INTO boards (user_id, name) VALUES (?, ?)");
            $stmt->bind_param("is", $user_id, $board_name);
            $stmt->execute();
            $stmt->close();
            header("Location: boards.php");
            exit();
        } else {
            $error = "Board name cannot be empty.";
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'delete_board') {
        $board_id = (int)$_POST['board_id'];
        $stmt = $conn->prepare("DELETE FROM boards WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $board_id, $user_id);
        $stmt->execute();
        $stmt->close();
        header("Location: boards.php");
        exit();
    }
}

$boards = [];
$stmt = $conn->prepare("SELECT id, name FROM boards WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $boards[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Boards</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">Task Manager</div>
        <div class="nav-links">
            <span class="welcome-msg">Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
            <a href="boards.php" class="active">Boards</a>
            <a href="progress.php">Progress</a>
            <a href="settings.php">Settings</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h1>My Boards</h1>
        
        <?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <div class="add-board-form">
            <form method="POST" action="boards.php">
                <input type="hidden" name="action" value="add_board">
                <input type="text" name="board_name" placeholder="New Board Name" required>
                <button type="submit" class="btn">Create Board</button>
            </form>
        </div>

        <div class="boards-grid">
            <?php if (empty($boards)): ?>
                <p>No boards found. Create one above!</p>
            <?php else: ?>
                <?php foreach ($boards as $board): ?>
                    <div class="board-card">
                        <a href="tasks.php?board_id=<?= $board['id'] ?>" class="board-link">
                            <h2><?= htmlspecialchars($board['name']) ?></h2>
                        </a>
                        <form method="POST" action="boards.php" class="delete-form" onsubmit="return confirm('Delete this board and all its tasks?');">
                            <input type="hidden" name="action" value="delete_board">
                            <input type="hidden" name="board_id" value="<?= $board['id'] ?>">
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
