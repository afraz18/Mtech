<?php
// service-detail-slug.php
// Uses your existing config.php (which should set $conn = mysqli connection)
include 'config.php';

// Simple escaper
function e($v)
{
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

// Get slug safely
$slug = $_GET['slug'] ?? '';
$slug = trim($slug);

// Prepare and fetch service by slug
$service = null;
if ($slug !== '') {
    $sql = "SELECT * FROM `services` WHERE `slug` = ? LIMIT 1";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('s', $slug);
        $stmt->execute();
        $result = $stmt->get_result();
        $service = $result->fetch_assoc();
        $stmt->close();
    }
}

// If no service found, show 404-ish (you can change behavior)
if (empty($service) || !is_array($service)) {
    include 'header.php';
    echo '<main class="main-container" style="padding:60px;"><h1>Service not found</h1><p>Provide a valid service slug.</p></main>';
    include 'footer.php';
    exit;
}

// Attempt to load structured content (features/process).
// Strategy:
// 1) Check for JSON columns (features_json, process_json, meta_json) in the services row.
// 2) If not present, attempt to query normalized tables (service_features, service_process).
// 3) Fallback to simple arrays.

$features = [];
$process = [];
$meta = [];

// 1. JSON columns
if (!empty($service['features_json'])) {
    $decoded = json_decode($service['features_json'], true);
    if (is_array($decoded)) $features = $decoded;
}
if (!empty($service['process_json'])) {
    $decoded = json_decode($service['process_json'], true);
    if (is_array($decoded)) $process = $decoded;
}
if (!empty($service['meta_json'])) {
    $decoded = json_decode($service['meta_json'], true);
    if (is_array($decoded)) $meta = $decoded;
}

// 2. normalized tables (only run if we still don't have features/process)
if (empty($features)) {
    $fSql = "SELECT title, description, bullets, icon FROM service_features WHERE service_id = ? ORDER BY sort_order ASC";
    if (isset($service['id']) && ($fStmt = $conn->prepare($fSql))) {
        $fStmt->bind_param('i', $service['id']);
        $fStmt->execute();
        $fRes = $fStmt->get_result();
        while ($r = $fRes->fetch_assoc()) {
            $bullets = [];
            if (!empty($r['bullets'])) {
                $b = json_decode($r['bullets'], true);
                if (is_array($b)) $bullets = $b;
                else $bullets = array_map('trim', explode("\n", $r['bullets']));
            }
            $features[] = [
                'title' => $r['title'],
                'description' => $r['description'],
                'bullets' => $bullets,
                'icon' => $r['icon'] ?? null
            ];
        }
        $fStmt->close();
    }
}

if (empty($process)) {
    $pSql = "SELECT step_order, title, description FROM service_process WHERE service_id = ? ORDER BY step_order ASC";
    if (isset($service['id']) && ($pStmt = $conn->prepare($pSql))) {
        $pStmt->bind_param('i', $service['id']);
        $pStmt->execute();
        $pRes = $pStmt->get_result();
        while ($r = $pRes->fetch_assoc()) {
            $process[] = [
                'order' => (int)($r['step_order'] ?? 0),
                'title' => $r['title'],
                'description' => $r['description']
            ];
        }
        $pStmt->close();
    }
}

