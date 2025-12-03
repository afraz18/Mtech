<?php
session_start();
if(!isset($_SESSION['user'])){

    header("Location:login.php");
    exit();
 
}

include 'config.php';

?>



<?php

include('config.php'); 


$id = $fullname = $number = $email = $subject = $message = '';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    $id = $_POST['id'];
    $fullname = mysqli_real_escape_string($connect, $_POST['fullname']);
    $number = mysqli_real_escape_string($connect, $_POST['number']);
    $email = mysqli_real_escape_string($connect, $_POST['email']);
    $subject =  mysqli_real_escape_string($connect, $_POST['subject']);
    $message = mysqli_real_escape_string($connect, $_POST['message']);

   
    $query = "UPDATE contact_messages SET Name = '$fullname', number = '$number', email = '$email', subject = '$subject', Message = '$message' WHERE id = $id";


    if (mysqli_query($connect, $query)) {
 
        echo "<script>alert('Updated Successfully');</script>";
        
        echo "<script>window.location.href = 'enquiry.php';</script>";
        exit();
    } else {
        echo "Error updating enquiry: " . mysqli_error($connect);
    }
} else {
   
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "SELECT * FROM contact_messages WHERE id = $id";
        $result = mysqli_query($connect, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $fullname = $row['fullname'];
            $number = $row['number'];
            $email = $row['email'];
            $subject = $row['subject'];
            $message = $row['Message'];
        } else {
            echo "Enquiry not found.";
        }
    } else {
        echo "id parameter missing.";
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Edit Enquiry</title>
    <meta name="description" content="" />
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="images/gallery/favicon.png" />
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />
    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    <!-- Vendors CSS -->
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <script src="assets/vendor/js/helpers.js"></script>
    <script src="assets/js/config.js"></script>
</head>
<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <?php include('header.php'); ?>
            <!-- / Menu -->
            <!-- Layout container -->
            <div class="layout-page">
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>
                    <!-- Search -->
                    <div class="navbar-nav align-items-center">
                        <h4 class="card-header fw-bold">Edit Enquiry</h4>
                    </div>
                    <!-- /Search -->
                </nav>
                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <!-- Edit form -->
                        <div class="row">
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Update Enquiry Detail</h5>
                                    </div>
                                    <div class="card-body">
                                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $id; ?>" enctype="multipart/form-data">
                                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">Name</label>
                                                <div class="col-sm-10">
                                                    <input name="name" type="text" class="form-control" value="<?php echo $fullname; ?>" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">Mobile</label>
                                                <div class="col-sm-10">
                                                    <input name="mobile" type="text" class="form-control" value="<?php echo $number; ?>" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">Email ID</label>
                                                <div class="col-sm-10">
                                                    <input name="email" type="text" class="form-control" value="<?php echo $email; ?>" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 form-label">Subject</label>
                                                <div class="col-sm-10">
                                                    <input name="subject" type="text" class="form-control" value="<?php echo $subject; ?>" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 form-label">Message</label>
                                                <div class="col-sm-10">
                                                    <textarea name="message" class="form-control" rows="3" required><?php echo $message; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" name="update" class="btn btn-outline-success">Update</button>
                                                    <a class="btn btn-outline-primary ml-2" href="view-enquiry.php?id=<?php echo $id; ?>">Cancel</a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- / Content -->
                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                Copyright © <script>document.write(new Date().getFullYear());</script>, Design & Developed By <a target="_blank" href="https://mohphrettechnologies.com">Mohphret Technologies</a> All rights reserved.
                            </div>
                        </div>
                    </footer>
                    <!-- / Footer -->
                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>
    </div>
    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="assets/vendor/libs/jquery/jquery.js"></script>
    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="assets/vendor/js/menu.js"></script>
    <!-- endbuild -->
    <!-- Vendors JS -->
    <!-- Main JS -->
    <script src="assets/js/main.js"></script>
    <!-- Page JS -->
    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>
</html>
