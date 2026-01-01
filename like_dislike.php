<?php
header("Content-Type: application/json");

include 'conn.php';
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

$videoId = intval($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

if (!$videoId || !in_array($action, ['like', 'dislike'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid parameters']);
    exit;
}

// Update like or dislike
if ($action === 'like') {
    $stmt = $conn->prepare("UPDATE videos SET likes = likes + 1 WHERE id = ?");
} else {
    $stmt = $conn->prepare("UPDATE videos SET dislikes = dislikes + 1 WHERE id = ?");
}

$stmt->bind_param("i", $videoId);
$stmt->execute();
$stmt->close();

// Return updated values
$stmt = $conn->prepare("SELECT likes, dislikes FROM videos WHERE id = ?");
$stmt->bind_param("i", $videoId);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

echo json_encode([
    'status' => 'success',
    'likes' => (int) $data['likes'],
    'dislikes' => (int) $data['dislikes']
]);
