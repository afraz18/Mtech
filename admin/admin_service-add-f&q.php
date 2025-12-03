<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$message = "";

// Fetch all active services
$services = mysqli_query($connect, "SELECT service_id, service_name FROM service WHERE service_status='Active'");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $tab = trim($_POST['tab']);
    $question = trim($_POST['question']);
    $answer = trim($_POST['answer']);

    if ($service_id && $question && $answer) {
        $stmt = $connect->prepare("INSERT INTO faqs (id, tab, question, answer) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $id, $tab, $question, $answer);
        if ($stmt->execute()) {
            $message = "✅ FAQ added successfully.";
        } else {
            $message = "❌ Failed to insert FAQ.";
        }
        $stmt->close();
    } else {
        $message = "❌ All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" data-theme="theme-default">
<head>
  <meta charset="utf-8" />
  <title>Add Service FAQ</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/x-icon" href="images/gallery/favicon.png" />
  <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />
  <link rel="stylesheet" href="assets/vendor/css/core.css" />
  <link rel="stylesheet" href="assets/vendor/css/theme-default.css" />
  <link rel="stylesheet" href="assets/css/demo.css" />
</head>
<body>
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <?php include('header.php'); ?>
    <div class="layout-page">
      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="card">
            <h5 class="card-header d-flex justify-content-between align-items-center">
              Add FAQ for Service
              <a href="admin_servicef&q.php" class="btn btn-secondary btn-sm">Back</a>
            </h5>
            <div class="card-body">
              <?php if ($message): ?>
                <div class="alert alert-info"><?= $message ?></div>
              <?php endif; ?>
              <form method="POST">
                <div class="mb-3">
                  <label class="form-label">Select Service</label>
                  <select class="form-select" id="serviceDropdown" required>
                    <option value="">-- Select Service --</option>
                    <?php while ($s = mysqli_fetch_assoc($services)) { ?>
                      <option value="<?= htmlspecialchars($s['service_name']) ?>">
                        <?= htmlspecialchars($s['service_name']) ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Service ID</label>
                  <input type="text" name="service_id" id="serviceIdField" class="form-control" readonly required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Question</label>
                  <textarea name="question" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">Answer</label>
                  <textarea name="answer" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Add FAQ</button>
              </form>
            </div>
          </div>
        </div>
        <footer class="content-footer footer bg-footer-theme">
          <div class="container-xxl d-flex justify-content-between py-2">
            <div>© <?= date("Y") ?>, Designed by <a href="https://mohphrettechnologies.com" target="_blank">Mohphret Technologies</a></div>
          </div>
        </footer>
      </div>
    </div>
  </div>
</div>

<script src="assets/vendor/libs/jquery/jquery.js"></script>
<script>
  // Set service_id field based on selected option
  $('#serviceDropdown').on('change', function () {
    const selectedId = $(this).val();
    $('#serviceIdField').val(selectedId);
  });
</script>
<script src="assets/vendor/js/bootstrap.js"></script>
<script src="assets/vendor/js/menu.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
