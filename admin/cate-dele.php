<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Ensure $id is an integer

    // Delete query
    $delete_query = "DELETE FROM category_recipe WHERE ID = $id";

    if (mysqli_query($connect, $delete_query)) {
        echo "<script>alert('Category deleted successfully.'); window.location.href='category.php';</script>";
    } else {
        echo "<script>alert('Error deleting category.'); window.location.href='category.php';</script>";
    }
} else {
    echo "<script>alert('Invalid ID.'); window.location.href='category.php';</script>";
}
?>
