<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$message = "";

// Delete enquiry
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($connect, $_GET['delete']);
    mysqli_query($connect, "DELETE FROM contact_messages WHERE id = '$id'");
    $message = "❌ Enquiry deleted successfully.";
}

$result = mysqli_query($connect, "SELECT * FROM contact_messages ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">
<head>
    <meta charset="utf-8" />
    <title>Enquiries</title>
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

        /* Fixed Navbar on Mobile */
        @media (max-width: 576px) {
            .navbar {
                position: fixed;
                top: 0;
                width: 100%;
                z-index: 1050;
                padding: 0.5rem 1rem;
            }
            .layout-page {
                padding-top: 100px; /* Increased to 100px for more space between navbar and content */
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

        /* Card (for main container and mobile cards) */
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

        /* Column Widths */
        col.id-col { width: 8%; }
        col.name-col { width: 15%; }
        col.email-col { width: 18%; }
        col.phone-col { width: 15%; }
        col.subject-col { width: 18%; }
        col.status-col { width: 13%; }
        col.actions-col { width: 13%; }

        /* Mobile Card Layout */
        .enquiry-card {
            display: none; /* Hidden by default, shown on mobile */
            background-color: var(--card-bg);
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 16px;
            margin-bottom: 16px;
            transition: transform 0.2s;
        }

        .enquiry-card:hover {
            transform: translateY(-2px);
        }

        .enquiry-card .enquiry-field {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 0.9rem;
        }

        .enquiry-card .enquiry-field label {
            font-weight: 500;
            color: var(--text-muted);
            flex: 0 0 100px;
        }

        .enquiry-card .enquiry-image {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 12px;
        }

        /* Placeholder for image if needed */
        .enquiry-card img {
            max-width: 80px;
            height: auto;
            border-radius: 4px;
        }

        .enquiry-card .action-buttons {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        /* Buttons */
        .btn-view, .btn-delete {
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: background-color 0.2s, transform 0.2s;
            width: 100px;
            text-align: center;
        }

        .btn-view {
            background-color: var(--secondary-color);
            color: #ffffff;
            border: none;
        }

        .btn-view:hover {
            background-color: #059669;
            color: white;
            transform: translateY(-2px);
        }

        .btn-delete {
            background-color: #ef4444;
            color: #ffffff;
            border: none;
        }

        .btn-delete:hover {
            background-color: #dc2626;
            color: white;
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
            .enquiry-card {
                display: block; /* Show cards on mobile */
            }
            .card-body {
                padding: 1rem;
            }
            .enquiry-card .enquiry-field {
                font-size: 0.85rem;
            }
            .enquiry-card .enquiry-field label {
                flex: 0 0 80px;
            }
            .enquiry-card img {
                max-width: 80px;
            }
            .btn-view, .btn-delete {
                padding: 6px 12px;
                font-size: 0.85rem;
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
                <h4 class="mb-0 ms-3">Enquiries</h4>
            </div>

            <div class="content-wrapper mt-4">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="card">
                        <h5 class="card-header">All Enquiries</h5>
                        <div class="table-responsive text-nowrap">
                            <table class="table table-bordered">
                                <colgroup>
                                    <col class="id-col">
                                    <col class="name-col">
                                    <col class="email-col">
                                    <col class="phone-col">
                                    <col class="subject-col">
                                    <col class="status-col">
                                    <col class="actions-col">
                                </colgroup>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Number</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result) > 0) { ?>
                                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                                <td><?php echo htmlspecialchars($row['number']); ?></td>
                                                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                                <td><?php echo ucfirst(htmlspecialchars($row['message'])); ?></td>
                                                <td class="text-center">
                                                    <div class="action-buttons">
                                                        <a href="edit-enquiry.php" class="btn btn-view">View</a>
                                                        <a href="?delete=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this enquiry?');">Delete</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No enquiries found.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- Mobile Card Layout -->
                        <div class="enquiry-cards ">
                            <?php
                            mysqli_data_seek($result, 0); // Reset result pointer
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) { ?>
                                    <div class="enquiry-card">
                                        <div class="enquiry-field">
                                            <label>ID:</label>
                                            <span><?php echo htmlspecialchars($row['id']); ?></span>
                                        </div>
                                        <div class="enquiry-field">
                                            <label>Name:</label>
                                            <span><?php echo htmlspecialchars($row['fullname']); ?></span>
                                        </div>
                                        <div class="enquiry-field">
                                            <label>Email:</label>
                                            <span><?php echo htmlspecialchars($row['email']); ?></span>
                                        </div>
                                        <div class="enquiry-field">
                                            <label>Phone:</label>
                                            <span><?php echo htmlspecialchars($row['number']); ?></span>
                                        </div>
                                        <div class="enquiry-field">
                                            <label>Subject:</label>
                                            <span><?php echo htmlspecialchars($row['subject']); ?></span>
                                        </div>
                                        <div class="enquiry-field">
                                            <label>Status:</label>
                                            <span><?php echo ucfirst(htmlspecialchars($row['message'])); ?></span>
                                        </div>
                                        <div class="action-buttons">
                                            <a href="enquiry-view.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-view">View</a>
                                            <a href="?delete=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this enquiry?');">Delete</a>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } else { ?>
                                <div class="enquiry-card text-center">
                                    <p>No enquiries found.</p>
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