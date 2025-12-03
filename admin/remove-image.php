<?php
include 'config.php';

if (isset($_POST['remove'])) {
    $id = intval($_POST['id']);
    
   
    $sql = "SELECT Image FROM gallery WHERE ID = $id";
    $result = mysqli_query($connect, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $image = $row['Image'];
        
        
        if (file_exists("./images/gallery/" . $image)) {
            unlink("./images/gallery/" . $image);
        }
    }
    
 
    $sql = "DELETE FROM gallery WHERE ID = $id";
    if (mysqli_query($connect, $sql)) {
        echo "Record deleted successfully";
    } else {
        echo "Error deleting record: " . mysqli_error($connect);
    }

    mysqli_close($connect);
    header("Location: gallery.php");
    exit;
} else {
    echo "Invalid request.";
}
?>
