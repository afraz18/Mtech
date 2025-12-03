<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

$query = "SELECT * FROM contact_info WHERE id = 1";
$result = mysqli_query($connect, $query);
$contactData = mysqli_fetch_assoc($result);

$message = "";

if (isset($_POST['submit'])) {
    $heading = mysqli_real_escape_string($connect, $_POST['heading']);
    $phone = mysqli_real_escape_string($connect, $_POST['phone']);
    $email = mysqli_real_escape_string($connect, $_POST['email']);
    $address = mysqli_real_escape_string($connect, $_POST['address']);

    $sql = "UPDATE contact_info SET 
                heading='$heading', 
                phone='$phone', 
                email='$email', 
                address='$address' 
            WHERE id = 1";

    if (mysqli_query($connect, $sql)) {
        $message = "<div class='alert alert-success'>Contact details updated successfully!</div>";
        $result = mysqli_query($connect, $query); // Refresh data
        $contactData = mysqli_fetch_assoc($result);
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($connect) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">
<head>
    <meta charset="utf-8" />
    <title>Admin - Contact Info</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/x-icon" href="images/gallery/favicon.png" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="assets/vendor/css/core.css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <script src="assets/vendor/js/helpers.js"></script>
    <script src="assets/js/config.js"></script>

    <style>
        :root {
            --primary-color: #4f46e5; /* Indigo */
            --secondary-color: #10b981; /* Emerald */
            --accent-color: #9333ea; /* Purple */
            --background-color: #f3f4f6; /* Light gray */
            --card-bg: #ffffff;
            --text-color: #1f2937; /* Dark gray */
            --text-muted: #6b7280; /* Gray */
            --hover-bg: rgba(79, 70, 229, 0.1);
            --gradient: linear-gradient(135deg, #4f46e5, #10b981);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        /* Navbar */
        .navbar {
            background-color: var(--card-bg);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.75rem 1rem;
            height: 60px; /* Added to ensure a consistent height for calculation */
        }

        .navbar .btn {
            cursor: pointer;
            transition: background-color 0.2s, color 0.2s;
        }

        .navbar .btn:hover {
            background-color: var(--hover-bg);
            color: var(--primary-color);
        }

        /* Fixed Navbar on Mobile */
        @media (max-width: 576px) {
            .navbar {
                position: fixed;
                top: 0;
                width: 100%;
                z-index: 1050;
                height: 60px; /* Ensure consistent height */
            }
            .layout-page {
                padding-top: 180px; /* Increased to 180px to ensure content is not hidden behind navbar on mobile */
            }
            .navbar h4 {
                font-size: 1rem;
                margin: 0;
            }
            .navbar .btn {
                padding: 0.25rem 0.5rem;
            }
            .navbar .bx {
                font-size: 1.5rem;
            }
        }

        /* Sidebar */
        #layout-menu {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: 250px;
            background-color: var(--card-bg);
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1050;
            transition: transform 0.3s ease;
        }

        @media (max-width: 576px) {
            #layout-menu {
                position: fixed;
                top: 0;
                bottom: 0;
                width: 250px;
                transform: translateX(-100%);
            }
            #layout-menu.active {
                transform: translateX(0);
                z-index: 1060;
            }
        }

        /* Overlay for mobile */
        .layout-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1055;
            display: none;
        }

        .layout-overlay.active {
            display: block;
        }

        /* Card */
        .card {
            background: var(--card-bg);
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: var(--gradient);
            color: #ffffff;
            border-bottom: none;
            padding: 1.5rem;
            font-weight: 600;
        }

        /* Card Body */
        .card-body {
            padding: 1.5rem;
        }

        /* Form */
        .form-label {
            font-weight: 500;
            color: var(--text-color);
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding: 0.75rem 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 5px rgba(79, 70, 229, 0.3);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* Buttons */
        .btn-primary {
            background: var(--gradient);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            color: #ffffff;
            font-weight: 500;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #4338ca, #059669);
            transform: translateY(-2px);
        }

        .btn-link {
            color: var(--accent-color);
            text-decoration: none;
            margin-left: 1rem;
            transition: color 0.2s;
        }

        .btn-link:hover {
            color: #7e22ce;
            text-decoration: underline;
        }

        /* Alerts */
        .alert {
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background-color: #d1fae5;
            border-color: #10b981;
            color: #047857;
        }

        .alert-danger {
            background-color: #fee2e2;
            border-color: #ef4444;
            color: #991b1b;
        }

        /* Responsive Adjustments */
        @media (max-width: 576px) {
            .row.mb-3 {
                margin-bottom: 1rem !important;
            }
            .col-sm-2 {
                text-align: left;
                margin-bottom: 0.5rem;
            }
            .col-sm-10 {
                width: 100%;
            }
            .card-header {
                padding: 1rem;
            }
            .btn-primary, .btn-link {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .btn-link {
                margin-left: 0;
            }
        }

        @media (min-width: 577px) {
            .row.mb-3 {
                align-items: center;
            }
            .col-sm-2 {
                padding-right: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .container-p-y {
                padding: 1rem !important;
            }
            .card {
                margin-bottom: 1.5rem;
            }
        }

        /* Footer */
        .content-footer {
            background-color: var(--card-bg);
            border-top: 1px solid #e5e7eb;
            padding: 1rem 0;
            color: var(--text-muted);
        }

        .content-footer a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .content-footer a:hover {
            color: #059669;
            text-decoration: underline;
        }

        .k{
            color:#ffffff;
        }
    </style>
</head>

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <!-- Sidebar -->
        <?php include 'header.php'; ?>

        <!-- Overlay for mobile -->
        <div class="layout-overlay" onclick="toggleMenu()"></div>

        <!-- Page content -->
        <div class="layout-page">
            <div class="navbar navbar-expand-lg d-xl-none px-3 py-2">
                <button class="btn btn-outline-secondary" onclick="toggleMenu()">
                    <i class="bx bx-menu fs-3"></i>
                </button>
                <h4 class="mb-0 ms-3">Contact Info</h4>
            </div>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4 mt-5">
                                <div class="card-header d-flex align-items-center justify-content-between">
                                    <h5 class="mb-0 k">Update Contact Page Details</h5>
                                </div>
                                <div class="card-body">
                                    <?= $message ?>
                                    <form action="" method="post">
                                        <!-- Heading -->
                                        <div class="row mb-3 mt-3">
                                            <label class="col-md-3 col-12 col-form-label" for="heading">Top Heading</label>
                                            <div class="col-md-9 col-12">
                                                <input name="heading" type="text" class="form-control" id="heading" required value="<?= htmlspecialchars($contactData['heading']) ?>">
                                            </div>
                                        </div>
                                        <!-- Phone -->
                                        <div class="row mb-3">
                                            <label class="col-md-3 col-12 col-form-label" for="phone">Phone Number</label>
                                            <div class="col-md-9 col-12">
                                                <input name="phone" type="text" class="form-control" id="phone" required value="<?= htmlspecialchars($contactData['phone']) ?>">
                                            </div>
                                        </div>
                                        <!-- Email -->
                                        <div class="row mb-3">
                                            <label class="col-md-3 col-12 col-form-label" for="email">Email</label>
                                            <div class="col-md-9 col-12">
                                                <input name="email" type="email" class="form-control" id="email" required value="<?= htmlspecialchars($contactData['email']) ?>">
                                            </div>
                                        </div>
                                        <!-- Address -->
                                        <div class="row mb-3">
                                            <label class="col-md-3 col-12 form-label" for="address">Address</label>
                                            <div class="col-md-9 col-12">
                                                <textarea name="address" class="form-control" id="address" rows="4" required><?= htmlspecialchars($contactData['address']) ?></textarea>
                                            </div>
                                        </div>
                                        <!-- Buttons -->
                                        <div class="row justify-content-end">
                                            <div class="col-md-9 col-12">
                                                <button type="submit" name="submit" class="btn btn-primary">Update</button>
                                                <a href="index.php" class="btn btn-link">Cancel</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <footer class="content-footer">
                    <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                        <div class="mb-2 mb-md-0">
                            © <script>document.write(new Date().getFullYear());</script> Designed by <a href="https://mohphrettechnologies.com" target="_blank">Mohphret Technologies</a>
                        </div>
                    </div>
                </footer>
                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>
</div>

<script src="assets/vendor/libs/jquery/jquery.js"></script>
<script src="assets/vendor/libs/popper/popper.js"></script>
<script src="assets/vendor/js/bootstrap.js"></script>
<script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="assets/vendor/js/menu.js"></script>
<script src="assets/js/main.js"></script>

<!-- Menu Toggle Script -->
<script>
    function toggleMenu() {
        const menu = document.getElementById('layout-menu');
        const overlay = document.querySelector('.layout-overlay');
        const toggleIcon = document.querySelector('.navbar .btn i');

        menu.classList.toggle('active');
        overlay.classList.toggle('active');

        if (menu.classList.contains('active')) {
            toggleIcon.classList.remove('bx-menu');
            toggleIcon.classList.add('bx-x');
        } else {
            toggleIcon.classList.remove('bx-x');
            toggleIcon.classList.add('bx-menu');
        }
    }

    document.querySelector('.layout-menu-toggle')?.addEventListener('click', toggleMenu);
</script>
</body>
</html>