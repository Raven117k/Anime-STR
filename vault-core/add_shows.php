<?php
include 'header.php';
include 'conn.php';

if (!isset($conn)) {
    die("❌ Database connection not established.");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $series_id = intval($_POST['series_id'] ?? 0);
    $episode_number = intval($_POST['episode_number'] ?? 0);

    if (empty($title) || empty($description)) {
        $error = "Title and description are required.";
    } elseif ($series_id <= 0 || $episode_number <= 0) {
        $error = "Series ID and Episode Number must be positive numbers.";
    } elseif (!isset($_FILES['thumbnail']) || $_FILES['thumbnail']['error'] !== UPLOAD_ERR_OK) {
        $error = "Thumbnail image is required.";
    } elseif (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
        $error = "Video file is required.";
    } else {
        $allowedThumbTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $thumbTmpPath = $_FILES['thumbnail']['tmp_name'];
        $thumbName = basename($_FILES['thumbnail']['name']);
        $thumbType = mime_content_type($thumbTmpPath);

        if (!in_array($thumbType, $allowedThumbTypes)) {
            $error = "Invalid thumbnail file type. Only JPG, PNG, and GIF allowed.";
        }

        $allowedVideoTypes = [
            'video/mp4',
            'video/webm',
            'video/ogg',
            'video/quicktime',
        ];
        $videoTmpPath = $_FILES['video']['tmp_name'];
        $videoName = basename($_FILES['video']['name']);
        $videoType = mime_content_type($videoTmpPath);

        if (!in_array($videoType, $allowedVideoTypes)) {
            $error = "Invalid video file type. Only MP4, WEBM, OGG, MOV allowed.";
        }

        if (empty($error)) {
            $thumbExt = pathinfo($thumbName, PATHINFO_EXTENSION);
            $videoExt = pathinfo($videoName, PATHINFO_EXTENSION);

            $newThumbName = uniqid('thumb_', true) . '.' . $thumbExt;
            $newVideoName = uniqid('video_', true) . '.' . $videoExt;

            $thumbDest = __DIR__ . '/../thumbnails/' . $newThumbName;
            $videoDest = __DIR__ . '/../videos/' . $newVideoName;

            $thumbMoved = move_uploaded_file($thumbTmpPath, $thumbDest);
            $videoMoved = move_uploaded_file($videoTmpPath, $videoDest);

            if ($thumbMoved && $videoMoved) {
                $stmt = $conn->prepare("INSERT INTO videos (title, description, thumbnail_url, video_url, upload_date, views, series_id, episode_number) VALUES (?, ?, ?, ?, NOW(), 0, ?, ?)");
                $stmt->bind_param('ssssii', $title, $description, $newThumbName, $newVideoName, $series_id, $episode_number);

                if ($stmt->execute()) {
                    $success = "Video and thumbnail uploaded successfully!";
                } else {
                    $error = "Database error: " . $stmt->error;
                    unlink($thumbDest);
                    unlink($videoDest);
                }
                $stmt->close();
            } else {
                $error = "Failed to move uploaded files.";
                if ($thumbMoved) unlink($thumbDest);
                if ($videoMoved) unlink($videoDest);
            }
        }
    }
}
?>
<head>
    <title>Admin Panel - Add New Video</title>
    <style>
        /* Container centering with padding */
        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 20px 25px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-family: Arial, sans-serif;
            background: transparent;
            color: white;
            box-sizing: border-box;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #EB1616;
            font-size: 1.8rem;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 1rem;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            border: 1.5px solid #aaa;
            box-sizing: border-box;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus,
        input[type="file"]:focus {
            border-color: #007bff;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: 600;
            transition: background-color 0.3s ease;
            width: 100%;
        }

        button:hover {
            background-color: #0056b3;
        }

        .message {
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 1rem;
            text-align: center;
            margin-bottom: 25px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            box-sizing: border-box;
        }

        .error {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }

        .success {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }

        /* Responsive two-column layout for bigger screens */
        @media (min-width: 600px) {
            form {
                flex-wrap: wrap;
                flex-direction: row;
                gap: 20px;
            }

            label {
                width: 100%;
            }

            input[type="text"],
            input[type="number"],
            textarea,
            input[type="file"] {
                margin-bottom: 15px;
            }

            /* Wrap text inputs in half-width containers */
            .half-width {
                flex: 1 1 calc(50% - 20px);
                min-width: 250px;
                display: flex;
                flex-direction: column;
            }

            textarea {
                min-height: 140px;
                flex-grow: 1;
            }

            /* Full width for textarea */
            .full-width {
                flex: 1 1 100%;
            }

            button {
                flex: 1 1 100%;
                margin-top: 10px;
            }
        }
    </style>
</head>

<body>
<div class="container">
    <h1>Add New Video :</h1>

    <?php if ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" novalidate>
        <div class="half-width">
            <label for="title">Title *</label>
            <input type="text" id="title" name="title" required maxlength="255" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
        </div>

        <div class="half-width">
            <label for="series_id">Series ID *</label>
            <input type="number" id="series_id" name="series_id" required min="1" value="<?= htmlspecialchars($_POST['series_id'] ?? '') ?>">
        </div>

        <div class="half-width">
            <label for="episode_number">Episode Number *</label>
            <input type="number" id="episode_number" name="episode_number" required min="1" value="<?= htmlspecialchars($_POST['episode_number'] ?? '') ?>">
        </div>

        <div class="half-width">
            <label for="thumbnail">Thumbnail Image (JPG, PNG, GIF) *</label>
            <input type="file" id="thumbnail" name="thumbnail" accept=".jpg,.jpeg,.png,.gif" required>
        </div>

        <div class="full-width">
            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="5" required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>

        <div class="full-width">
            <label for="video">Video File (MP4, WEBM, OGG, MOV) *</label>
            <input type="file" id="video" name="video" accept=".mp4,.webm,.ogg,.mov" required>
        </div>

        <button type="submit">Add Video</button>
    </form>
</div>
</body>



<?php include 'footer.php'; ?>