<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Initialize variables
$service_id = $service_fact = '';
$error = $success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $service_id = trim($_POST['service_id'] ?? '');
    $service_fact = trim($_POST['service_fact'] ?? '');

    // Validate inputs
    if (empty($service_id)) {
        $error = "Please select a service.";
    } elseif (empty($service_fact)) {
        $error = "Service fact is required.";
    } else {
        // Sanitize inputs
        $service_id = mysqli_real_escape_string($connect, $service_id);
        $service_fact = mysqli_real_escape_string($connect, $service_fact);

        // Check if service_id exists in service table
        $check_service = mysqli_query($connect, "SELECT service_id FROM service WHERE service_id = '$service_id'");
        if (mysqli_num_rows($check_service) == 0) {
            $error = "Invalid service selected.";
        } else {
            // Insert into service_facts
            $query = "INSERT INTO service_facts (service_id, service_fact) VALUES ('$service_id', '$service_fact')";
            if (mysqli_query($connect, $query)) {
                $success = "Service Fact added successfully!";
                $service_id = $service_fact = ''; // Clear form
            } else {
                $error = "Error: " . mysqli_error($connect);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">
<head>
    <meta charset="utf-8" />
    <title>Add Service Fact</title>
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
            --error-color: #ef4444;
            --success-color: #10b981;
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

        /* Card */
        .card {
            background-color: var(--card-bg);
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            animation: fadeIn 0.5s ease-in;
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

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Form */
        .form-container {
            max-width: 700px;
            margin: 0 auto;
            padding: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
            color: var(--text-color);
        }

        .form-select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 0.9rem;
            min-height: 100px;
            resize: vertical;
        }

        .form-textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        /* Buttons */
        .btn-save, .btn-cancel {
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: background-color 0.2s, transform 0.2s;
            display: inline-block;
            margin: 0 0.5rem;
        }

        .btn-save {
            background-color: var(--secondary-color);
            color: #ffffff;
            border: none;
        }

        .btn-save:hover {
            background-color: #059669;
            transform: translateY(-2px);
            color:white;
        }

        .btn-cancel {
            background-color: #ef4444;
            color: #ffffff;
            border: none;
        }

        .btn-cancel:hover {
            background-color: #dc2626;
            transform: translateY(-2px);
            color:white;
        }

        /* Messages */
        .error-message {
            color: var(--error-color);
            font-size: 0.85rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        .success-message {
            color: var(--success-color);
            font-size: 0.85rem;
            margin-bottom: 1rem;
            text-align: center;
            animation: fadeIn 0.5s ease-in;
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
            .form-container {
                padding: 0.5rem;
            }
            .form-group label {
                font-size: 0.85rem;
            }
            .form-select, .form-textarea {
                font-size: 0.85rem;
                padding: 0.5rem;
            }
            .btn-save, .btn-cancel {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
                width: 100%;
                margin: 0.5rem 0;
            }
            .card-body {
                padding: 1rem;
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
                <h4 class="mb-0 ms-3">Add Service Fact</h4>
            </div>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="card">
                        <h5 class="card-header">Add Service Fact</h5>
                        <div class="card-body">
                            <?php if (!empty($error)) { ?>
                                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                            <?php } ?>
                            <?php if (!empty($success)) { ?>
                                <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                            <?php } ?>
                            <form method="post" class="form-container">
                                <div class="form-group">
                                    <label for="service_id">Select Service</label>
                                    <select name="service_id" id="service_id" class="form-select" required>
                                        <option value="">-- Select --</option>
                                        <?php
                                        $result = mysqli_query($connect, "SELECT service_id, service_name FROM service ORDER BY service_name");
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $selected = ($service_id === $row['service_id']) ? 'selected' : '';
                                            echo "<option value='" . htmlspecialchars($row['service_id']) . "' $selected>" . htmlspecialchars($row['service_name']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="service_fact">Service Fact</label>
                                    <textarea class="form-textarea" id="service_fact" name="service_fact" rows="4" required><?php echo htmlspecialchars($service_fact); ?></textarea>
                                </div>
                                <div class="form-group text-center">
                                    <button type="submit" name="submit" class="btn btn-save">Add Fact</button>
                                    <a href="index.php" class="btn btn-cancel">Cancel</a>
                                </div>
                            </form>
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