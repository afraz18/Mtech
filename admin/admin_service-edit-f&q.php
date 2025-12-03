<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Initialize variables
$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$qna_data = [
    'ID' => '',
    'service_id' => '',
    'question' => '',
    'answer' => ''
];
$error = $success = '';

// Fetch FAQ data
if (!empty($id)) {
    $id_escaped = mysqli_real_escape_string($connect, $id);
    $query = mysqli_query($connect, "SELECT * FROM service_qna WHERE ID = '$id_escaped'");
    if ($row = mysqli_fetch_assoc($query)) {
        $qna_data = [
            'ID' => $row['ID'],
            'service_id' => $row['service_id'],
            'question' => $row['question'],
            'answer' => $row['answer']
        ];
    } else {
        $error = "FAQ not found.";
    }
} else {
    $error = "Invalid FAQ ID.";
}

// Fetch services for dropdown
$services = [];
$service_query = mysqli_query($connect, "SELECT service_id, service_name FROM service ORDER BY service_name");
while ($row = mysqli_fetch_assoc($service_query)) {
    $services[] = $row;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qna_data['service_id'] = trim($_POST['service_id'] ?? '');
    $qna_data['question'] = trim($_POST['question'] ?? '');
    $qna_data['answer'] = trim($_POST['answer'] ?? '');

    // Validate inputs
    if (empty($qna_data['service_id'])) {
        $error = "Service is required.";
    } elseif (empty($qna_data['question'])) {
        $error = "Question is required.";
    } elseif (empty($qna_data['answer'])) {
        $error = "Answer is required.";
    } else {
        $service_id = mysqli_real_escape_string($connect, $qna_data['service_id']);
        $question = mysqli_real_escape_string($connect, $qna_data['question']);
        $answer = mysqli_real_escape_string($connect, $qna_data['answer']);
        $id_escaped = mysqli_real_escape_string($connect, $qna_data['ID']);

        $update_query = "UPDATE service_qna SET 
            service_id = '$service_id',
            question = '$question',
            answer = '$answer'
            WHERE ID = '$id_escaped'";
            
        if (mysqli_query($connect, $update_query)) {
            $success = "Updated successfully";
            // Refresh FAQ data
            $query = mysqli_query($connect, "SELECT * FROM service_qna WHERE ID = '$id_escaped'");
            if ($row = mysqli_fetch_assoc($query)) {
                $qna_data = [
                    'ID' => $row['ID'],
                    'service_id' => $row['service_id'],
                    'question' => $row['question'],
                    'answer' => $row['answer']
                ];
            }
        } else {
            $error = "Failed to update FAQ.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">
<head>
    <meta charset="utf-8" />
    <title>Edit Service F&Q</title>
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
                <h4 class="mb-0 ms-3">Edit Service F&Q</h4>
            </div>

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="card">
                        <h5 class="card-header">Edit Service F&Q</h5>
                        <div class="card-body">
                            <?php if (!empty($error)) { ?>
                                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                            <?php } ?>
                            <?php if (!empty($success)) { ?>
                                <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                            <?php } ?>
                            <?php if (!empty($id) && (empty($error) || !empty($success))) { ?>
                                <form method="POST" class="form-container">
                                    <div class="form-group">
                                        <label for="service_id">Service</label>
                                        <select class="form-select" id="service_id" name="service_id" required>
                                            <option value="" disabled>Select a service</option>
                                            <?php foreach ($services as $service) { ?>
                                                <option value="<?php echo htmlspecialchars($service['service_id']); ?>" <?php echo $qna_data['service_id'] === $service['service_id'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($service['service_name']); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="question">Question</label>
                                        <input type="text" class="form-control" id="question" name="question" value="<?php echo htmlspecialchars($qna_data['question']); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="answer">Answer</label>
                                        <textarea class="form-textarea" id="answer" name="answer" style="min-height: 150px;"><?php echo htmlspecialchars($qna_data['answer']); ?></textarea>
                                    </div>
                                    <div class="form-group text-center">
                                        <button type="submit" class="btn btn-save">Save Changes</button>
                                        <a href="admin_servicef&q.php" class="btn btn-cancel">Cancel</a>
                                    </div>
                                </form>
                            <?php } else { ?>
                                <div class="error-message">Unable to load FAQ data.</div>
                                <div class="text-center">
                                    <a href="admin_servicef&q.php" class="btn btn-cancel">Back to FAQs</a>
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
                            <a href="https://mohphrettecchnologies.com" target="_blank">Mohphret Technologies</a>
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