<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';


$gallery_count = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS total FROM gallery"))['total'];
$service_count = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS total FROM services"))['total'];
$enquiry_count = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS total FROM contact_messages"))['total'];
$most_visited = mysqli_fetch_assoc(mysqli_query($connect, "SELECT service_name FROM service LIMIT 1"))['service_name'] ?? "N/A";
$recent_enquiries = mysqli_query($connect, "SELECT * FROM contact_messages ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">
<head>
    <meta charset="utf-8" />
    <title>Admin Dashboard | Mohphret Technologies</title>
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

        /* Welcome Header */
        .welcome-header {
            text-align: center;
            padding: 1.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: #ffffff;
            border-radius: 12px;
            margin-bottom: 2rem;
            animation: fadeIn 1s ease-in;
        }

        .welcome-header h2 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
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

        /* Cards */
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

        .card-body i {
            color: var(--primary-color);
        }

        .card-body a {
            color: var(--secondary-color);
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }

        .card-body a:hover {
            color: #059669;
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

        /* Mobile Card Layout for Enquiries */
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
            z-index: 1049;
            display: none;
        }

        .layout-overlay.active {
            display: block;
        }

        /* Responsive Adjustments */
        @media (max-width: 576px) {
            .welcome-header {
                padding: 1rem;
            }
            .welcome-header h2 {
                font-size: 1.5rem;
            }
            .card-body h3, .card-body h5 {
                font-size: 1.1rem;
            }
            .card-body h6 {
                font-size: 0.9rem;
            }
            .card-body i {
                font-size: 1.5rem;
            }
            .table-responsive {
                display: none; /* Hide table on mobile */
            }
            .enquiry-card {
                display: block; /* Show cards on mobile */
            }
            .enquiry-card .enquiry-field {
                font-size: 0.85rem;
            }
            .enquiry-card .enquiry-field label {
                flex: 0 0 80px;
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

        .welcome-header{
          color:white !important;
        }

        .w{
          color:white;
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
                <h4 class="mb-0 ms-3">Admin Dashboard</h4>
            </div>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Welcome Header -->
                    <div class="welcome-header">
                        <h2 class="w">Welcome Admin</h2>
                    </div>

                    <!-- Dashboard Cards -->
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <i class="bx bx-image bx-md mb-2"></i>
                                    <h5>Gallery</h5>
                                    <h3><?php echo $gallery_count; ?></h3>
                                    <a href="gallery-edit.php">View</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <i class="bx bx-star bx-md mb-2"></i>
                                    <h5>Services</h5>
                                    <h3><?php echo $service_count; ?></h3>
                                    <a href="admin_view_service.php">View</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <i class="bx bx-trending-up bx-md mb-2"></i>
                                    <h5>Top Service</h5>
                                    <h6><?php echo htmlspecialchars($most_visited); ?></h6>
                                    <a href="product.php">Details</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                            <div class="card text-center">
                                <div class="card-body">
                                    <i class="bx bx-envelope bx-md mb-2"></i>
                                    <h5>Enquiries</h5>
                                    <h3><?php echo $enquiry_count; ?></h3>
                                    <a href="enquiry.php">View</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Enquiries -->
                    <div class="card mt-4">
                        <h5 class="card-header">Recent Enquiries</h5>
                        <div class="table-responsive text-nowrap">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>fullname</th>
                                        <th>Email</th>
                                        <th>Number</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                        <th>Submitted At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($recent_enquiries)) { ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td><?php echo htmlspecialchars($row['number']); ?></td>
                                            <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                            <td><?php echo htmlspecialchars($row['message']); ?></td>
                                            <td><?php echo $row['created_at']; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- Mobile Card Layout for Enquiries -->
                        <div class="enquiry-cards">
                            <?php
                            // Reset the query result pointer to reuse it
                            mysqli_data_seek($recent_enquiries, 0);
                            if (mysqli_num_rows($recent_enquiries) > 0) {
                                while ($row = mysqli_fetch_assoc($recent_enquiries)) { ?>
                                    <div class="enquiry-card">
                                        <div class="enquiry-field">
                                            <label>ID:</label>
                                            <span><?php echo htmlspecialchars($row['id']); ?></span>
                                        </div>
                                        <div class="enquiry-field">
                                            <label>Name:</label>
                                            <span><?php echo htmlspecialchars($row['name']); ?></span>
                                        </div>
                                        <div class="enquiry-field">
                                            <label>Email:</label>
                                            <span><?php echo htmlspecialchars($row['email']); ?></span>
                                        </div>
                                        <div class="enquiry-field">
                                            <label>Phone:</label>
                                            <span><?php echo htmlspecialchars($row['phone']); ?></span>
                                        </div>
                                        <div class="enquiry-field">
                                            <label>Subject:</label>
                                            <span><?php echo htmlspecialchars($row['subject']); ?></span>
                                        </div>
                                        <div class="enquiry-field">
                                            <label>Status:</label>
                                            <span><?php echo ucfirst(htmlspecialchars($row['status'])); ?></span>
                                        </div>
                                        <div class="enquiry-field">
                                            <label>Submitted At:</label>
                                            <span><?php echo htmlspecialchars($row['submitted_at']); ?></span>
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