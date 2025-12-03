<?php
// Debug helper: list image values from blogs_and_articles
include 'config.php';
header('Content-Type: text/plain; charset=utf-8');
$res = mysqli_query($conn, "SELECT id, tittle, image, created_at FROM blogs_and_articles ORDER BY created_at DESC LIMIT 50");
if (!$res) {
    echo "QUERY_ERROR: " . mysqli_error($conn);
    exit;
}
while ($row = mysqli_fetch_assoc($res)) {
    echo "ID: " . $row['id'] . "\n";
    echo "Title: " . $row['tittle'] . "\n";
    echo "Image: [" . $row['image'] . "]\n";
    echo "Created: " . $row['created_at'] . "\n";
    echo str_repeat('-', 40) . "\n";
}

?>