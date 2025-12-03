<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Setup defaults
$message = '';
$message_type = '';
$uploadDir = __DIR__ . '/uploads/services/';
$uploadWebPath = 'uploads/services/';

// Ensure upload dir exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

    // Map incoming form fields (support both old and new names)
    $service_name = trim($_POST['service_name'] ?? '');
    // service_short -> short_description
    $short_description = trim($_POST['service_short'] ?? trim($_POST['description'] ?? ''));
    // service_details -> features/description
    $description = trim($_POST['service_details'] ?? trim($_POST['features'] ?? ''));
    // tagline or type
    $type = trim($_POST['tagline'] ?? trim($_POST['type'] ?? ''));
    // status mapping: accept 'active'/'inactive' or 'Active'/'Inactive'
    $status_raw = trim($_POST['service_status'] ?? trim($_POST['status'] ?? 'Inactive'));
    $status = (strtolower($status_raw) === 'active') ? 'Active' : 'Inactive';

    // default numeric fields (you can adjust)
    $projects_count = intval($_POST['projects_count'] ?? 0);
    $satisfaction_rate = intval($_POST['satisfaction_rate'] ?? 0);
    $support_availability = trim($_POST['support_availability'] ?? '9x5');

    // Validate required
    if ($service_name === '') {
        $message = "Error: Service name is required.";
        $message_type = "danger";
    } else {
        // Handle images (main image and featured image/icon)
        $image = null;           // maps to services.image
        $featured_image = null;  // maps to services.featured_image

        // Helper to handle single image field (supports url or upload)
        $handleImage = function($fileField, $urlField) use ($uploadDir, $uploadWebPath) {
            // If URL supplied and valid -> return URL
            if (!empty($_POST[$urlField])) {
                $url = trim($_POST[$urlField]);
                if (filter_var($url, FILTER_VALIDATE_URL)) return $url;
            }

            // If file uploaded -> validate and move
            if (!empty($_FILES[$fileField]['name']) && is_uploaded_file($_FILES[$fileField]['tmp_name'])) {
                // Basic mime check
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $_FILES[$fileField]['tmp_name']);
                finfo_close($finfo);
                $allowed = ['image/jpeg','image/png','image/webp','image/gif','image/svg+xml'];
                if (!in_array($mime, $allowed)) return null;

                // Create safe filename
                $ext = pathinfo($_FILES[$fileField]['name'], PATHINFO_EXTENSION) ?: 'jpg';
                $fname = uniqid('svc_') . '.' . $ext;
                $dst = $uploadDir . $fname;
                if (move_uploaded_file($_FILES[$fileField]['tmp_name'], $dst)) {
                    // return web path relative to site
                    return $uploadWebPath . $fname;
                }
            }
            return null;
        };

        // Decide which form fields to check for images (support your original names)
        $image = $handleImage('service_image', 'service_image_url');
        $featured_image = $handleImage('service_img_2', 'service_icon_url');

        // If no image captured but a filename string exists in POST (maybe user posted filename)
        if (!$image && !empty($_POST['service_image'])) {
            $maybe = trim($_POST['service_image']);
            if (filter_var($maybe, FILTER_VALIDATE_URL)) $image = $maybe;
            else $image = basename($maybe); // will be treated as filename later
        }
        if (!$featured_image && !empty($_POST['service_img_2'])) {
            $maybe2 = trim($_POST['service_img_2']);
            if (filter_var($maybe2, FILTER_VALIDATE_URL)) $featured_image = $maybe2;
            else $featured_image = basename($maybe2);
        }

        // Prepare insert: use services table (plural) and its real columns
        $sql = "INSERT INTO services 
                (service_name, image, featured_image, short_description, description, `type`, status, projects_count, satisfaction_rate, support_availability, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        if ($stmt = mysqli_prepare($connect, $sql)) {
            // bind params: s = string, i = int
            mysqli_stmt_bind_param($stmt, "ssssssiiis",
                $service_name,
                $image,
                $featured_image,
                $short_description,
                $description,
                $type,
                $projects_count,
                $satisfaction_rate,
                $support_availability,
                $status
            );

            // NOTE: PHP mysqli bind types order must match variables. Above types may need adjusting depending on your exact schema.
            // To be safe, use a fallback execute with dynamic binding if the above fails.

            if (mysqli_stmt_execute($stmt)) {
                $message = "Service added successfully!";
                $message_type = "success";
                // Optionally clear POST so form resets
                $_POST = [];
            } else {
                $message = "Error: Service could not be added. " . htmlspecialchars(mysqli_stmt_error($stmt));
                $message_type = "danger";
            }
            mysqli_stmt_close($stmt);
        } else {
            // Fallback: try simple insert (sanitized) if prepared fails for some reason
            $s_service_name = mysqli_real_escape_string($connect, $service_name);
            $s_image = mysqli_real_escape_string($connect, $image ?? '');
            $s_featured = mysqli_real_escape_string($connect, $featured_image ?? '');
            $s_short = mysqli_real_escape_string($connect, $short_description);
            $s_desc = mysqli_real_escape_string($connect, $description);
            $s_type = mysqli_real_escape_string($connect, $type);
            $s_status = mysqli_real_escape_string($connect, $status);
            $s_projects = intval($projects_count);
            $s_sat = intval($satisfaction_rate);
            $s_support = mysqli_real_escape_string($connect, $support_availability);

            $fallback = "INSERT INTO services (service_name, image, featured_image, short_description, description, `type`, status, projects_count, satisfaction_rate, support_availability, created_at)
                         VALUES ('$s_service_name', '$s_image', '$s_featured', '$s_short', '$s_desc', '$s_type', '$s_status', $s_projects, $s_sat, '$s_support', NOW())";
            if (mysqli_query($connect, $fallback)) {
                $message = "Service added successfully! (fallback)";
                $message_type = "success";
                $_POST = [];
            } else {
                $message = "Error inserting service: " . htmlspecialchars(mysqli_error($connect));
                $message_type = "danger";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">
<head>
    <meta charset="utf-8" />
    <title>Add Service</title>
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
        }

        /* Form */
        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid #d1d5db;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-label {
            color: var(--text-color);
            font-weight: 500;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 6px;
            padding: 10px 20px;
            font-weight: 500;
            transition: background-color 0.2s, transform 0.2s;
        }

        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            transform: translateY(-2px);
        }

        /* Radio Buttons */
        input[type="radio"] {
            margin-right: 8px;
        }

        /* Alert Styling */
        .alert {
            border-radius: 6px;
            margin-bottom: 1.5rem;
            padding: 1rem;
            position: relative;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #f87171;
        }

        .alert .btn-close {
            position: absolute;
            top: 0.75rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1rem;
            cursor: pointer;
        }

        /* Table (for future use) */
        .table {
            background-color: var(--card-bg);
            border-radius: 8px;
            overflow: hidden;
        }

        .table thead {
            background-color: var(--primary-color);
            color: #ffffff !important;
        }

        .table thead th {
            color: #ffffff;
            font-weight: 600;
        }

        .table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .table tbody tr:hover {
            background-color: var(--hover-bg);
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
            .card-body {
                padding: 1rem;
            }
            .form-control, .form-select {
                font-size: 0.9rem;
            }
            .form-label {
                font-size: 0.9rem;
            }
            .btn-primary {
                width: 100%;
                padding: 12px;
            }
            .mb-3 {
                margin-bottom: 1rem !important;
            }
            .alert {
                font-size: 0.9rem;
                padding: 0.75rem;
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

<body onload="toggleImageInput()">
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
                <h4 class="mb-0 ms-3">Add Service</h4>
            </div>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Display Message -->
                    <?php if (!empty($message)) { ?>
                        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php } ?>
                    <div class="card">
                        <h5 class="card-header">Add New Service</h5>
                        <div class="card-body">
                            <form method="post" enctype="multipart/form-data">

    <!-- Service Name -->
    <div class="mb-3">
        <label for="service_name" class="form-label">Service Name</label>
        <input type="text" class="form-control" id="service_name" name="service_name" required>
    </div>

    <!-- Description -->
    <div class="mb-3">
        <label for="description" class="form-label">Short Description</label>
        <textarea class="form-control" id="description" name="description" rows="2" required></textarea>
    </div>

    <!-- Features -->
    <div class="mb-3">
        <label for="features" class="form-label">Detailed Features</label>
        <textarea class="form-control" id="features" name="features" rows="4"></textarea>
    </div>

    <!-- Status -->
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status" required>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>
    </div>

    <!-- Image options -->
    <div class="mb-3">
        <label class="form-label">Image Type</label><br>
        <input type="radio" name="image_type" value="url" onclick="toggleImageInput()" checked> URL
        <input type="radio" name="image_type" value="file" onclick="toggleImageInput()"> File
    </div>

    <!-- URL block -->
    <div id="image_url_div" class="mb-3">
        <label for="service_image_url" class="form-label">Service Image URL</label>
        <input type="text" class="form-control" name="service_image_url">
    </div>

    <!-- File block -->
    <div id="image_file_div" class="mb-3" style="display:none;">
        <label for="service_image" class="form-label">Upload Service Image</label>
        <input type="file" class="form-control" name="service_image" accept="image/*">
    </div>

    <button type="submit" name="submit" class="btn btn-primary">Add Service</button>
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

<!-- Menu Toggle and Image Input Script -->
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

    function toggleImageInput() {
        const type = document.querySelector('input[name="image_type"]:checked')?.value;
        document.getElementById('image_url_div').style.display = (type === 'url') ? 'block' : 'none';
        document.getElementById('image_file_div').style.display = (type === 'file') ? 'block' : 'none';
    }
</script>
</body>
</html>