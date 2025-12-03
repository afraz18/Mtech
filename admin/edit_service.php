<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Initialize variables
$service_id = isset($_GET['id']) ? trim($_GET['id']) : '';
$service_data = [
    'service_id' => '',
    'service_name' => '',
    'tagline' => '',
    'service_short' => '',
    'service_details' => '',
    'service_image' => '',
    'service_img_2' => '',
    'service_status' => ''
];
$error = $success = '';

// Fetch service data
if (!empty($service_id)) {
    $service_id_escaped = mysqli_real_escape_string($connect, $service_id);
    $query = mysqli_query($connect, "SELECT * FROM service WHERE service_id = '$service_id_escaped'");
    if ($row = mysqli_fetch_assoc($query)) {
        $service_data = [
            'service_id' => $row['service_id'],
            'service_name' => $row['service_name'],
            'tagline' => $row['tagline'],
            'service_short' => $row['service_short'],
            'service_details' => $row['service_details'],
            'service_image' => $row['service_image'],
            'service_img_2' => $row['service_img_2'],
            'service_status' => $row['service_status']
        ];
    } else {
        $error = "Service not found.";
    }
} else {
    $error = "Invalid service ID.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_data['service_name'] = trim($_POST['service_name'] ?? '');
    $service_data['tagline'] = trim($_POST['tagline'] ?? '');
    $service_data['service_short'] = trim($_POST['service_short'] ?? '');
    $service_data['service_details'] = trim($_POST['service_details'] ?? '');
    $service_data['service_status'] = $_POST['service_status'] ?? 'inactive';
    $uploadDir = 'images/services/';
    $new_image = $service_data['service_image'];
    $new_image_2 = $service_data['service_img_2'];

    // Validate inputs
    if (empty($service_data['service_name'])) {
        $error = "Service name is required.";
    } elseif (!in_array($service_data['service_status'], ['active', 'inactive'])) {
        $error = "Invalid status.";
    } else {
        // Handle service_image
        if (!empty($_FILES['service_image']['name'])) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $file_type = mime_content_type($_FILES['service_image']['tmp_name']);
            $file_size = $_FILES['service_image']['size'];
            if (!in_array($file_type, $allowed_types)) {
                $error = "Service image must be JPG, PNG, or GIF.";
            } elseif ($file_size > 5 * 1024 * 1024) { // 5MB limit
                $error = "Service image size exceeds 5MB.";
            } else {
                $image_name = time() . '_service_' . basename($_FILES['service_image']['name']);
                $upload_path = $uploadDir . $image_name;
                if (move_uploaded_file($_FILES['service_image']['tmp_name'], $upload_path)) {
                    $new_image = $image_name;
                } else {
                    $error = "Failed to upload service image.";
                }
            }
        } elseif (!empty($_POST['image_url'])) {
            $new_image = filter_var($_POST['image_url'], FILTER_VALIDATE_URL) ? $_POST['image_url'] : $new_image;
        }

        // Handle service_img_2
        if (!empty($_FILES['service_img_2']['name'])) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $file_type = mime_content_type($_FILES['service_img_2']['tmp_name']);
            $file_size = $_FILES['service_img_2']['size'];
            if (!in_array($file_type, $allowed_types)) {
                $error = "Second image must be JPG, PNG, or GIF.";
            } elseif ($file_size > 5 * 1024 * 1024) { // 5MB limit
                $error = "Second image size exceeds 5MB.";
            } else {
                $image_name_2 = time() . '_service2_' . basename($_FILES['service_img_2']['name']);
                $upload_path_2 = $uploadDir . $image_name_2;
                if (move_uploaded_file($_FILES['service_img_2']['tmp_name'], $upload_path_2)) {
                    $new_image_2 = $image_name_2;
                } else {
                    $error = "Failed to upload second image.";
                }
            }
        } elseif (!empty($_POST['image_url_2'])) {
            $new_image_2 = filter_var($_POST['image_url_2'], FILTER_VALIDATE_URL) ? $_POST['image_url_2'] : $new_image_2;
        }

        // Update database if no errors
        if (empty($error)) {
            $service_name = mysqli_real_escape_string($connect, $service_data['service_name']);
            $tagline = mysqli_real_escape_string($connect, $service_data['tagline']);
            $service_short = mysqli_real_escape_string($connect, $service_data['service_short']);
            $service_details = mysqli_real_escape_string($connect, $service_data['service_details']);
            $new_image = mysqli_real_escape_string($connect, $new_image);
            $new_image_2 = mysqli_real_escape_string($connect, $new_image_2);
            $service_status = mysqli_real_escape_string($connect, $service_data['service_status']);
            $service_id_escaped = mysqli_real_escape_string($connect, $service_data['service_id']);

            $update_query = "UPDATE service SET 
                service_name = '$service_name',
                tagline = '$tagline',
                service_short = '$service_short',
                service_details = '$service_details',
                service_image = '$new_image',
                service_img_2 = '$new_image_2',
                service_status = '$service_status'
                WHERE service_id = '$service_id_escaped'";
                
            if (mysqli_query($connect, $update_query)) {
                $success = "Updated successfully";
                // Refresh service data
                $query = mysqli_query($connect, "SELECT * FROM service WHERE service_id = '$service_id_escaped'");
                if ($row = mysqli_fetch_assoc($query)) {
                    $service_data = [
                        'service_id' => $row['service_id'],
                        'service_name' => $row['service_name'],
                        'tagline' => $row['tagline'],
                        'service_short' => $row['service_short'],
                        'service_details' => $row['service_details'],
                        'service_image' => $row['service_image'],
                        'service_img_2' => $row['service_img_2'],
                        'service_status' => $row['service_status']
                    ];
                }
            } else {
                $error = "Failed to update service.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">
<head>
    <meta charset="utf-8" />
    <title>Edit Service</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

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

        .form-control, .form-control[readonly] {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-control[readonly] {
            background-color: #f3f4f6;
            cursor: not-allowed;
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

        .image-preview {
            display: flex;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .image-preview img {
            max-width: 100px;
            height: auto;
            border-radius: 4px;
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
        }

        .btn-cancel {
            background-color: #ef4444;
            color: #ffffff;
            border: none;
        }

        .btn-cancel:hover {
            background-color: #dc2626;
            transform: translateY(-2px);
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
            .form-control, .form-select, .form-textarea {
                font-size: 0.85rem;
                padding: 0.5rem;
            }
            .btn-save, .btn-cancel {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
                width: 100%;
                margin: 0.5rem 0;
            }
            .image-preview img {
                max-width: 80px;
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
                <h4 class="mb-0 ms-3">Edit Service</h4>
            </div>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="card">
                        <h5 class="card-header">Edit Service</h5>
                        <div class="card-body">
                            <?php if (!empty($error)) { ?>
                                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                            <?php } ?>
                            <?php if (!empty($success)) { ?>
                                <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                            <?php } ?>
                            <?php if (!empty($service_id) && (empty($error) || !empty($success))) { ?>
                                <form method="POST" enctype="multipart/form-data" class="form-container">
                                    <div class="form-group">
                                        <label for="service_id">Service ID</label>
                                        <input type="text" class="form-control" id="service_id" name="service_id" value="<?php echo htmlspecialchars($service_data['service_id']); ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="service_name">Service Name</label>
                                        <input type="text" class="form-control" id="service_name" name="service_name" value="<?php echo htmlspecialchars($service_data['service_name']); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="tagline">Tagline</label>
                                        <input type="text" class="form-control" id="tagline" name="tagline" value="<?php echo htmlspecialchars($service_data['tagline']); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="service_short">Short Description</label>
                                        <textarea class="form-textarea" id="service_short" name="service_short"><?php echo htmlspecialchars($service_data['service_short']); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="service_details">Detailed Description</label>
                                        <textarea class="form-textarea" id="service_details" name="service_details" style="min-height: 150px;"><?php echo htmlspecialchars($service_data['service_details']); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="service_image">Current Primary Image</label>
                                        <div class="image-preview">
                                            <?php if (!empty($service_data['service_image'])) { ?>
                                                <?php
                                                $imagePath = filter_var($service_data['service_image'], FILTER_VALIDATE_URL) ? $service_data['service_image'] : 'images/services/' . $service_data['service_image'];
                                                ?>
                                                <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="Primary Image">
                                            <?php } else { ?>
                                                <span>No Image</span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="service_image">Upload New Primary Image (optional)</label>
                                        <input type="file" class="form-control" id="service_image" name="service_image" accept="image/jpeg,image/png,image/gif">
                                    </div>
                                    <div class="form-group">
                                        <label for="image_url">Or Enter Primary Image URL (optional)</label>
                                        <input type="url" class="form-control" id="image_url" name="image_url" placeholder="https://example.com/image.jpg">
                                    </div>
                                    <div class="form-group">
                                        <label for="service_img_2">Current Secondary Image</label>
                                        <div class="image-preview">
                                            <?php if (!empty($service_data['service_img_2'])) { ?>
                                                <?php
                                                $imagePath2 = filter_var($service_data['service_img_2'], FILTER_VALIDATE_URL) ? $service_data['service_img_2'] : 'images/services/' . $service_data['service_img_2'];
                                                ?>
                                                <img src="<?php echo htmlspecialchars($imagePath2); ?>" alt="Secondary Image">
                                            <?php } else { ?>
                                                <span>No Image</span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="service_img_2">Upload New Secondary Image (optional)</label>
                                        <input type="file" class="form-control" id="service_img_2" name="service_img_2" accept="image/jpeg,image/png,image/gif">
                                    </div>
                                    <div class="form-group">
                                        <label for="image_url_2">Or Enter Secondary Image URL (optional)</label>
                                        <input type="url" class="form-control" id="image_url_2" name="image_url_2" placeholder="https://example.com/image2.jpg">
                                    </div>
                                    <div class="form-group">
                                        <label for="service_status">Status</label>
                                        <select class="form-select" id="service_status" name="service_status" required>
                                            <option value="active" <?php echo $service_data['service_status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                            <option value="inactive" <?php echo $service_data['service_status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </div>
                                    <div class="form-group text-center">
                                        <button type="submit" class="btn btn-save">Save Changes</button>
                                        <a href="admin_view_service.php" class="btn btn-cancel">Cancel</a>
                                    </div>
                                </form>
                            <?php } else { ?>
                                <div class="error-message">Unable to load service data.</div>
                                <div class="text-center">
                                    <a href="admin_view_service.php" class="btn btn-cancel">Back to Services</a>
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