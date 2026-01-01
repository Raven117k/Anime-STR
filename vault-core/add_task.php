<?php
require 'conn.php';

if (!empty($_POST['task'])) {
    $task = $_POST['task'];

    $stmt = $conn->prepare("INSERT INTO todo_tasks (task, is_done, created_at) VALUES (?, 0, NOW())");
    $stmt->bind_param("s", $task);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Task is empty']);
}
?>
