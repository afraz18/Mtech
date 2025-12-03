<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

// Delete image
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($connect, $_GET['delete']);
    $img = mysqli_fetch_assoc(mysqli_query($connect, "SELECT file_name FROM gallery WHERE id='$id'"));
    if ($img) {
        if (!filter_var($img['file_name'], FILTER_VALIDATE_URL)) {
            $file = "../images/gallery/" . $img['file_name'];
            if (file_exists($file)) unlink($file);
        }
        mysqli_query($connect, "DELETE FROM gallery WHERE id='$id'");
    }
    header("Location: gallery-edit.php");
    exit();
}

// Toggle status
if (isset($_GET['toggle'])) {
    $id = mysqli_real_escape_string($connect, $_GET['toggle']);
    $current = mysqli_fetch_assoc(mysqli_query($connect, "SELECT status FROM gallery WHERE id='$id'"));
    if ($current) {
        $newStatus = $current['status'] === 'Active' ? 'Inactive' : 'Active';
        mysqli_query($connect, "UPDATE gallery SET status='$newStatus' WHERE id='$id'");
    }
    header("Location: gallery-edit.php");
    exit();
}

$result = mysqli_query($connect, "SELECT * FROM gallery ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">
<head>
    <meta charset="utf-8" />
    <title>Gallery Management</title>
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
            --background-color: #f3f4f6; /* Light gray */
            --card-bg: #ffffff;
            --text-color: #1f2937; /* Dark gray */
            --text-muted: #6b7280; /* Gray */
            --hover-bg: rgba(79, 70, 229, 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background-color: var(--card-bg);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar .btn {
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .navbar .btn:hover {
            background-color: var(--hover-bg);
        }

        @media (max-width: 576px) {
            .navbar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 1050;
                padding: 0.5rem 1rem;
                display: flex;
                align-items: center;
            }
            body {
                padding-top: 56px;
            }
            .navbar h4 {
                font-size: 1rem;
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
            box-shadow: 2px 0 6px rgba(0, 0, 0, 0.1);
            z-index: 1050;
        }

        @media (max-width: 576px) {
            #layout-menu {
                position: fixed;
                top: 0;
                bottom: 0;
                width: 250px;
                background-color: var(--card-bg);
                transform: translateX(-100%);
                box-shadow: 2px 0 6px rgba(0, 0, 0, 0.1);
            }
            #layout-menu.active {
                transform: translateX(0);
                z-index: 1060;
            }
        }

        /* Card */
        .card {
            background-color: var(--card-bg);
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            border-bottom: 1px solid #e5e7eb;
            color: var(--text-color);
            font-weight: 600;
            padding: 1.5rem;
        }

        /* Table (Desktop) */
        .table {
            background-color: var(--card-bg);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 0;
        }

        .table-responsive {
            border-radius: 8px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table thead {
            background-color: var(--primary-color);
            color: #ffffff !important;
        }

        .table thead th {
            color: #ffffff;
            font-weight: 600;
            padding: 12px;
            text-align: center;
            vertical-align: middle;
        }

        .table tbody tr {
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.2s;
        }

        .table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .table tbody tr:hover {
            background-color: var(--hover-bg);
        }

        .table td {
            padding: 12px;
            vertical-align: middle;
            text-align: center;
        }

        .table .image-cell {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .table img {
            width: 100px;
            height: 70px;
            border-radius: 4px;
            object-fit: cover;
            overflow: hidden;
        }

        /* Modern Mobile Card Layout */
        .gallery-card {
            display: none; /* Hidden by default, shown on mobile */
            background-color: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .gallery-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .gallery-card .gallery-field {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            font-size: 1rem;
            line-height: 1.5;
        }

        .gallery-card .gallery-field label {
            font-weight: 600;
            color: var(--text-muted);
            min-width: 100px;
            text-align: left;
            white-space: nowrap;
        }

        .gallery-card .gallery-image {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.5rem;
            background-color: #f9fafb;
            border-radius: 8px;
        }

        .gallery-card img {
            width: 120px;
            height: 84px;
            border-radius: 6px;
            object-fit: cover;
        }

        .gallery-card .action-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        /* Buttons */
        .btn-save, .btn-cancel {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            width: auto;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-save {
            background-color: var(--secondary-color);
            color: #ffffff;
            border: none;
        }

        .btn-save:hover {
            background-color: #059669;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background-color: #ef4444;
            color: #ffffff;
            border: none;
        }

        .btn-cancel:hover {
            background-color: #dc2626;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .btn-add {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            background-color: var(--primary-color);
            color: #ffffff;
            border: none;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-add:hover {
            background-color: #4338ca;
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* Footer */
        .content-footer {
            background-color: var(--card-bg);
            border-top: 1px solid #e5e7eb;
        }

        .content-footer a {
            color: var(--secondary-color);
            text-decoration: none;
        }

        .content-footer a:hover {
            text-decoration: underline;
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

        /* Responsive Adjustments */
        @media (max-width: 576px) {
            .table-responsive {
                display: none; /* Hide table on mobile */
            }
            .gallery-card {
                display: block; /* Show cards on mobile */
            }
            .card-body {
                padding: 1rem;
            }
            .gallery-card .gallery-field {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .gallery-card .gallery-field label {
                min-width: 90px;
                margin-right: 1rem;
            }
            .gallery-card img {
                width: 100px;
                height: 70px;
            }
            .btn-save, .btn-cancel, .btn-add {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .action-buttons {
                flex-direction: column;
            }
            .card-header .btn-add {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 360px) {
            .gallery-card img {
                width: 80px;
                height: 56px;
            }
            .gallery-card .gallery-field label {
                min-width: 70px;
            }
            .btn-save, .btn-cancel, .btn-add {
                font-size: 0.8rem;
                padding: 0.4rem 0.8rem;
                width: 90px;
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

        .table thead th {
            background-color: var(--primary-color);
            color: #ffffff !important;
        }
        .table thead th {
            color: #ffffff;
            font-weight: 600;
        }
    </style>
</head>

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <!-- Sidebar -->
        <?php include('header.php'); ?>

        <!-- Overlay for mobile -->
        <div class="layout-overlay" onclick="toggleMenu()"></div>

        <!-- Page content -->
        <div class="layout-page">
            <div class="navbar navbar-expand-lg d-xl-none px-3 py-2">
                <button class="btn btn-outline-secondary" onclick="toggleMenu()">
                    <i class="bx bx-menu fs-3"></i>
                </button>
                <h4 class="mb-0 ms-3">Gallery Management</h4>
            </div>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Manage Gallery</h5>
                            <a href="gallery.php" class="btn btn-add">+ Add New Image</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive text-nowrap">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Image</th>
                                            <th>Uploaded</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (mysqli_num_rows($result) > 0) { ?>
                                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                                    <td class="image-cell">
                                                        <img src="<?php echo filter_var($row['file_name'], FILTER_VALIDATE_URL) ? htmlspecialchars($row['file_name']) : '../images/gallery/' . htmlspecialchars($row['file_name']); ?>" alt="Gallery Image">
                                                    </td>
                                                    <td><?php echo htmlspecialchars($row['upload_time']); ?></td>
                                                    <td><?php echo ucfirst(htmlspecialchars($row['status'] ?? 'Active')); ?></td>
                                                    <td>
                                                        <a href="?toggle=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-sm btn-save"><?php echo ($row['status'] ?? 'Active') === 'Active' ? 'Deactive' : 'Activate'; ?></a>
                                                        <a href="?delete=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-sm btn-cancel" onclick="return confirm('Delete this image?');">Delete</a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        <?php } else { ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No images found.</td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- Modern Mobile Card Layout -->
                            <div class="gallery-cards">
                                <?php mysqli_data_seek($result, 0); // Reset result pointer ?>
                                <?php if (mysqli_num_rows($result) > 0) { ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                        <div class="gallery-card">
                                            <div class="gallery-field">
                                                <label>ID:</label>
                                                <span><?php echo htmlspecialchars($row['id']); ?></span>
                                            </div>
                                            <div class="gallery-image">
                                                <img src="<?php echo filter_var($row['file_name'], FILTER_VALIDATE_URL) ? htmlspecialchars($row['file_name']) : '../images/gallery/' . htmlspecialchars($row['file_name']); ?>" alt="Gallery Image">
                                            </div>
                                            <div class="gallery-field">
                                                <label>Uploaded:</label>
                                                <span><?php echo htmlspecialchars($row['upload_time']); ?></span>
                                            </div>
                                            <div class="gallery-field">
                                                <label>Status:</label>
                                                <span><?php echo ucfirst(htmlspecialchars($row['status'] ?? 'Active')); ?></span>
                                            </div>
                                            <div class="action-buttons">
                                                <a href="?toggle=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-save"><?php echo ($row['status'] ?? 'Active') === 'Active' ? 'Deactive' : 'Activate'; ?></a>
                                                <a href="?delete=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-cancel" onclick="return confirm('Delete this image?');">Delete</a>
                                            </div>
                                        </div>
                                    <?php } ?>
                                <?php } else { ?>
                                    <div class="gallery-card text-center">
                                        <p>No images found.</p>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="content-footer footer">
                    <div class="container-xxl d-flex justify-content-between py-3">
                        <div>
                            © <?php echo date("Y"); ?>, Designed & Developed by
                            <a href="https://radhakrishnawebsolution.com" target="_blank">RADHAKRISHNA WEB SOLUTION</a>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script src="assets/vendor/libs/jquery/jquery.js"></script>
<script src="assets/vendor/libs/popper/popper.js"></script>
<script src="assets/vendor/js/bootstrap.js"></script>
<script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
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
    

    document.querySelector('.layout-menu-toggle').addEventListener('click', toggleMenu);
</script>
</body>
</html>