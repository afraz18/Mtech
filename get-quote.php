<?php
$page_title = "Get Quote - Mohphret Technologies LLP";
$page_description = "Request a custom quote from Mohphret Technologies LLP. Share your project details and we'll get back with an estimate.";
$page_keywords = "Get Quote, Mohphret Technologies LLP, IT Solutions, Web Design, Development";

// Handle GET Quote form submission: validate, save to DB, upload file, and send email
$form_errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  include_once 'config.php'; // ensure $conn is available

  $fullname = trim($_POST['fullname'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $company = trim($_POST['company'] ?? '');
  $location = trim($_POST['location'] ?? '');
  $budget = trim($_POST['budget'] ?? '');
  $overview = trim($_POST['overview'] ?? '');
  $services_arr = $_POST['services'] ?? [];
  $services = is_array($services_arr) ? implode(', ', array_map('trim', $services_arr)) : (string)$services_arr;

  // validation
  if ($fullname === '') {
    $form_errors[] = 'Full name is required.';
  }
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $form_errors[] = 'A valid email address is required.';
  }
  if ($overview === '') {
    $form_errors[] = 'Please describe your project.';
  }
  if (!isset($_POST['terms'])) {
    $form_errors[] = 'You must agree to the terms.';
  }

  // Handle file upload (optional)
  $upload_path = null;
  if (!empty($_FILES['project_file']) && $_FILES['project_file']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['project_file'];
    if ($file['error'] === UPLOAD_ERR_OK) {
      $allowed_ext = ['pdf', 'doc', 'docx'];
      $orig_name = $file['name'];
      $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
      if (!in_array($ext, $allowed_ext, true)) {
        $form_errors[] = 'Invalid file type. Only PDF or DOC/DOCX allowed.';
      } else {
        // ensure upload directory exists (created earlier)
        $target_dir = __DIR__ . '/uploads/quotes/';
        if (!is_dir($target_dir)) {
          mkdir($target_dir, 0755, true);
        }
        $unique = time() . '_' . bin2hex(random_bytes(6));
        $safe_name = preg_replace('/[^A-Za-z0-9._-]/', '_', pathinfo($orig_name, PATHINFO_FILENAME));
        $new_filename = $safe_name . '_' . $unique . '.' . $ext;
        $dest = $target_dir . $new_filename;
        if (move_uploaded_file($file['tmp_name'], $dest)) {
          // store relative path to the file
          $upload_path = 'uploads/quotes/' . $new_filename;
        } else {
          $form_errors[] = 'Failed to move uploaded file.';
        }
      }
    } else {
      $form_errors[] = 'File upload error.';
    }
  }

  if (empty($form_errors)) {
    // insert into DB
    $stmt = mysqli_prepare($conn, "INSERT INTO get_quote_requests (fullname, email, phone, company, location, budget, services, overview, file_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
      mysqli_stmt_bind_param($stmt, 'sssssssss', $fullname, $email, $phone, $company, $location, $budget, $services, $overview, $upload_path);
      $exec = mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);

      if ($exec) {
        // send email notification
        $to = 'info@mohphrettechnologies.com';
        $email_subject = 'New Get Quote Request: ' . (strlen($fullname) > 100 ? substr($fullname, 0, 97) . '...' : $fullname);
        $email_body = "A new quote request has been submitted on the website.\n\n";
        $email_body .= "Full Name: " . $fullname . "\n";
        $email_body .= "Email: " . $email . "\n";
        $email_body .= "Phone: " . $phone . "\n";
        $email_body .= "Company: " . $company . "\n";
        $email_body .= "Location: " . $location . "\n";
        $email_body .= "Budget: " . $budget . "\n";
        $email_body .= "Services: " . $services . "\n\n";
        $email_body .= "Project Overview:\n" . $overview . "\n\n";
        if ($upload_path) {
          $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
          $host = $_SERVER['HTTP_HOST'] ?? 'mohphrettechnologies.com';
          $file_url = $protocol . '://' . $host . '/' . ltrim($upload_path, '/');
          $email_body .= "Attached file: " . $file_url . "\n";
        }

        $headers = "From: Mohphret Website <noreply@" . ($_SERVER['HTTP_HOST'] ?? 'mohphrettechnologies.com') . ">\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        $mail_sent = mail($to, $email_subject, $email_body, $headers);
        if ($mail_sent) {
          header('Location: get-quote.php?status=success');
          exit;
        } else {
          header('Location: get-quote.php?status=stored_mailfail');
          exit;
        }
      } else {
        $form_errors[] = 'Failed to save the quote request. Please try again later.';
      }
    } else {
      $form_errors[] = 'Database error (could not prepare statement).';
    }
  }
}

include 'header.php';
?>

