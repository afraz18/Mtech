<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Define upload directory
$uploadDir = 'images/services/';

// Handle deletion
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($connect, $_GET['id']);
    $delete_query = "DELETE FROM services WHERE id = '$id'";
    if (mysqli_query($connect, $delete_query)) {
        $_SESSION['success_message'] = "Service deleted successfully";
    } else {
        $_SESSION['error_message'] = "Error deleting service";
    }
    header("Location: admin_view_service.php");
    exit();
}

// Fetch all services
$services_query = mysqli_query($connect, "SELECT * FROM services ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">
<head>
    <meta charset="utf-8" />
    <title>View Services</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/x-icon" href="images/gallery/favicon.png"/>

    <link rel="icon" type="image/x-icon" href="assets/img/logo.png" />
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
            margin: 0; /* Ensure no default margin interferes */
            padding-top: 60px; /* Space for fixed navbar on mobile */
        }

        /* Navbar */
        .navbar {
            background-color: var(--card-bg);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: background-color 0.2s;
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
                z-index: 1050; /* Above other content */
                padding: 0.5rem 1rem;
                display: flex;
                align-items: center;
            }
            body {
                padding-top: 56px; /* Adjust for navbar height */
            }
            .navbar h4 {
                font-size: 1rem; /* Smaller title for small screens */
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
                z-index: 1060; /* Higher than navbar when active */
            }
        }

        /* Card and Content Adjustments */
        .content-wrapper {
            margin-top: 0; /* Remove default top margin on desktop */
        }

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

        @media (min-width: 577px) {
            .content-wrapper {
                margin-top: -30px; /* Move content up slightly on desktop */
            }
            .card {
                margin-top: 0; /* Ensure card aligns with adjusted content */
            }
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
            max-width: 60px;
            height: auto;
            border-radius: 4px;
        }

        /* Modern Mobile Card Layout */
        .service-card {
            display: none; /* Hidden by default, shown on mobile */
            background-color: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .service-card .service-field {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            font-size: 1rem;
            line-height: 1.5;
        }

        .service-card .service-field label {
            font-weight: 600;
            color: var(--text-muted);
            min-width: 120px;
            text-align: left;
            white-space: nowrap;
        }

        .service-card .service-image {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.5rem;
            background-color: #f9fafb;
            border-radius: 8px;
        }

        .service-card img {
            max-width: 100px;
            height: auto;
            border-radius: 6px;
            object-fit: cover;
        }

        .service-card .action-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        /* Buttons */
        .btn-edit, .btn-delete {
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

        .btn-edit {
            background-color: var(--secondary-color);
            color: #ffffff;
            border: none;
        }

        .btn-edit:hover {
            background-color: #059669;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .btn-delete {
            background-color: #ef4444;
            color: #ffffff;
            border: none;
        }

        .btn-delete:hover {
            background-color: #dc2626;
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
            z-index: 1055; /* Between navbar and sidebar */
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
            .service-card {
                display: block; /* Show cards on mobile */
            }
            .card-body {
                padding: 1rem;
            }
            .service-card .service-field {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .service-card .service-field label {
                min-width: 100px;
                margin-right: 1rem;
            }
            .service-card img {
                max-width: 100%;
            }
            .btn-edit, .btn-delete {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .action-buttons {
                flex-direction: column;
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

        /* Success/Error Message */
        .message {
            margin: 1rem 0;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            display: none;
        }
        .success-message {
            background-color: #d1e7dd; /* Light green */
            color: #0f5132; /* Dark green */
            border: 1px solid #badbcc;
            display: block;
        }
        .error-message {
            background-color: #f8d7da; /* Light red */
            color: #842029; /* Dark red */
            border: 1px solid #f5c2c7;
            display: block;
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
                <h4 class="mb-0 ms-3">View Services</h4>
            </div>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Display Success/Error Message -->
                    <?php
                    if (isset($_SESSION['success_message'])) {
                        echo '<div class="message success-message">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
                        unset($_SESSION['success_message']);
                    }
                    if (isset($_SESSION['error_message'])) {
                        echo '<div class="message error-message">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
                        unset($_SESSION['error_message']);
                    }
                    ?>

                    <div class="card">
                        <h5 class="card-header">All Services</h5>
                        <div class="table-responsive text-nowrap">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Service Name</th>
                                        <th>Service Image</th>
                                        <th>Category</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($services_query) > 0) { ?>
                                        <?php while ($row = mysqli_fetch_assoc($services_query)) { ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                                <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                                                <td class="image-cell">
                                                    <?php if (!empty($row['image'])) { ?>
                                                        <?php
                                                        $imagePath = filter_var($row['image'], FILTER_VALIDATE_URL) ? $row['image'] : $uploadDir . $row['image'];
                                                        ?>
                                                        <img src="uploads/services/<?php echo htmlspecialchars($imagePath); ?>" alt="Service Image">
                                                    <?php } else { ?>
                                                        No Image
                                                    <?php } ?>
                                                </td>
                                                 <td><?php echo htmlspecialchars($row['category']); ?></td>
                                                <td><?php echo ucfirst(htmlspecialchars($row['description'])); ?></td>
                                                <td><?php echo htmlspecialchars($row['status']); ?></td>
                                                <td class="action-cell">
                                                    <a href="edit_service.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-edit">Edit</a>
                                                    <a href="admin_view_service.php?delete=1&id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this service?');">Delete</a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No services found.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- Modern Mobile Card Layout -->
                        <div class="service-cards">
                            <?php
                            // Reset the query result pointer to reuse it
                            mysqli_data_seek($services_query, 0);
                            if (mysqli_num_rows($services_query) > 0) {
                                while ($row = mysqli_fetch_assoc($services_query)) { ?>
                                    <div class="service-card">
                                        <div class="service-field">
                                            <label>ID:</label>
                                            <span><?php echo htmlspecialchars($row['id']); ?></span>
                                        </div>
                                        <div class="service-field">
                                            <label>Service Name:</label>
                                            <span><?php echo htmlspecialchars($row['service_name']); ?></span>
                                        </div>
                                        <div class="service-image">
                                            <?php if (!empty($row['image'])) { ?>
                                                <?php
                                                $imagePath = filter_var($row['image'], FILTER_VALIDATE_URL) ? $row['image'] : $uploadDir . $row['image'];
                                                ?>
                                                <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="Service Image">
                                            <?php } else { ?>
                                                <span>No Image</span>
                                            <?php } ?>
                                        </div>
                                        <div class="service-field">
                                            <label>Status:</label>
                                            <span><?php echo ucfirst(htmlspecialchars($row['description'])); ?></span>
                                        </div>
                                        <div class="action-buttons">
                                            <a href="edit_service.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-edit">Edit</a>
                                            <a href="admin_view_service.php?delete=1&id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this service?');">Delete</a>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } else { ?>
                                <div class="service-card text-center">
                                    <p>No services found.</p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="content-footer footer">
                    <div class="container-xxl d-flex justify-content-between py-3">
                        <div>
                            © <?php echo date("Y"); ?>, Designed & Developed by
                            <a href="https://mohphrettechnologies.com" target="_blank">Mohphret Technologies</a>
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
            toggleIcon.classList.add('bx-chevron-left');
        }
    }

    document.querySelector('.layout-menu-toggle').addEventListener('click', toggleMenu);
</script>
</body>
</html>