// 3. Fallback defaults if still empty
if (empty($features)) {
    $features = [
        [
            'title' => 'Automated Decisioning',
            'description' => 'Confidence-driven decisions combining ML predictions and business rules with human-in-loop fallbacks.',
            'bullets' => ['Confidence thresholds & fallbacks', 'Explainability & audit notes', 'Role-based approvals'],
            'icon' => '🤖'
        ],
        [
            'title' => 'Document Intelligence',
            'description' => 'Accurate extraction from invoices, contracts and forms using hybrid OCR + NLP pipelines.',
            'bullets' => ['Structured & line-item extraction', 'Validation & normalization', 'Human review queues'],
            'icon' => '📄'
        ],
        [
            'title' => 'RPA & Integrations',
            'description' => 'UI automation for legacy apps and API connectors for modern systems with retries and idempotency.',
            'bullets' => ['ERP/CRM connectors', 'UI automation', 'Observability & retry policies'],
            'icon' => '🔁'
        ],
        [
            'title' => 'Monitoring & Observability',
            'description' => 'Drift detection, transaction tracing, dashboards and alerts for governance.',
            'bullets' => ['Model drift alerts', 'Transaction timelines', 'Audit logs & RBAC'],
            'icon' => '📊'
        ],
    ];
}
if (empty($process)) {
    $process = [
        ['order' => 1, 'title' => 'Assess', 'description' => 'Discovery, ROI and data readiness.'],
        ['order' => 2, 'title' => 'Pilot', 'description' => 'Rapid pilot, measure accuracy & efficiency.'],
        ['order' => 3, 'title' => 'Scale', 'description' => 'Harden, integrate & secure.'],
        ['order' => 4, 'title' => 'Operate', 'description' => 'Monitoring, retraining & support.'],
    ];
}

// Merge meta defaults
$meta = array_merge([
    'roi' => '3–9 months',
    'ideal_for' => 'Finance, Ops, Customer Support',
    'pilot_length' => '4–8 weeks',
    'impact' => '40–70% manual effort reduction',
    'integrations' => 'ERP, CRM, Document Stores'
], is_array($meta) ? $meta : []);