<main>
  <!-- HERO SECTION -->
  <section class="xl:pt-[180px] md:pt-42 sm:pt-36 pt-32 {=$class}" aria-label="Page hero section">
    <div class="main-container">
      <!-- Hero content -->
      <div class="text-center space-y-2 pb-14 lg:pb-[72px]">
        <span data-ns-animate data-delay="0.1"
          class="hero-badge text-tagline-1 inline-block text-secondary dark:text-accent">
          <a href="index.html"
            class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-300">Home</a>
          <span class="mx-2">-</span>
          <a href="#"
            class="hover:text-primary-500 dark:hover:text-primary-400 transition-colors duration-300">Get Quote</a>

        </span>
        <h1 data-ns-animate data-delay="0.2" class="font-normal lg:text-heading-2">
          Let’s Bring Your Vision to Life
        </h1>
        <p class="text-base md:text-lg text-gray-500 dark:text-accent/70 max-w-2xl mx-auto">
          Fill out the form below and we’ll reach out with a personalized quote and plan tailored for your business needs.
        </p>
      </div>
    </div>
  </section>
  <!-- FORM SECTION -->
  <section class="pb-24">
    <div class="main-container">
      <div class="max-w-4xl mx-auto bg-white dark:bg-background-6 shadow-lg rounded-3xl p-10 md:p-12 space-y-8">
        <?php if (!empty($form_errors)): ?>
          <div class="mb-4 p-4 rounded bg-red-50 border border-red-200 text-red-800">
            <ul class="list-disc pl-5">
              <?php foreach ($form_errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
          <div class="mb-4 p-4 rounded bg-green-50 border border-green-200 text-green-800">
            Thank you — your quote request has been received. We'll contact you shortly.
          </div>
        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'stored_mailfail'): ?>
          <div class="mb-4 p-4 rounded bg-yellow-50 border border-yellow-200 text-yellow-800">
            Your request was saved but the notification email couldn't be sent. We'll follow up soon.
          </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" class="space-y-8">
          <!-- ROW 1: Full Name / Email -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label for="fullname" class="text-sm text-secondary dark:text-accent mb-2 block">Full Name *</label>
              <input type="text" name="fullname" id="fullname" required placeholder="Your full name"
                class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-background-7 dark:text-accent">
            </div>
            <div>
              <label for="email" class="text-sm text-secondary dark:text-accent mb-2 block">Email Address *</label>
              <input type="email" name="email" id="email" required placeholder="Your email address"
                class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-background-7 dark:text-accent">
            </div>
          </div>

          <!-- ROW 2: Phone / Company -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label for="phone" class="text-sm text-secondary dark:text-accent mb-2 block">Phone Number *</label>
              <input type="tel" name="phone" id="phone" placeholder="Your phone number"
                class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-background-7 dark:text-accent">
            </div>
            <div>
              <label for="company" class="text-sm text-secondary dark:text-accent mb-2 block">Company Name</label>
              <input type="text" name="company" id="company" placeholder="Your company name"
                class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-background-7 dark:text-accent">
            </div>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- ROW 3: Company Location -->
            <div>
              <label for="location" class="text-sm text-secondary dark:text-accent mb-2 block">Company Location *</label>
              <input type="text" name="location" id="location" placeholder="Enter company location"
                class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-background-7 dark:text-accent">
            </div>

            <!-- BUDGET RANGE -->
            <div>
              <label for="budget" class="text-sm text-secondary dark:text-accent mb-2 block">Budget Range</label>
              <select name="budget" id="budget"
                class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-background-7 dark:text-accent">
                <option value="">Select your budget</option>
                <option value="Under ₹50,000">Under ₹50,000</option>
                <option value="₹50,000–₹2,00,000">₹50,000–₹2,00,000</option>
                <option value="₹2,00,000–₹10,00,000">₹2,00,000–₹10,00,000</option>
                <option value="₹10,00,000+">₹10,00,000+</option>
              </select>
            </div>
          </div>
          <!-- SERVICES -->
          <div>
            <label class="text-sm text-secondary dark:text-accent mb-2 block">Services You Require</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-secondary dark:text-accent">
              <?php
              $sql_services = "SELECT service_name FROM services ORDER BY service_name ASC";
              $result_services = $conn->query($sql_services);
              if ($result_services->num_rows > 0) {
                while ($row = $result_services->fetch_assoc()) {
                  echo '<label class="flex items-center space-x-2">
                              <input type="checkbox" name="services[]" value="' . htmlspecialchars($row['service_name']) . '" class="accent-primary-500 h-4 w-4 rounded">
                              <span>' . htmlspecialchars($row['service_name']) . '</span>
                            </label>';
                }
              } else {
                echo '<p class="text-gray-500">No services available.</p>';
              }
              ?>
            </div>
          </div>

          <!-- PROJECT DESCRIPTION -->
          <div>
            <label for="overview" class="text-sm text-secondary dark:text-accent mb-2 block">Message / Project Description </label>
            <textarea id="overview" name="overview" rows="5" required placeholder="Briefly describe your project..."
              class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-background-7 dark:text-accent"></textarea>
          </div>

          <!-- FILE UPLOAD -->
          <div>
            <label for="project_file" class="text-sm text-secondary dark:text-accent mb-2 block">Upload Project Description (PDF or DOCX, optional)</label>
            <input type="file" name="project_file" id="project_file" accept=".pdf,.doc,.docx"
              class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm bg-white dark:bg-background-7 dark:text-accent">
          </div>


          <!-- TERMS + SUBMIT -->
          <div class="flex flex-col md:flex-row items-center justify-between gap-4 pt-4">
            <label class="flex items-center text-sm text-gray-600 dark:text-accent/80">
              <input type="checkbox" name="terms" required class="h-4 w-4 mr-2 accent-primary-500">
              I agree to the <a href="terms.php" class="underline text-primary-500 ml-1">terms & conditions</a>.
            </label>
            <button type="submit"
              class="bg-primary-500 hover:bg-primary-600 text-white font-semibold px-6 py-3 rounded-lg text-sm transition">
              Submit Request
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>

<?php include 'footer.php'; ?>