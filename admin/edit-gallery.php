<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Edit Gallery</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/logo.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>

    <!-- Template customizer & Theme config -->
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
            font-family: 'Public Sans', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            overflow-x: hidden;
            margin: 0;
            padding-top: 60px; /* Space for fixed navbar on mobile */
        }

        /* Navbar */
        .layout-navbar {
            background-color: var(--card-bg);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: background-color 0.2s;
        }

        .layout-menu-toggle .nav-link {
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .layout-menu-toggle .nav-link:hover {
            background-color: var(--hover-bg);
        }

        @media (max-width: 576px) {
            .layout-navbar {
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
            .layout-navbar h4 {
                font-size: 1rem;
                font-weight: 600;
                color: var(--primary-color);
            }
            .layout-menu-toggle .bx {
                font-size: 1.5rem;
                color: var(--secondary-color);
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

        /* Desktop Form */
        .form-label {
            font-weight: 500;
            color: var(--text-color);
        }

        .form-control {
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #4338ca;
            transform: translateY(-2px);
        }

        /* Modern Mobile Card Layout */
        .edit-card {
            display: none; /* Hidden by default, shown on mobile */
            background-color: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .edit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .edit-card .edit-field {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.2rem;
            font-size: 1rem;
            line-height: 1.5;
        }

        .edit-card .edit-field label {
            font-weight: 600;
            color: var(--text-muted);
            min-width: 120px;
            text-align: left;
            white-space: nowrap;
        }

        .edit-card .edit-image {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1.2rem;
            padding: 0.75rem;
            background-color: #f9fafb;
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .edit-card .edit-image:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .edit-card img {
            max-width: 140px;
            height: auto;
            border-radius: 8px;
            object-fit: cover;
            cursor: pointer;
        }

        .edit-card .form-control {
            flex: 1;
            border-radius: 6px;
            padding: 0.5rem;
            max-width: 60%;
        }

        .edit-card select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%236b7280' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.5rem center;
            background-size: 12px;
            padding-right: 2rem;
        }

        .edit-card .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            gap: 1rem;
            margin-top: 1.5rem;
            width: 100%;
        }

        /* Buttons */
        .btn-update {
            background-color: var(--primary-color);
            color: #ffffff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            width: 100%;
            max-width: 200px;
            text-align: center;
        }

        .btn-update:hover {
            background-color: #4338ca;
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

        /* Overlay */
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
            .card-body > form {
                display: none; /* Hide desktop form on mobile */
            }
            .edit-card {
                display: block; /* Show mobile card on mobile */
            }
            .edit-card .edit-field {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .edit-card .edit-field label {
                min-width: 100px;
                margin-right: 1rem;
            }
            .edit-card img {
                max-width: 140px;
            }
            .edit-card .form-control, .edit-card select.form-control {
                width: 60%;
                padding: 0.5rem;
            }
            .edit-card .action-buttons {
                flex-direction: column;
                width: 100%;
            }
            .btn-update {
                width: 100%;
                padding: 0.75rem 1.5rem;
                font-size: 1rem;
                max-width: 200px;
            }
        }

        @media (max-width: 360px) {
            .edit-card img {
                max-width: 110px;
            }
            .edit-card .edit-field label {
                min-width: 80px;
            }
            .edit-card .form-control, .edit-card select.form-control {
                width: 50%;
                font-size: 0.9rem;
            }
            .btn-update {
                font-size: 0.9rem;
                padding: 0.6rem 1.2rem;
                max-width: 180px;
            }
        }

        @media (min-width: 577px) {
            .edit-card {
                display: none; /* Hide mobile card on desktop */
            }
            .card-body > form {
                display: block; /* Show desktop form on desktop */
            }
        }
    </style>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        <?php include('header.php'); ?>        
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
            <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
                <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                  <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)" onclick="toggleMenu()">
                    <i class="bx bx-menu bx-sm"></i>
                  </a>
                </div>

                <!-- Search -->
                <div class="navbar-nav align-items-center">
                  <h4 class="card-header fw-bold"><span class="text-muted fw-light">Pages /</span> Edit Gallery</h4>
                </div>
                <!-- /Search -->
            </nav>
            <!-- Content wrapper -->
            <div class="content-wrapper">
                <!-- Content -->
                <div class="container-xxl flex-grow-1 container-p-y">
                    <!-- Edit Form -->
                    <div class="card">
                        <h5 class="card-header">Edit Image Details</h5>
                        <div class="card-body">
                            <?php
                            include 'config.php';
                            if (isset($_GET['id'])) {
                                $id = intval($_GET['id']);
                                $sql = "SELECT * FROM gallery WHERE ID = $id";
                                $result = mysqli_query($connect, $sql);
                                if ($result && mysqli_num_rows($result) > 0) {
                                    $row = mysqli_fetch_assoc($result);
                                } else {
                                    echo "<p>Image not found.</p>";
                                    exit;
                                }
                            } else {
                                echo "<p>No ID specified.</p>";
                                exit;
                            }
                            ?>

                            <form action="update-gallery.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?php echo $row['ID']; ?>">

                                <div class="mb-3">
                                    <label for="image" class="form-label">Current Image</label><br>
                                    <img src="./images/gallery/<?php echo htmlspecialchars($row['Image']); ?>" alt="<?php echo htmlspecialchars($row['Image_Name']); ?>" style="width: 100px; height: 80px;">
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Change Image</label>
                                    <input type="file" class="form-control" id="image" name="image">
                                </div>

                                <div class="mb-3">
                                    <label for="image_name" class="form-label">Image Name</label>
                                    <input type="text" class="form-control" id="image_name" name="image_name" value="<?php echo htmlspecialchars($row['Image_Name']); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="category" class="form-label">Category</label>
                                    <select class="form-control" id="category" name="category" required>
                                        <option value="Breakfast" <?php echo ($row['Category'] == 'Breakfast') ? 'selected' : ''; ?>>Breakfast</option>
                                        <option value="Lunch" <?php echo ($row['Category'] == 'Lunch') ? 'selected' : ''; ?>>Lunch</option>
                                        <option value="Dinner" <?php echo ($row['Category'] == 'Dinner') ? 'selected' : ''; ?>>Dinner</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="active" <?php echo ($row['Status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo ($row['Status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>

                            <!-- Modern Mobile Card Layout -->
                            <div class="edit-card">
                                <form action="update-gallery.php" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?php echo $row['ID']; ?>">

                                    <div class="edit-field">
                                        <label>Current Image:</label>
                                        <div class="edit-image">
                                            <img src="./images/gallery/<?php echo htmlspecialchars($row['Image']); ?>" alt="<?php echo htmlspecialchars($row['Image_Name']); ?>">
                                        </div>
                                    </div>

                                    <div class="edit-field">
                                        <label>Change Image:</label>
                                        <input type="file" class="form-control" name="image" id="image">
                                    </div>

                                    <div class="edit-field">
                                        <label>Image Name:</label>
                                        <input type="text" class="form-control" name="image_name" value="<?php echo htmlspecialchars($row['Image_Name']); ?>" required>
                                    </div>

                                    <div class="edit-field">
                                        <label>Category:</label>
                                        <select class="form-control" name="category" required>
                                            <option value="Breakfast" <?php echo ($row['Category'] == 'Breakfast') ? 'selected' : ''; ?>>Breakfast</option>
                                            <option value="Lunch" <?php echo ($row['Category'] == 'Lunch') ? 'selected' : ''; ?>>Lunch</option>
                                            <option value="Dinner" <?php echo ($row['Category'] == 'Dinner') ? 'selected' : ''; ?>>Dinner</option>
                                        </select>
                                    </div>

                                    <div class="edit-field">
                                        <label>Status:</label>
                                        <select class="form-control" name="status" required>
                                            <option value="active" <?php echo ($row['Status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                            <option value="inactive" <?php echo ($row['Status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </div>

                                    <div class="action-buttons">
                                        <button type="submit" class="btn-update">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!--/ Edit Form -->
                </div>
                <!-- / Content -->

                <!-- Footer -->
                <footer class="content-footer footer bg-footer-theme">
                  <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                    <div class="mb-2 mb-md-0">
                       Copyright ©
                      <script>
                        document.write(new Date().getFullYear());
                      </script>
                      ,  Design & Developed By
                      <a target="_blank" href="https://mohphrettechnologies.com">Mohphret Technologies</a>
                      All rights reserved.
                    </div>
                  </div>
                </footer>
                <!-- / Footer -->

                <div class="content-backdrop fade"></div>
            </div>
            <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle" onclick="toggleMenu()"></div>
    </div>

    <!-- Core JS -->
    <script src="assets/vendor/libs/jquery/jquery.js"></script>
    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="assets/vendor/js/menu.js"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>

    <!-- Place this tag in your head or just before your close body tag -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('layout-menu');
            const overlay = document.querySelector('.layout-overlay');
            const toggleIcon = document.querySelector('.layout-menu-toggle .bx');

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
    </script>
</body>
</html>