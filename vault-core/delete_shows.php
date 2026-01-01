<?php
include 'conn.php';

if (!isset($conn)) {
    die("❌ Database connection not established.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        die("❌ Invalid video ID.");
    }

    // First, get the file names for thumbnail and video to delete from disk
    $stmt = $conn->prepare("SELECT thumbnail_url, video_url FROM videos WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($thumbnail, $video);
    if (!$stmt->fetch()) {
        $stmt->close();
        die("❌ Video not found.");
    }
    $stmt->close();

    // Paths to files
    $thumbPath = __DIR__ . '/../thumbnails/' . $thumbnail;
    $videoPath = __DIR__ . '/../videos/' . $video;

    // Delete video record from DB
    $delStmt = $conn->prepare("DELETE FROM videos WHERE id = ?");
    $delStmt->bind_param('i', $id);
    if ($delStmt->execute()) {
        $delStmt->close();

        // Try deleting the files
        if (file_exists($thumbPath)) {
            unlink($thumbPath);
        }
        if (file_exists($videoPath)) {
            unlink($videoPath);
        }

        header("Location: list_shows.php?msg=deleted");
        exit;
    } else {
        $delStmt->close();
        die("❌ Failed to delete video from database.");
    }
} else {
    die("❌ Invalid request method.");
}
?>
