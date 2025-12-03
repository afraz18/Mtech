<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Flash messages via session
if (!isset($_SESSION['flash'])) $_SESSION['flash'] = ['success' => '', 'error' => ''];

// Handle deletion (use prepared statement & integer id)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']); // force integer
    if ($id > 0) {
        $delSql = "DELETE FROM faqs WHERE id = ?";
        if ($stmt = mysqli_prepare($connect, $delSql)) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['flash']['success'] = "FAQ deleted successfully!";
            } else {
                $_SESSION['flash']['error'] = "Error deleting FAQ: " . htmlspecialchars(mysqli_stmt_error($stmt));
            }
            mysqli_stmt_close($stmt);
        } else {
            $_SESSION['flash']['error'] = "Database error: unable to prepare delete statement.";
        }
    } else {
        $_SESSION['flash']['error'] = "Invalid ID provided for deletion.";
    }

    // Redirect to avoid duplicate deletion if user refreshes
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// Fetch FAQs with service names
$sql = "
    SELECT id, tab, question, answer, display_order FROM faqs ORDER BY display_order ASC, id DESC";
$faqs = [];
if ($res = mysqli_query($connect, $sql)){
    while ($r = mysqli_fetch_assoc($res)) {
        // normalize keys to lowercase
        $faqs[] = array_change_key_case($r, CASE_LOWER);
    }
    mysqli_free_result($res);
} else {
    $_SESSION['flash']['error'] = "Database error fetching FAQs: " . htmlspecialchars(mysqli_error($connect));
}

$success = $_SESSION['flash']['success'] ?? '';
$error = $_SESSION['flash']['error'] ?? '';
// clear flash for next request (we keep them until displayed)
$_SESSION['flash'] = ['success' => '', 'error' => ''];
?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">
<head>
    <meta charset="utf-8" />
    <title>Mohphret — Service Q&A Management</title>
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
        /* keep your styles, trimmed to essentials for brevity */
        :root {
            --primary-color: #0ea5a0;
            --secondary-color: #2563eb;
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #6b7280;
            --hover: rgba(37,99,235,0.06);
            --danger: #ef4444;
            --success: #10b981;
        }
        body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);margin:0}
        .container-xxl{padding:18px;max-width:1200px;margin:0 auto}
        .card{background:var(--card);border-radius:12px;box-shadow:0 8px 24px rgba(2,6,23,0.04);overflow:hidden}
        .card-header{padding:16px 18px;font-weight:700;border-bottom:1px solid #eef2f7;display:flex;justify-content:space-between;align-items:center}
        .card-body{padding:16px}
        .btn {padding:8px 12px;border-radius:8px;text-decoration:none;color:#fff;display:inline-block}
        .btn-add{background:var(--secondary-color)}
        .btn-edit{background:#f59e0b}
        .btn-delete{background:var(--danger)}
        table{width:100%;border-collapse:collapse}
        th,td{padding:12px;border-bottom:1px solid #eef2f7;text-align:left;vertical-align:top}
        thead th{background:var(--primary-color);color:#fff}
        .message{padding:12px;border-radius:8px;margin-bottom:12px;font-weight:600;text-align:center}
        .message.success{background:#d1fae5;color:#065f46;border:1px solid #6ee7b7}
        .message.error{background:#fee2e2;color:#842029;border:1px solid #f5c2c7}
        @media (max-width:576px){
            .table-container{display:none}
            .mobile-card-container{display:block}
            .mobile-card{background:var(--card);border-radius:8px;padding:12px;margin-bottom:12px;box-shadow:0 4px 12px rgba(2,6,23,0.04)}
            .mobile-actions{display:flex;gap:8px;margin-top:10px;flex-wrap:wrap}
            .mobile-card h4{margin:0 0 8px}
        }
        @media (min-width:577px){
            .mobile-card-container{display:none}
        }
    </style>
</head>
<body>
<?php include('header.php'); ?>

<div class="container-xxl">
    <div class="card">
        <div class="card-header">
            <div>Manage Service Q&A</div>
            <div><a class="btn btn-add" href="admin_service-add-f&q.php">Add New Q&A</a></div>
        </div>

        <div class="card-body">
            <?php if ($error): ?>
                <div class="message error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="message success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <!-- Desktop table -->
            <div class="table-container">
                <table role="table" aria-label="Service Q&A list">
                    <thead>
                        <tr>
                            <th style="width:6%">ID</th>
                            <th style="width:18%">Service</th>
                            <th style="width:24%">Question</th>
                            <th style="width:30%">Answer</th>
                            <th style="width:12%">Created At</th>
                            <th style="width:10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($faqs) > 0): ?>
                            <?php foreach ($faqs as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['tab'] ?: $row['id']); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($row['question'])); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($row['answer'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['display_order']); ?></td>
                                    <td>
                                        <a class="btn btn-edit" href="admin_service-edit-fq.php?id=<?php echo urlencode($row['id']); ?>">Edit</a>
                                        <a class="btn btn-delete" href="?delete=<?php echo urlencode($row['id']); ?>" onclick="return confirm('Delete this entry?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center;padding:20px">No Q&A found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile card layout -->
            <div class="mobile-card-container" aria-live="polite">
                <?php if (count($faqs) > 0): ?>
                    <?php foreach ($faqs as $row): ?>
                        <div class="mobile-card" role="article" aria-label="Q&A <?php echo htmlspecialchars($row['id']); ?>">
                            <h4>FAQ #<?php echo htmlspecialchars($row['id']); ?></h4>
                            <div><strong>Service:</strong> <?php echo htmlspecialchars($row['service_name'] ?: $row['service_id']); ?></div>
                            <div style="margin-top:8px"><strong>Q:</strong> <?php echo nl2br(htmlspecialchars($row['question'])); ?></div>
                            <div style="margin-top:8px"><strong>A:</strong> <?php echo nl2br(htmlspecialchars($row['answer'])); ?></div>
                            <div style="margin-top:8px"><small><strong>Created:</strong> <?php echo htmlspecialchars($row['created_at']); ?></small></div>
                            <div class="mobile-actions">
                                <a class="btn btn-edit" href="admin_service-edit-fq.php?id=<?php echo urlencode($row['id']); ?>">Edit</a>
                                <a class="btn btn-delete" href="?delete=<?php echo urlencode($row['id']); ?>" onclick="return confirm('Delete this entry?');">Delete</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="mobile-card">No Q&A found.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<footer style="padding:16px;text-align:center;margin-top:12px">
    © <?php echo date("Y"); ?> — Mohphret Technologies
</footer>

<script src="assets/vendor/libs/jquery/jquery.js"></script>
<script src="assets/vendor/libs/popper/popper.js"></script>
<script src="assets/vendor/js/bootstrap.js"></script>
<script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
