<?php
include 'config.php'; 


if (isset($_POST['id'])) {
    $enquiry_id = $_POST['id'];

    // Fetch enquiry details
    $query = "SELECT * FROM enquiry WHERE ID = ?";
    $stmt = $connect->prepare($query);
    $stmt->bind_param('i', $enquiry_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $enquiry = $result->fetch_assoc();
    } else {
        echo "Enquiry not found.";
        exit;
    }
} else {
    echo "No enquiry ID provided.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="assets/"
  data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <title>Enquiry Details</title>
  <meta name="description" content="" />
  <link rel="icon" type="image/x-icon" href="assets/img/logo.png" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />
  <link rel="stylesheet" href="assets/vendor/css/core.css" class="template-customizer-core-css" />
  <link rel="stylesheet" href="assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="assets/css/demo.css" />
  <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <script src="assets/vendor/js/helpers.js"></script>
  <script src="assets/js/config.js"></script>
</head>

<body>
  <?php
  include 'header.php';
  ?>
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      <div class="layout-page">
        <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
          id="layout-navbar">
          <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
              <i class="bx bx-menu bx-sm"></i>
            </a>
          </div>
          <div class="navbar-nav align-items-center">
            <h4 class="card-header fw-bold">Enquiry Details</h4>
          </div>
        </nav>

        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
              <div class="card-header">
                <h5 class="card-title">View Enquiry</h5>
              </div>
              <div class="card-body">
                <form method="POST" action="edit-enquiry.php" enctype="multipart/form-data">
                  <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-icon-default-id">ID</label>
                    <div class="col-sm-10">
                      <div class="input-group input-group-merge">
                        <span id="basic-icon-default-id2" class="input-group-text"><i class="bx bx-dock-top"></i></span>
                        <input name="id" type="text" class="form-control" id="basic-icon-default-id"
                          value="<?php echo $enquiry['ID']; ?>" readonly />
                      </div>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-icon-default-name">Name</label>
                    <div class="col-sm-10">
                      <div class="input-group input-group-merge">
                        <span id="basic-icon-default-name2" class="input-group-text"><i class="bx bx-user"></i></span>
                        <input name="name" type="text" class="form-control" id="basic-icon-default-name"
                          value="<?php echo $enquiry['Name']; ?>" readonly />
                      </div>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-icon-default-mobile">Mobile</label>
                    <div class="col-sm-10">
                      <div class="input-group input-group-merge">
                        <span id="basic-icon-default-mobile2" class="input-group-text"><i class="bx bx-mobile"></i></span>
                        <input name="mobile" type="text" class="form-control" id="basic-icon-default-mobile"
                          value="<?php echo $enquiry['Mobile']; ?>" readonly />
                      </div>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-icon-default-email">Email</label>
                    <div class="col-sm-10">
                      <div class="input-group input-group-merge">
                        <span id="basic-icon-default-email2" class="input-group-text"><i class="bx bx-envelope"></i></span>
                        <input name="email" type="text" class="form-control" id="basic-icon-default-email"
                          value="<?php echo $enquiry['Email_Id']; ?>" readonly />
                      </div>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <label class="col-sm-2 form-label" for="basic-icon-default-message">Message</label>
                    <div class="col-sm-10">
                      <div class="input-group input-group-merge">
                        <span id="basic-icon-default-message2" class="input-group-text"><i class="bx bx-comment"></i></span>
                        <textarea name="message" id="basic-icon-default-message" class="form-control"
                          rows="3" readonly><?php echo $enquiry['Message']; ?></textarea>
                      </div>
                    </div>
                  </div>
                  <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-icon-default-created-at">Enquiry Created at</label>
                    <div class="col-sm-10">
                      <div class="input-group input-group-merge">
                        <span id="basic-icon-default-created-at2" class="input-group-text"><i class="bx bx-time"></i></span>
                        <input name="created_at" type="text" class="form-control" id="basic-icon-default-created-at"
                          value="<?php echo $enquiry['created_at']; ?>" readonly />
                      </div>
                    </div>
                  </div>
                  <div class="row justify-content-end">
                    <div class="col-sm-10">
                      <a href="edit-enquiry.php?id=<?php echo $enquiry['ID']; ?>" class="btn btn-outline-success ml-2 w-40">Edit</a>
                      <a class="btn btn-outline-primary ml-2 w-40" href="enquiry.php">Back</a>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
              <div class="mb-2 mb-md-0">
                Copyright ©
                <script>
                  document.write(new Date().getFullYear());
                </script>
                , Design & Developed By
                <a target="_blank" href="https://radhakrishnawebsolution.com">RADHAKRISHNA WEB SOLUTION</a> All rights reserved.
              </div>
            </div>
          </footer>

          <div class="content-backdrop fade"></div>
        </div>
      </div>
    </div>
  </div>

  <script src="assets/vendor/libs/jquery/jquery.js"></script>
  <script src="assets/vendor/libs/popper/popper.js"></script>
  <script src="assets/vendor/js/bootstrap.js"></script>
  <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
  <script src="assets/js/main.js"></script>
</body>

</html>

<?php
$connect->close();
?>
