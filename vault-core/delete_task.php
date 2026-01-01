<?php
require 'conn.php';

if (!empty($_POST['id'])) {
    $id = (int)$_POST['id']; // cast to int for safety

    $stmt = $conn->prepare("DELETE FROM todo_tasks WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'ID is missing']);
}
?>
