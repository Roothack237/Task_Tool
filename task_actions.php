<?php
require_once 'config.php';
require_once 'auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit();
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'error' => 'Invalid data']);
    exit();
}

$action = $data['action'] ?? '';

if ($action === 'add') {
    $board_id = (int)$data['board_id'];
    $title = trim($data['title']);
    
    // Verify board owner
    $check = $conn->prepare("SELECT id FROM boards WHERE id = ? AND user_id = ?");
    $check->bind_param("ii", $board_id, $user_id);
    $check->execute();
    if ($check->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Unauthorized']);
        exit();
    }
    $check->close();

    $stmt = $conn->prepare("INSERT INTO tasks (board_id, title, status) VALUES (?, ?, 'todo')");
    $stmt->bind_param("is", $board_id, $title);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $stmt->insert_id, 'title' => htmlspecialchars($title)]);
    } else {
        echo json_encode(['success' => false]);
    }
    $stmt->close();
} 
elseif ($action === 'delete') {
    $task_id = (int)$data['task_id'];
    
    // Check if task belongs to user's board
    $check = $conn->prepare("SELECT t.id FROM tasks t JOIN boards b ON t.board_id = b.id WHERE t.id = ? AND b.user_id = ?");
    $check->bind_param("ii", $task_id, $user_id);
    $check->execute();
    if ($check->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Unauthorized']);
        exit();
    }
    $check->close();

    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->bind_param("i", $task_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    $stmt->close();
}
elseif ($action === 'update_status') {
    $task_id = (int)$data['task_id'];
    $status = $data['status'];
    
    if (!in_array($status, ['todo', 'in_progress', 'done'])) {
        echo json_encode(['success' => false, 'error' => 'Invalid status']);
        exit();
    }
    
    // Check if task belongs to user's board
    $check = $conn->prepare("SELECT t.id FROM tasks t JOIN boards b ON t.board_id = b.id WHERE t.id = ? AND b.user_id = ?");
    $check->bind_param("ii", $task_id, $user_id);
    $check->execute();
    if ($check->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'error' => 'Unauthorized']);
        exit();
    }
    $check->close();

    $stmt = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $task_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
?>
