<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = $_POST['id'];
    
    // Prepare and execute delete query
    $delete_query = "DELETE FROM enquiry WHERE ID = $id";
    
    if ($connect->query($delete_query) === TRUE) {
        echo 'success';
    } else {
        echo 'error';
    }
}
?>