// ---- handle form submission (your existing logic adapted) ----
$form_errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // reuse $conn from config.php
    $service_inquiry = $service['service_name'] ?? ($service['title'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $consent = isset($_POST['consent']);

    if ($name === '') $form_errors[] = 'Your name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $form_errors[] = 'A valid email address is required.';
    if ($message === '') $form_errors[] = 'Please enter a message.';
    if (!$consent) $form_errors[] = 'Consent is required.';

    if (empty($form_errors)) {
        $insertSql = "INSERT INTO service_inquiries (service_name, name, email, phone, message, created_at) VALUES (?, ?, ?, ?, ?, ?)";
        if ($insStmt = $conn->prepare($insertSql)) {
            $created_at = date('Y-m-d H:i:s');
            $insStmt->bind_param('ssssss', $service_inquiry, $name, $email, $phone, $message, $created_at);
            $exec = $insStmt->execute();
            $insStmt->close();
            if ($exec) {
                // send notification email
                $to = 'info@mohphrettechnologies.com';
                $email_subject = 'Service Inquiry: ' . (strlen($service_inquiry) > 120 ? substr($service_inquiry, 0, 117) . '...' : $service_inquiry);
                $email_body = "A new service inquiry was submitted on the website.\n\n";
                $email_body .= "Service: " . $service_inquiry . "\n";
                $email_body .= "Name: " . $name . "\n";
                $email_body .= "Email: " . $email . "\n";
                $email_body .= "Phone: " . $phone . "\n\n";
                $email_body .= "Message:\n" . $message . "\n";

                $headers = "From: Mohphret Website <noreply@" . ($_SERVER['HTTP_HOST'] ?? 'mohphrettechnologies.com') . ">\r\n";
                $headers .= "Reply-To: " . $email . "\r\n";
                $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

                $mail_sent = mail($to, $email_subject, $email_body, $headers);
                if ($mail_sent) {
                    header('Location: ' . $_SERVER['REQUEST_URI'] . '?status=success');
                    exit;
                } else {
                    header('Location: ' . $_SERVER['REQUEST_URI'] . '?status=stored_mailfail');
                    exit;
                }
            } else {
                $form_errors[] = 'Failed to save your inquiry. Please try again later.';
            }
        } else {
            $form_errors[] = 'Database error (could not prepare statement).';
        }
    }
}

// include header and render HTML (I kept classes and structure from your old page)
include 'header.php';
?>
<main>
    <!-- Hero -->
    <section class="xl:pt-[180px] md:pt-42 sm:pt-36 pt-32" aria-label="Page hero section">
        <div class="main-container">
            <div class="text-center space-y-2 pb-14 lg:pb-[72px]">
                <span class="badge badge-yellow-v2">Services</span>
                <h1 class="font-normal lg:text-heading-2"><?php echo e($service['service_name']); ?></h1>
            </div>
        </div>
    </section>

    <!-- Content section -->
    <section class="pt-14 md:pt-16 lg:pt-[88px] xl:pt-[100px] pb-24 md:pb-36 lg:pb-44 xl:pb-[200px]">
        <div class="main-container">
            <div class="flex items-start lg:gap-[72px]">
                <div class="lg:max-w-[767px] max-w-full w-full">
                    <div class="services-details-content mb-[72px]">

                        <?php
                        // image resolution (same logic you had)
                        $img_folder = 'uploads/services/';
                        $img_file = isset($service['image']) ? trim($service['image']) : '';
                        $img_src = '';
                        if ($img_file !== '' && file_exists(__DIR__ . '/' . $img_folder . $img_file)) {
                            $img_src = $img_folder . $img_file;
                        } else {
                            if (file_exists(__DIR__ . '/images/services/service-details-1.png')) {
                                $img_src = 'images/services/service-details-1.png';
                            } else {
                                $img_src = 'images/avatar/avatar-5.png';
                            }
                        }
                        ?>
                        <figure class="rounded-xl overflow-hidden max-w-[767px]" style="padding-top:0px;">
                            <img src="<?php echo e($img_src); ?>" alt="<?php echo e($service['service_name']); ?>" class="w-full h-auto object-cover rounded-lg" />
                        </figure>

                        <div class="mt-6">
                            <?php
                            // Service description (safe echo). If description contains HTML you trust, echo without escaping.
                            // If your DB stores trusted HTML, you can output it raw; otherwise escape.
                            echo nl2br(e($service['description'] ?? ''));
                            ?>
                        </div>

                        <!-- Feature cards rendered from $features -->
                        <div class="mt-8 grid md:grid-cols-2 gap-6">
                            <?php foreach ($features as $f): ?>
                                <article class="p-6 rounded-lg bg-white dark:bg-background-8 shadow">
                                    <div class="flex gap-4">
                                        <div class="w-12 h-12 rounded-md flex items-center justify-center bg-gray-100">
                                            <?php echo e($f['icon'] ?? '•'); ?>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-semibold"><?php echo e($f['title']); ?></h3>
                                            <p class="text-sm text-muted"><?php echo e($f['description']); ?></p>
                                            <?php if (!empty($f['bullets']) && is_array($f['bullets'])): ?>
                                                <ul class="mt-2 list-disc pl-5 text-sm">
                                                    <?php foreach ($f['bullets'] as $b): ?>
                                                        <li><?php echo e($b); ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <!-- Process cards -->
                        <div class="mt-10">
                            <h2 class="text-xl font-semibold mb-4">Our process</h2>
                            <div class="grid md:grid-cols-2 gap-4">
                                <?php foreach ($process as $step): ?>
                                    <div class="p-4 rounded-lg bg-white dark:bg-background-8 shadow flex gap-4 items-start">
                                        <div class="w-10 h-10 rounded-full bg-accent flex items-center justify-center font-bold text-white"><?php echo e($step['order'] ?? ''); ?></div>
                                        <div>
                                            <strong><?php echo e($step['title']); ?></strong>
                                            <div class="text-sm text-muted"><?php echo e($step['description']); ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right column (contact & sticky) -->
                <div class="lg:max-w-[449px] w-full lg:block lg:sticky lg:top-20 hidden">
                    <div class="col-span-12 lg:col-span-6 rounded-[20px] bg-white dark:bg-background-8" style="margin-bottom:30px;padding-bottom:20px;">
                        <div style="padding: 30px;">
                            <figure class="lg:max-w-[198px] lg:block hidden">
                                <img src="images/shared/dark-logo.png" alt="Mohphret Technologies" class="dark:invert" />
                            </figure>
                            <figure class="max-w-[44px] lg:hidden block">
                                <img src="images/shared/favicon-l.png" alt="Mohphret" class="w-full dark:hidden block" />
                                <img src="images/shared/favicon.png" alt="Mohphret" class="w-full dark:block hidden" />
                            </figure>
                        </div>
                        <h2 class="text-lg font-semibold" style="padding-left: 30px;">Mohphret Technologies LLP</h2>
                        <div class="space-y-2 text-sm text-secondary dark:text-accent/70 mb-6" style="padding-left: 30px;">
                            <p>Questions about this service? Reach us at <a href="mailto:info@mohphret.com" class="text-accent">info@mohphret.com</a>.</p>
                            <p class="text-sm text-muted">Office hours: Mon–Fri, 9:00 AM — 6:00 PM IST</p>
                            <ul class="flex flex-col md:flex-row gap-4 mb-7 md:mb-14 max-md:w-full" style="padding-left: 30px;padding-top:20px;">
                                <li>
                                    <a href="https://goo.gl/maps/YourBusinessLocation" target="_blank" rel="noopener" class="btn btn-white w-full md:w-auto btn-xl hover:btn-secondary" aria-label="Get directions">
                                        <span>Get directions</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="tel:+918511911658" class="btn btn-xl btn-primary md:w-auto w-[90%] h-[52px]" aria-label="Call us">
                                        <span>+91 85119 11658</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-span-12 lg:col-span-6">
                        <?php if (!empty($form_errors)): ?>
                            <div class="mb-4 p-4 rounded bg-red-50 border border-red-200 text-red-800">
                                <ul class="list-disc pl-5">
                                    <?php foreach ($form_errors as $err): ?>
                                        <li><?= e($err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
                            <div class="mb-4 p-4 rounded bg-green-50 border border-green-200 text-green-800">
                                Thank you — your inquiry has been received. We'll contact you shortly.
                            </div>
                        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'stored_mailfail'): ?>
                            <div class="mb-4 p-4 rounded bg-yellow-50 border border-yellow-200 text-yellow-800">
                                Your inquiry was saved but the notification email couldn't be sent. We'll follow up soon.
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" class="p-6 lg:p-[42px] rounded-[20px] bg-white dark:bg-background-8">
                            <fieldset class="space-y-2 mb-8">
                                <label for="service_inquiry" class="block">Service Inquiry For</label>
                                <input type="text" name="service_inquiry" id="service_inquiry" value="<?php echo e($service['service_name']); ?>" readonly class="w-full rounded-full p-3" />
                            </fieldset>

                            <fieldset class="space-y-2 mb-4">
                                <label for="name" class="block">Your name</label>
                                <input type="text" name="name" id="name" placeholder="Enter your name" class="w-full rounded-full p-3" />
                            </fieldset>

                            <fieldset class="space-y-2 mb-4">
                                <label for="email" class="block">Email address</label>
                                <input type="text" name="email" id="email" placeholder="Enter your email address" class="w-full rounded-full p-3" />
                            </fieldset>

                            <fieldset class="space-y-2 mb-4">
                                <label for="phone" class="block">Phone Number</label>
                                <input type="text" name="phone" id="phone" placeholder="Enter your phone number" class="w-full rounded-full p-3" />
                            </fieldset>

                            <fieldset class="space-y-2 mb-4">
                                <label for="message" class="block">Message</label>
                                <textarea name="message" id="message" placeholder="Enter your message" class="w-full min-h-[115px] p-3 rounded-xl"></textarea>
                            </fieldset>

                            <fieldset class="flex items-center gap-2 mb-4">
                                <input id="agree-terms" name="consent" type="checkbox" required />
                                <label for="agree-terms" class="text-sm">I consent to the collection and use of my personal data for communication and service improvement.</label>
                            </fieldset>

                            <button type="submit" class="btn btn-md btn-secondary w-full">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'subscribe.php'; ?>
</main>

<?php
include 'footer.php';
?>