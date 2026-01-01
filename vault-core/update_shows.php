<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

include 'header.php';
include 'conn.php';

if (!isset($conn)) {
    die("❌ Database connection not established.");
}
if (!isset($_GET['id'])) {
    die("❌ Video ID missing.");
}

$id = intval($_GET['id']);
if ($id <= 0) {
    die("❌ Invalid video ID.");
}

// Fetch existing data including series_id and episode_number
$stmt = $conn->prepare("SELECT title, description, thumbnail_url, video_url, series_id, episode_number FROM videos WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($title, $description, $thumbnail_url, $video_url, $series_id, $episode_number);

if (!$stmt->fetch()) {
    $stmt->close();
    die("❌ Video not found.");
}
$stmt->close();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newTitle = trim($_POST['title'] ?? '');
    $newDescription = trim($_POST['description'] ?? '');
    $newSeriesId = intval($_POST['series_id'] ?? 0);
    $newEpisodeNumber = intval($_POST['episode_number'] ?? 0);

    if ($newTitle === '') {
        $errors[] = "Title cannot be empty.";
    }
    if ($newSeriesId <= 0) {
        $errors[] = "Series ID must be a positive number.";
    }
    if ($newEpisodeNumber <= 0) {
        $errors[] = "Episode Number must be a positive number.";
    }

    $newThumbnailName = $thumbnail_url;
    $newVideoName = $video_url;

    // Handle thumbnail upload
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        $thumbTmp = $_FILES['thumbnail']['tmp_name'];
        $thumbName = basename($_FILES['thumbnail']['name']);
        $thumbExt = strtolower(pathinfo($thumbName, PATHINFO_EXTENSION));
        $allowedThumbExts = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($thumbExt, $allowedThumbExts)) {
            $errors[] = "Invalid thumbnail file type.";
        } else {
            $newThumbnailName = uniqid('thumb_') . '.' . $thumbExt;
            $targetThumb = __DIR__ . '/../thumbnails/' . $newThumbnailName;

            if (!move_uploaded_file($thumbTmp, $targetThumb)) {
                $errors[] = "Failed to upload thumbnail.";
            } else {
                $oldThumbPath = __DIR__ . '/../thumbnails/' . $thumbnail_url;
                if (file_exists($oldThumbPath))
                    unlink($oldThumbPath);
            }
        }
    }

    // Handle video upload
    if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
        $videoTmp = $_FILES['video']['tmp_name'];
        $videoName = basename($_FILES['video']['name']);
        $videoExt = strtolower(pathinfo($videoName, PATHINFO_EXTENSION));
        $allowedVideoExts = ['mp4', 'mkv', 'avi', 'mov', 'webm'];

        if (!in_array($videoExt, $allowedVideoExts)) {
            $errors[] = "Invalid video file type.";
        } else {
            $newVideoName = uniqid('video_') . '.' . $videoExt;
            $targetVideo = __DIR__ . '/../videos/' . $newVideoName;

            if (!move_uploaded_file($videoTmp, $targetVideo)) {
                $errors[] = "Failed to upload video.";
            } else {
                $oldVideoPath = __DIR__ . '/../videos/' . $video_url;
                if (file_exists($oldVideoPath))
                    unlink($oldVideoPath);
            }
        }
    }

    if (empty($errors)) {
        $updateStmt = $conn->prepare("UPDATE videos SET title = ?, description = ?, thumbnail_url = ?, video_url = ?, series_id = ?, episode_number = ? WHERE id = ?");
        $updateStmt->bind_param('ssssiii', $newTitle, $newDescription, $newThumbnailName, $newVideoName, $newSeriesId, $newEpisodeNumber, $id);
        if ($updateStmt->execute()) {
            $success = true;
            $title = $newTitle;
            $description = $newDescription;
            $thumbnail_url = $newThumbnailName;
            $video_url = $newVideoName;
            $series_id = $newSeriesId;
            $episode_number = $newEpisodeNumber;
        } else {
            $errors[] = "Failed to update video in database.";
        }
        $updateStmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Update Video</title>
    <style>
        body {
    background: #121212;
    font-family: 'Segoe UI', sans-serif;
    color: #fff;
    padding: 30px 50px;
}

h1 {
    color: #EB1616;
    text-align: center;
    margin-bottom: 30px;
}

form {
    max-width: 900px; /* wider max width for laptops */
    margin: auto;
    background: #1e1e1e;
    padding: 25px 40px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(255, 0, 0, 0.1);
}

/* Container for side-by-side inputs */
.row {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
}

.row > label {
    flex: 1;
}

/* Label styles */
label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
}

input[type="text"],
textarea,
input[type="file"],
input[type="number"] {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #444;
    background: #2a2a2a;
    color: #fff;
    margin-top: 5px;
}

textarea {
    min-height: 120px;
    resize: vertical;
}

.messages {
    margin-bottom: 20px;
    padding: 15px;
    border-radius: 8px;
}

.success {
    background: #2dff2d1f;
    border: 1px solid #00ff73;
    color: #0f0;
}

.error {
    background: #ff2d2d1f;
    border: 1px solid #ff4444;
    color: #f44;
}

img.thumbnail, video {
    max-width: 100%;
    border-radius: 10px;
    margin-bottom: 20px;
}

button {
    width: 100%;
    padding: 14px;
    background: #ff1616;
    border: none;
    color: white;
    font-size: 1.1rem;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s ease;
}

button:hover {
    background: #c40000;
}

.back-link {
    text-align: center;
    margin-top: 20px;
}

.back-link a {
    color: #00bfff;
    text-decoration: none;
    font-weight: bold;
}

.back-link a:hover {
    text-decoration: underline;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    body {
        padding: 20px 15px;
    }

    form {
        padding: 20px 15px;
    }

    .row {
        flex-direction: column;
    }
}

    </style>
</head>

<body>
    <h1>🔧 Update Video</h1>

    <?php if ($success): ?>
        <div class="messages success">✅ Video updated successfully!</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="messages error">
            <?php foreach ($errors as $error): ?>
                <div>❌ <?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>
            Title:
            <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" required />
        </label>

        <div class="half-width">
            <label for="series_id">Series ID</label>
            <input type="number" id="series_id" name="series_id" min="1"
                value="<?= htmlspecialchars($series_id ?? '') ?>">
        </div>

        <div class="half-width">
            <label for="episode_number">Episode Number</label>
            <input type="number" id="episode_number" name="episode_number" min="1"
                value="<?= htmlspecialchars($episode_number ?? '') ?>">
        </div>


        <label>
            Description:
            <textarea name="description"><?= htmlspecialchars($description) ?></textarea>
        </label>

        <?php if ($thumbnail_url): ?>
            <label>Current Thumbnail:</label>
            <img src="../thumbnails/<?= htmlspecialchars($thumbnail_url) ?>" alt="Thumbnail" class="thumbnail" />
        <?php endif; ?>

        <label>
            Change Thumbnail (optional):
            <input type="file" name="thumbnail" accept="image/*" />
        </label>

        <?php if ($video_url): ?>
            <label>Current Video:</label>
            <video controls>
                <source src="../videos/<?= htmlspecialchars($video_url) ?>" type="video/mp4" />
                Your browser does not support the video tag.
            </video>
        <?php endif; ?>

        <label>
            Change Video (optional):
            <input type="file" name="video" accept="video/*" />
        </label>

        <button type="submit">💾 Update Video</button>
    </form>

    <div class="back-link">
        <a href="list_shows.php">← Back to video list</a>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>