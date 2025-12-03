<?php
session_start();
if(!isset($_SESSION['user'])){

    header("Location:login.php");
    exit();
 
}

include 'config.php';

?>




<?php
include 'config.php'; 


$query = "SELECT * FROM admin WHERE Id = 1";
$result = mysqli_query($connect, $query);

if (!$result) {
    die('Query failed: ' . mysqli_error($connect));
}

$username = '';
$name1 = '';
$designation = '';
$about = '';
$profile = '';

if (isset($_POST['submit'])) {
    $filename = $_FILES["uploadfile"]["name"];
    $tempname = $_FILES["uploadfile"]["tmp_name"];
    $folder = "productimg/" . $filename;

    $username = $_POST['username'];
    $name1 = $_POST['name1'];
    $designation = $_POST['desig'];
    $about = $_POST['about'];


    $sql = "UPDATE admin SET
            username = '$username',
            Name = '$name1',
            Designation = '$designation',
            About = '$about',
            Profile = '$filename'
            WHERE Id = 1"; 

    $update = mysqli_query($connect, $sql);


    if ($update) {
      
        if (move_uploaded_file($tempname, $folder)) {
            echo '<script>alert("Profile updated successfully!")</script>';
            echo "<script type='text/javascript'>document.location='index.php';</script>";
        } else {
            echo '<script>alert("Failed to upload profile picture!")</script>';
        }
    } else {
        echo '<script>alert("Error updating profile!")</script>';
    }
}


$query = "SELECT * FROM admin WHERE Id = 1";
$result = mysqli_query($connect, $query);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $username = $row['username'];
    $name1 = $row['Name'];
    $designation = $row['Designation'];
    $about = $row['About'];
    $profile = $row['Profile'];
}

mysqli_close($connect);
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Profile</title>
    <meta name="description" content="" />

    <link rel="icon" type="image/x-icon" href="assets/img/logo.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <script src="assets/vendor/js/helpers.js"></script>
    <script src="assets/js/config.js"></script>
</head>
<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('header.php'); ?>
            <div class="layout-page">
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>
                    <div class="navbar-nav align-items-center">
                        <h4 class="card-header fw-bold"><span class="text-muted fw-light">Pages/</span> Profile</h4>
                    </div>
                </nav>
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Update Profile Details</h5>
                                    </div>
                                    <div class="card-body">
                                        <form action="" method="post" enctype="multipart/form-data">
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">Profile Picture</label>
                                                <div class="col-sm-10">
                                                    <img src="productimg/<?php echo $profile; ?>" width="100" height="100" alt="Profile Picture">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">Username</label>
                                                <div class="col-sm-10">
                                                    <div class="input-group input-group-merge">
                                                        <span class="input-group-text"><i class="bx bx-user"></i></span>
                                                        <input type="text" name="username" class="form-control" value="<?php echo $username; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">Name</label>
                                                <div class="col-sm-10">
                                                    <div class="input-group input-group-merge">
                                                        <span class="input-group-text"><i class="bx bx-user"></i></span>
                                                        <input type="text" name="name1" class="form-control" value="<?php echo $name1; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">About Us</label>
                                                <div class="col-sm-10">
                                                    <div class="input-group input-group-merge">
                                                        <span class="input-group-text"><i class="bx bx-comment"></i></span>
                                                        <textarea name="about" class="form-control" rows="5"><?php echo $about; ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">Designation</label>
                                                <div class="col-sm-10">
                                                    <div class="input-group input-group-merge">
                                                        <span class="input-group-text"><i class="bx bx-tag"></i></span>
                                                        <input type="text" name="desig" class="form-control" value="<?php echo $designation; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">Profile Picture Upload</label>
                                                <div class="col-sm-10">
                                                    <div class="input-group input-group-merge">
                                                        <span class="input-group-text"><i class="bx bx-image"></i></span>
                                                        <input type="file" name="uploadfile" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" name="submit" class="btn btn-primary">Update</button>
                                                    <a href="index.php" class="btn btn-link ml-2">Cancel</a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                Copyright © <script>document.write(new Date().getFullYear());</script> ,  Design & Developed By <a target="_blank" href="https://radhakrishnawebsolution.com">RADHAKRISHNA WEB SOLUTION</a> All rights reserved.
                            </div>
                        </div>
                    </footer>
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <script src="assets/vendor/libs/jquery/jquery.js"></script>
    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="assets/vendor/js/menu.js"></script>
    <script src="assets/js/main.js"></script>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>
</html>
