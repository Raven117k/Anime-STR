<?php
include 'header.php';

include 'conn.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$searchQuery = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

$sql = "SELECT * FROM videos WHERE title LIKE '%$searchQuery%'";
$result = $conn->query($sql);
?>
<style>
    h3{
        color: white;
    }
</style>

<div class="container pt-5">
    <h3>Results :</h3>
    <br>
    <div class="row">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="product__item">
                        <div class="product__item__pic set-bg" data-setbg="/thumbnails/' . htmlspecialchars($row['thumbnail_url']) . '">
                            <div class="ep">1 / 1</div>
                            <div class="comment"><i class="fa fa-comments"></i> 11</div>
                            <div class="view"><i class="fa fa-eye"></i> ' . $row['views'] . '</div>
                        </div>
                        <div class="product__item__text">
                            <ul>
                                <li>Hentai</li>
                                <li>Movie</li>
                            </ul>
                            <h5><a href="watch.php?id=' . $row['id'] . '">' . htmlspecialchars($row['title']) . '</a></h5>
                        </div>
                    </div>
                </div>';
            }
        } else {
            echo '<p style="color: white;">No results found.</p>';
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
