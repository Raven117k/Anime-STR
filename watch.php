<?php
include 'header.php';
include 'conn.php';
if ($conn->connect_error) {
    die("DB connection failed");
}
function showNotFoundMessage() {
    echo '
    <div style="
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 100vh;
        color: white;
        text-align: center;
        padding: 20px;
        font-family: Arial, sans-serif;
    ">
        <div style="color: orange; text-align: center; font-size: 13rem; margin-bottom: 10px;">
            ⚠️ 
        </div>
        <div style="font-weight: bold; font-size: 3rem; margin-bottom: 20px;">
            Video not found
        </div>
        <a href="index.php" style="
            padding: 12px 24px;
            background-color: #0372b1;
            color: white;
            font-weight: bold;
            border-radius: 6px;
            text-decoration: none;
            font-size: 1.2rem;
            transition: background-color 0.3s ease;
        " onmouseover="this.style.backgroundColor = \'#0372b1\'" onmouseout="this.style.backgroundColor = \'#0372b1\'">
            Return to Home
        </a>
    </div>';
    exit;
}


$videoId = intval($_GET['id'] ?? 0);

if (!$videoId) {
    showNotFoundMessage();
}

$result = $conn->prepare("SELECT * FROM videos WHERE id = ?");
$result->bind_param("i", $videoId);
$result->execute();
$data = $result->get_result();
$video = $data->fetch_assoc();
$result->close();

if (!$video) {
    showNotFoundMessage();
}

// Increment view count
$videoId = $_GET['id'] ?? null;
if ($videoId) {
    $stmt = $conn->prepare("UPDATE videos SET views = views + 1 WHERE id = ?");
    $stmt->bind_param("i", $videoId);
    $stmt->execute();
    $stmt->close();
}
?>


<head>
    <meta charset="UTF-8" />
    <title>Test Plyr</title>
    <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
    <style>
        .sidebar-card {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            color: white;
            text-decoration: none;
        }

        .sidebar-card img {
            width: 100px;
            height: 150px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 10px;
        }

        .sidebar-card div {
            flex: 1;
        }
    </style>

</head>

<!-- Breadcrumb Begin -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__links">
                    <a href="./index.php"><i class="fa fa-home"></i> Home</a>
                    <span><?php echo htmlspecialchars($video['title']); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<!-- Anime Section Begin -->
<section class="anime-details spad">
    <div class="container">

        <div class="row">
            <!-- Video Player Column -->
            <div class="col-lg-9">
                <div class="section-title">
                    <h5><?php echo htmlspecialchars($video['title']); ?></h5>
                </div>
                <div class="anime__video__player">
                    <video id="player" playsinline controls crossorigin
                        data-poster="/thumbnails/<?php echo htmlspecialchars($video['thumbnail']); ?>">
                        <source src="/videos/<?php echo htmlspecialchars($video['video_url']); ?>" type="video/mp4" />
                        <track kind="captions" label="English" srclang="en" src="#" default />
                    </video>
                    <div class="container">
                        <div id="like-dislike-buttons" style="margin-top: 20px;">
                            <button id="like-btn"
                                style="padding: 10px 20px; background-color: #28a745; color: white; border:none; border-radius: 5px; cursor:pointer;">
                                👍 Like (<span id="like-count"><?php echo $video['likes']; ?></span>)
                            </button>
                            <button id="dislike-btn"
                                style="padding: 10px 20px; background-color: #dc3545; color: white; border:none; border-radius: 5px; cursor:pointer; margin-left: 10px;">
                                👎 Dislike (<span id="dislike-count"><?php echo $video['dislikes']; ?></span>)
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="col-lg-3">
                <div class="section-title" style="color: aliceblue;">
                    <h5>Recommended</h5>
                </div>
                <div
                    style="background-color: #070720; padding: 10px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.5); color: gold;">
                    <?php
                    // Fetch 3 random videos excluding the current one, including thumbnails and stats
                    $sidebarResult = $conn->query("SELECT id, title, thumbnail_url, likes, dislikes, views FROM videos WHERE id != $videoId ORDER BY RAND() LIMIT 3");

                    while ($sidebar = $sidebarResult->fetch_assoc()) {
                        echo '<a href="watch.php?id=' . $sidebar['id'] . '" class="sidebar-card">';
                        echo '<img src="/thumbnail/' . htmlspecialchars($sidebar['thumbnail_url']) . '" alt="' . htmlspecialchars($sidebar['title']) . '">';
                        echo '<div>';
                        echo '<span style="font-weight:bold;">' . htmlspecialchars($sidebar['title']) . '</span><br />';
                        echo '<small style="color:#ccc;">Likes ' . intval($sidebar['likes']) . '  Dislikes ' . intval($sidebar['dislikes']) . '  Views ' . intval($sidebar['views']) . '</small>';
                        echo '</div>';
                        echo '</a>';
                    }
                    ?>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="anime__details__form">
                    <div class="section-title">
                        <h5>Description :</h5>
                    </div>
                    <p style="color: white;"><?php echo nl2br(htmlspecialchars($video['description'])); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Anime Section End -->
<script src="https://cdn.plyr.io/3.7.8/plyr.polyfilled.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const player = new Plyr('#player');
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const videoId = <?php echo json_encode($videoId); ?>;
        const likeBtn = document.getElementById('like-btn');
        const dislikeBtn = document.getElementById('dislike-btn');
        const likeCount = document.getElementById('like-count');
        const dislikeCount = document.getElementById('dislike-count');

        function updateCounts(data) {
            likeCount.textContent = data.likes;
            dislikeCount.textContent = data.dislikes;
        }

        function sendAction(action) {
            fetch('like_dislike.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${encodeURIComponent(videoId)}&action=${encodeURIComponent(action)}`
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        updateCounts(data);
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(() => alert('Request failed.'));
        }

        likeBtn.addEventListener('click', () => sendAction('like'));
        dislikeBtn.addEventListener('click', () => sendAction('dislike'));
    });
</script>

<?php
include 'footer.php';
?>