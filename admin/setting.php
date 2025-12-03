<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

$msg = "";
$success_msg = ""; // Variable for success message
$adminDetails = null;

// Debug: Check the value of $_SESSION['user']
error_log("Session user: " . print_r($_SESSION['user'], true));

if (isset($_POST['submit'])) {
    $new_password = mysqli_real_escape_string($connect, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($connect, $_POST['confirm_password']);
    
    if ($new_password === $confirm_password) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT); // Hash the password
        
        // Determine if session user is an ID or username
        $admin_id = $_SESSION['user'];
        if (is_numeric($admin_id)) {
            $where_clause = "id=$admin_id";
        } else {
            $where_clause = "username='$admin_id'";
        }
        
        $sql = "UPDATE admin_users SET password='$hashed_password' WHERE $where_clause";
        
        if (mysqli_query($connect, $sql)) {
            $success_msg = "Password updated successfully!"; // Set success message
        } else {
            $msg = "Error updating password: " . mysqli_error($connect);
        }
    } else {
        $msg = "Passwords do not match!";
    }
}

// Fetch details for the logged-in admin
$admin_id = $_SESSION['user'];
if (is_numeric($admin_id)) {
    $result = mysqli_query($connect, "SELECT username, email, role, created_at FROM admin_users WHERE id=$admin_id");
} else {
    $result = mysqli_query($connect, "SELECT username, email, role, created_at FROM admin_users WHERE username='$admin_id'");
}
if (mysqli_num_rows($result) > 0) {
    $adminDetails = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Reset Password - Admin</title>
    <meta name="description" content="" />
    <link rel="icon" type="image/x-icon" href="images/gallery/favicon.png" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="assets/vendor/css/pages/page-auth.css" />

    <style>
        :root {
            --primary-color: #4f46e5; /* Indigo */
            --secondary-color: #10b981; /* Emerald */
            --background-color: #f3f4f6; /* Light gray */
            --card-bg: #ffffff;
            --text-color: #1f2937; /* Dark gray */
            --text-muted: #6b7280; /* Gray */
            --border-color: #e5e7eb;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --gradient: linear-gradient(135deg, #4f46e5, #10b981);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background-color: var(--card-bg);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.75rem 1rem;
            height: 60px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1050;
        }

        .navbar .btn {
            cursor: pointer;
            transition: background-color 0.2s, color 0.2s;
        }

        .navbar .btn:hover {
            background-color: rgba(79, 70, 229, 0.1);
            color: var(--primary-color);
        }

        /* Sidebar (from header.php) */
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
            border: none;
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: var(--gradient);
            color: #ffffff;
            border-bottom: none;
            padding: 1.5rem;
            font-weight: 600;
        }

        /* Form */
        .form-label {
            font-weight: 500;
            color: var(--text-color);
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid var(--border-color);
            padding: 0.75rem 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-password-toggle .input-group-text {
            border-left: none;
            background-color: var(--card-bg);
            cursor: pointer;
        }

        .btn-primary {
            background: var(--gradient);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            color: #ffffff;
            font-weight: 500;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #4338ca, #059669);
            transform: translateY(-2px);
        }

        .btn-link {
            color: var(--secondary-color);
            text-decoration: none;
            margin-left: 1rem;
            transition: color 0.2s;
        }

        .btn-link:hover {
            color: #059669;
            text-decoration: underline;
        }

        .alert {
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid transparent;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
            border-color: #f87171;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border-color: #6ee7b7;
        }

        /* Responsive Adjustments */
        @media (max-width: 576px) {
            .navbar {
                padding: 0.5rem 1rem;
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
            .layout-page {
                padding-top: 180px; /* Space between navbar and content on mobile */
            }
            .card-body {
                padding: 1rem;
            }
            .form-control {
                font-size: 0.9rem;
            }
            .form-label {
                font-size: 0.9rem;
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
            .btn-primary, .btn-link {
                display: inline-block;
            }
        }
    </style>

    <script src="assets/vendor/js/helpers.js"></script>
    <script src="assets/js/config.js"></script>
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
                <h4 class="mb-0 ms-3">Reset Password</h4>
            </div>

            <div class="content-wrapper mt-5">
                <div class="container-xxl flex-grow-1 container-p-y py-4">
                    <div class="card">
                        <div class="card-header">
                            Reset Password
                        </div>
                        <div class="card-body">
                            <?php if ($msg != "") { echo '<div class="alert alert-danger">' . $msg . '</div>'; } ?>
                            <?php if ($success_msg != "") { echo '<div class="alert alert-success">' . $success_msg . '</div>'; } ?>
                            <form action="" method="post">
                                <div class="mb-3 mt-3">
                                    <label for="new_password" class="form-label">New Password</label>
                                    <input type="password" name="new_password" placeholder="New Password" class="form-control form-control-lg" required>
                                </div>
                                <div class="mb-3 form-password-toggle">
                                    <div class="d-flex justify-content-between">
                                        <label class="form-label" for="confirm_password">Confirm Password</label>
                                    </div>
                                    <div class="input-group input-group-merge">
                                        <input type="password" name="confirm_password" placeholder="Confirm Password" class="form-control form-control-lg" required>
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                                    <a href="index.php" class="btn btn-link">Cancel</a>
                                </div>
                            </form>
                            <hr class="my-4">
                            <?php if ($adminDetails) { ?>
                                <h4 class="mt-4">Admin Details</h4>
                                <p><strong>Role:</strong> <?php echo $adminDetails['role']; ?></p>
                                <p><strong>Created At:</strong> <?php echo $adminDetails['created_at']; ?></p>
                            <?php } ?>
                        </div>
                    </div>
                </div>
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
<script async defer src="https://buttons.github.io/buttons.js"></script>

<script>
    // Toggle password visibility
    document.querySelectorAll('.form-password-toggle .input-group-text').forEach(item => {
        item.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bx-hide');
                icon.classList.add('bx-show');
            } else {
                input.type = 'password';
                icon.classList.remove('bx-show');
                icon.classList.add('bx-hide');
            }
        });
    });

    // Menu toggle function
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