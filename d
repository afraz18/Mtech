<?php
// service-details.php
// Professional, responsive service page with dark/light mode, polished layout, sticky sidebar and safe server-side form handling.
// Keeps header.php/footer.php structure — adjust includes if your project differs.

include 'header.php';

// ---------------- Server-side form handling ----------------
$form_errors = [];
$statusMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // sanitize user input
    $service_inquiry = trim($_POST['service_inquiry'] ?? 'Intelligent Automation');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $consent = isset($_POST['consent']) && in_array($_POST['consent'], ['on', 'yes', '1', 'true'], true);

    // validation
    if ($name === '') {
        $form_errors[] = 'Please enter your name.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_errors[] = 'Please enter a valid email address.';
    }
    if (!$consent) {
        $form_errors[] = 'Consent is required to submit the form.';
    }

    if (empty($form_errors)) {
        // escape for storage
        $s_service = htmlspecialchars($service_inquiry, ENT_QUOTES, 'UTF-8');
        $s_name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $s_email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $s_phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
        $s_message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

        // store to inquiries.log as safe fallback (replace with DB if needed)
        $logLine = sprintf(
            "[%s] SERVICE=%s | NAME=%s | EMAIL=%s | PHONE=%s | MESSAGE=%s\n",
            date('c'),
            $s_service,
            $s_name,
            $s_email,
            $s_phone,
            str_replace(["\r", "\n"], ' ', $s_message)
        );
        @file_put_contents(__DIR__ . '/inquiries.log', $logLine, FILE_APPEND | LOCK_EX);

        // Optionally send email here using PHPMailer or SMTP (recommended for production)
        // $sendMail = false; // set to true and configure PHPMailer if you want email notifications

        // success response shown inline (no redirect)
        $statusMessage = ['type' => 'success', 'text' => 'Thank you — your inquiry has been received. We will contact you shortly.'];
        // clear values
        $name = $email = $phone = $message = '';
    } else {
        $statusMessage = ['type' => 'error', 'text' => 'Please correct the errors below and try again.'];
    }
}

// variables for template
$img_src = $img_src ?? '/images/hero-ia.jpg';
$service = $service ?? ['service_name' => 'Intelligent Automation'];
?>
<!-----------------------------------------
  Page markup: modern, mobile-first, accessible
------------------------------------------>

<!-- ensure global CSS/JS remain linked -->
<link rel="stylesheet" href="/mnt/data/main.css" />
<script defer src="/mnt/data/main.js"></script>

<!-- Page-specific styles (uses CSS variables so it adapts to your theme) -->
<style>
    /* Themeable variables (light defaults) */
    :root {
        --page-max: 1200px;
        --pad: 20px;
        --muted: #6b7280;
        --bg: #ffffff;
        --card: #ffffff;
        --text: #0b1220;
        --accent-1: #5b4bff;
        --accent-2: #ff6b6b;
        --glass: rgba(11, 18, 32, 0.04);
        --shadow: 0 12px 36px rgba(2, 6, 23, 0.06);
        --radius: 12px;
    }

    /* Dark theme overrides (applied when body has .dark) */
    .dark {
        --bg: #071016;
        --card: #0b1318;
        --text: #e6eef6;
        --muted: #9aa6b2;
        --glass: rgba(255, 255, 255, 0.03);
        --shadow: 0 12px 36px rgba(2, 6, 23, 0.6);
    }

    /* Base layout */
    body {
        background: var(--bg);
        color: var(--text);
    }

    .container {
        max-width: var(--page-max);
        margin: 0 auto;
        padding: 18px;
        box-sizing: border-box;
    }

    /* Hero */
    .hero {
        padding: 28px 0 12px;
    }

    .hero-inner {
        display: grid;
        grid-template-columns: 1fr;
        gap: 18px;
        align-items: center;
    }

    @media(min-width:1100px) {
        .hero-inner {
            grid-template-columns: 1fr 420px;
        }
    }

    .eyebrow {
        display: inline-block;
        background: linear-gradient(90deg, rgba(91, 75, 255, 0.12), rgba(255, 107, 107, 0.06));
        color: var(--accent-1);
        padding: 6px 10px;
        border-radius: 999px;
        font-weight: 700;
    }

    .hero h1 {
        font-size: 28px;
        margin: 10px 0 8px;
        line-height: 1.08;
    }

    .lead {
        color: var(--muted);
        max-width: 66ch;
        margin: 0;
    }

    .hero-media img {
        width: 100%;
        height: auto;
        border-radius: 16px;
        box-shadow: var(--shadow);
        display: block;
        object-fit: cover;
    }

    /* layout grid */
    .page-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
        margin-top: 18px;
    }

    @media(min-width:1024px) {
        .page-grid {
            grid-template-columns: 1fr 360px;
            align-items: start;
        }
    }

    /* Cards */
    .cards {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
        margin-top: 14px;
    }

    @media(min-width:760px) {
        .cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(min-width:1100px) {
        .cards {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    .card {
        background: var(--card);
        border-radius: var(--radius);
        padding: 18px;
        box-shadow: var(--shadow);
        display: flex;
        gap: 12px;
        align-items: flex-start;
        transition: transform .16s ease;
        min-height: 120px;
    }

    .card:hover {
        transform: translateY(-6px);
    }

    .card .icon {
        width: 52px;
        height: 52px;
        border-radius: 10px;
        background: var(--glass);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .card h3 {
        margin: 0 0 6px;
        font-size: 16px;
    }

    .card p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.45;
    }

    /* Process */
    .process-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        margin-top: 18px;
    }

    @media(min-width:760px) {
        .process-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    .process-item {
        background: var(--card);
        padding: 14px;
        border-radius: 12px;
        text-align: center;
        box-shadow: var(--shadow);
    }

    .process-item img {
        width: 56px;
        height: 56px;
        display: block;
        margin: 0 auto 8px;
    }

    /* Contact panel */
    .panel {
        background: var(--card);
        border-radius: 14px;
        padding: 18px;
        box-shadow: var(--shadow);
    }

    @media(min-width:1024px) {
        .panel {
            position: sticky;
            top: 28px;
        }
    }

    .panel h3 {
        margin: 0 0 6px;
    }

    .muted {
        color: var(--muted);
    }

    /* Form */
    form .field {
        margin-bottom: 12px;
    }

    label {
        display: block;
        font-weight: 700;
        margin-bottom: 8px;
    }

    input[type="text"],
    input[type="email"],
    textarea {
        width: 100%;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid rgba(0, 0, 0, 0.06);
        background: transparent;
        color: var(--text);
        box-sizing: border-box;
        font-size: 15px;
    }

    textarea {
        min-height: 110px;
        resize: vertical;
    }

    .checkbox {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn {
        display: inline-block;
        padding: 10px 14px;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(90deg, var(--accent-1), var(--accent-2));
        color: #fff;
        border: 0;
    }

    .btn-ghost {
        background: transparent;
        border: 1px solid rgba(0, 0, 0, 0.06);
        color: var(--text);
    }

    /* alerts */
    .alert {
        padding: 10px 12px;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .alert.success {
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #065f46;
    }

    .alert.error {
        background: #fff4f4;
        border: 1px solid #ffd2d2;
        color: #9b1c1c;
    }

    /* theme toggle */
    .theme-toggle {
        display: inline-flex;
        gap: 8px;
        align-items: center;
        justify-content: center;
        background: var(--glass);
        padding: 6px 8px;
        border-radius: 999px;
        cursor: pointer;
    }

    /* small screens adjustments */
    @media(max-width:420px) {
        .hero h1 {
            font-size: 20px;
        }

        .card {
            min-height: 110px;
            padding: 14px;
        }
    }

    /* accessibility focus */
    :focus {
        outline: 3px solid rgba(91, 75, 255, 0.14);
        outline-offset: 2px;
    }
</style>

<!-- ======================  
 Page Hero 
====================== -->
<section class="xl:pt-[180px] md:pt-42 sm:pt-36 pt-32" aria-label="Page hero section">
    <div class="main-container">
        <div class="text-center space-y-2 pb-14 lg:pb-[72px]">
            <span data-ns-animate data-delay="0.2" class="badge badge-yellow-v2">Services</span>
            <h1 data-ns-animate data-delay="0.2" class="font-normal lg:text-heading-2">
                Intelligent Automation
            </h1>
        </div>
    </div>
</section>

<!-- ========================= Hero ========================= -->
<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <div>
                <span class="eyebrow" aria-hidden="true">Services</span>
                <h1>Intelligent Automation</h1>
                <p class="lead">Use AI, machine learning and RPA to automate decisions, speed processes and improve user experience across hybrid apps.</p>
                <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                    <a href="#contact" class="btn btn-primary">Request demo</a>
                    <a href="/assets/brochure.pdf" class="btn btn-ghost">Download brochure</a>

                    <!-- theme toggle (JS will wire up) -->
                </div>
            </div>

            <figure class="hero-media" aria-hidden="true">
                <img src="<?php echo htmlspecialchars($img_src); ?>" alt="<?php echo htmlspecialchars($service['service_name']); ?>" loading="lazy" />
            </figure>
        </div>
    </div>
</section>

<!-- ========================= Main grid ========================= -->
<div class="container page-grid" id="main-content" role="region" aria-label="Service content">

    <!-- left/main column -->
    <main id="main" class="col-main" role="main">
        <section id="overview" aria-labelledby="overviewTitle">
            <h2 id="overviewTitle">Intelligent Automation: Making your apps smarter</h2>
            <p class="muted">Intelligent Automation (IA) combines AI, Machine Learning and RPA to automate decision-making, streamline processes and improve user experiences within hybrid applications.</p>

            <div class="cards" id="features" aria-live="polite">
                <article class="card" role="article" aria-label="AI-driven task automation">
                    <div class="icon" aria-hidden="true">🤖</div>
                    <div>
                        <h3>AI-Driven Task Automation</h3>
                        <p>Automate repetitive tasks with decision-aware flows, reducing manual errors and operational cost.</p>
                    </div>
                </article>

                <article class="card" role="article" aria-label="Intelligent chatbots">
                    <div class="icon" aria-hidden="true">💬</div>
                    <div>
                        <h3>Intelligent Chatbots</h3>
                        <p>24/7 conversational support with escalation paths and contextual guidance for end users.</p>
                    </div>
                </article>

                <article class="card" role="article" aria-label="Automated workflows">
                    <div class="icon" aria-hidden="true">🔁</div>
                    <div>
                        <h3>Automated Workflows</h3>
                        <p>End-to-end approvals and rule-based routing that remove bottlenecks and accelerate throughput.</p>
                    </div>
                </article>

                <article class="card" role="article" aria-label="Predictive analytics">
                    <div class="icon" aria-hidden="true">📈</div>
                    <div>
                        <h3>Predictive Analytics</h3>
                        <p>Use ML to forecast demand, churn and SLA risks so you can take proactive measures.</p>
                    </div>
                </article>

                <article class="card" role="article" aria-label="Data processing">
                    <div class="icon" aria-hidden="true">🧾</div>
                    <div>
                        <h3>Data Processing Automation</h3>
                        <p>Streamline collection, cleansing and canonicalization for analytics-ready datasets.</p>
                    </div>
                </article>

                <article class="card" role="article" aria-label="Hybrid app automation">
                    <div class="icon" aria-hidden="true">⚙️</div>
                    <div>
                        <h3>Hybrid App Automation</h3>
                        <p>Background sync, contextual notifications and progressive onboarding to boost retention.</p>
                    </div>
                </article>
            </div>



        </section>
    </main>
     <!-- process grid -->
            <section class="section" aria-labelledby="process-heading">
                <div class="section-head">
                    <h2 id="process-heading">Our Process: How we deliver Intelligent Automation</h2>
                    <p style="color:var(--color-accent,#6c757d)">We follow a proven approach combining discovery, ML model selection, robust engineering and continuous improvement.</p>
                </div>

                <div class="process-grid" id="process-grid">
                    <div class="process-item animate-hidden" data-order="6" aria-hidden="true">
                        <img src="https://jirehsol.b-cdn.net/_next/static/media/hybrid_last_cards_icon-1.b1cb050f.svg" alt="Plan" />
                        <h3>Plan</h3>
                        <p>Discovery, ROI analysis and architecture selection — we identify the right automation targets.</p>
                    </div>
                    <div class="process-item animate-hidden" data-order="7" aria-hidden="true">
                        <img src="https://jirehsol.b-cdn.net/_next/static/media/hybrid_last_cards_icon-2.8d369c33.svg" alt="Design" />
                        <h3>Design</h3>
                        <p>Design intuitive user flows and automation rules with measurable KPIs.</p>
                    </div>
                    <div class="process-item animate-hidden" data-order="8" aria-hidden="true">
                        <img src="https://jirehsol.b-cdn.net/_next/static/media/hybrid_last_cards_icon-3.b43072ed.svg" alt="Develop" />
                        <h3>Develop</h3>
                        <p>Integrate AI models, RPA bots and back-end services into your hybrid app.</p>
                    </div>
                    <div class="process-item animate-hidden" data-order="9" aria-hidden="true">
                        <img src="https://jirehsol.b-cdn.net/_next/static/media/hybrid_last_cards_icon-4.9a92e1fc.svg" alt="Test" />
                        <h3>Test</h3>
                        <p>Thorough testing (functional, performance, model drift & security) before launch.</p>
                    </div>
                    <div class="process-item animate-hidden" data-order="10" aria-hidden="true">
                        <img src="https://jirehsol.b-cdn.net/_next/static/media/hybrid_last_cards_icon-5.8b46ebea.svg" alt="Deploy" />
                        <h3>Deploy</h3>
                        <p>Deploy across platforms, with CI/CD and monitoring dashboards in place.</p>
                    </div>
                    <div class="process-item animate-hidden" data-order="11" aria-hidden="true">
                        <img src="https://jirehsol.b-cdn.net/_next/static/media/hybrid_last_cards_icon-6.6fe4f95f.svg" alt="Maintain" />
                        <h3>Maintain</h3>
                        <p>Continuous improvement, model retraining and dedicated support for optimal ROI.</p>
                    </div>
                </div>
            </section>

        </div>


    <!-- Table of Contents / Sidebar -->
    <aside class="lg:max-w-[449px] w-full lg:block lg:sticky lg:top-20 hidden" data-ns-animate data-delay="0.3">
        <div class="col-span-12 lg:col-span-6 rounded-[20px] bg-white dark:bg-background-8" style="margin-bottom:30px;padding-bottom:20px;">
            <div style="padding: 30px;">
                <figure class="lg:max-w-[198px] lg:block hidden">
                    <img src="images/shared/dark-logo.png" alt="NextSaaS" class="dark:invert" />
                </figure>
                <figure class="max-w-[44px] lg:hidden block">
                    <img src="images/shared/favicon-l.png" alt="NextSaaS" class="w-full dark:hidden block" />
                    <img src="images/shared/favicon.png" alt="NextSaaS" class="w-full dark:block hidden" />
                </figure>
            </div>
            <h2 class="text-lg font-semibold" style="padding-left: 30px;">Mohphret Technologies LLP</h2>
            <div class="space-y-2 text-sm text-secondary dark:text-accent/70 mb-6">
                <p style="padding-left: 30px;">Questions about this service? We're happy to help. Use the contact form or reach us directly at <a href="mailto:info@mohphret.com" class="text-accent">info@mohphret.com</a>.</p>
                <p class="text-sm text-muted" style="padding-left: 30px;">Office hours: Mon–Fri, 9:00 AM — 6:00 PM IST</p>
                <ul class="flex flex-col md:flex-row gap-4 mb-7 md:mb-14 max-md:w-full" style="padding-left: 30px;padding-top:20px;">

                    <li data-ns-animate data-delay="0.5" data-direction="left" data-offset="50">
                        <a href="https://goo.gl/maps/YourBusinessLocation" target="_blank" rel="noopener" class="btn btn-white max-md:btn-md w-full md:w-auto max-md:mx-auto btn-xl hover:btn-secondary dark:btn-transparent dark:hover:btn-accent" aria-label="Get directions">
                            <span>Get directions</span>
                        </a>
                    </li>
                    <li data-ns-animate data-delay="0.3" data-direction="left" data-offset="50">
                        <a href="tel:+918511911658" class="btn btn-xl btn-primary md:w-auto w-[90%] h-[52px] hover:btn-secondary dark:hover:btn-accent dark:hover:btn-transparent" aria-label="Call us">
                            <span>+91 85119 11658</span>
                        </a>
                    </li>
                </ul>

            </div>

        </div>

        <div class=" col-span-12 lg:col-span-6">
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
                    Thank you — your inquiry has been received. We'll contact you shortly.
                </div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] === 'stored_mailfail'): ?>
                <div class="mb-4 p-4 rounded bg-yellow-50 border border-yellow-200 text-yellow-800">
                    Your inquiry was saved but the notification email couldn't be sent. We'll follow up soon.
                </div>
            <?php endif; ?>

            <form
                id="contactForm"
                action=""
                method="POST"
                data-ns-animate
                data-delay="0.5"
                class="p-6 lg:p-[42px] rounded-[20px] bg-white dark:bg-background-8">
                <fieldset class="space-y-2 mb-8">
                    <label
                        for="service_inquiry"
                        class="text-tagline-1 text-secondary dark:text-accent font-medium block">
                        Service Inquiry For
                    </label>
                    <input
                        type="text"
                        name="service_inquiry"
                        id="service_inquiry"
                        value="Intelligent Automation"
                        readonly
                        class="w-full block border border-stroke-3 bg-background-1 dark:border-stroke-7 dark:bg-background-6 py-3 px-[18px] rounded-full h-12 focus:outline-none focus:ring-0 focus:ring-offset-0 placeholder:text-tagline-1 placeholder:font-normal font-normal placeholder:text-secondary/60 dark:placeholder:text-accent/60 dark:text-accent shadow-1" />
                </fieldset>
                <fieldset class="space-y-2 mb-8">
                    <label
                        for="name"
                        class="text-tagline-1 text-secondary dark:text-accent font-medium block">
                        Your name
                    </label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        placeholder="Enter your name"
                        class="w-full block border border-stroke-3 bg-background-1 dark:border-stroke-7 dark:bg-background-6 py-3 px-[18px] rounded-full h-12 focus:outline-none focus:ring-0 focus:ring-offset-0 placeholder:text-tagline-1 placeholder:font-normal font-normal placeholder:text-secondary/60 dark:placeholder:text-accent/60 dark:text-accent shadow-1" />
                </fieldset>
                <fieldset class="space-y-2 mb-8">
                    <label
                        for="email"
                        class="text-tagline-1 text-secondary dark:text-accent font-medium block">
                        Email address
                    </label>
                    <input
                        type="text"
                        name="email"
                        id="email"
                        placeholder="Enter your email address"
                        class="w-full block border border-stroke-3 bg-background-1 dark:border-stroke-7 dark:bg-background-6 py-3 px-[18px] rounded-full h-12 focus:outline-none focus:ring-0 focus:ring-offset-0 placeholder:text-tagline-1 placeholder:font-normal font-normal dark:text-accent placeholder:text-secondary/60 dark:placeholder:text-accent/60 shadow-1" />
                </fieldset>
                <fieldset class="space-y-2 mb-8">
                    <label
                        for="phone"
                        class="text-tagline-1 text-secondary dark:text-accent font-medium block">
                        Phone Number
                    </label>
                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        placeholder="Enter your phone number"
                        class="w-full block border border-stroke-3 bg-background-1 dark:border-stroke-7 dark:bg-background-6 py-3 px-[18px] rounded-full h-12 focus:outline-none focus:ring-0 focus:ring-offset-0 placeholder:text-tagline-1 placeholder:font-normal font-normal dark:text-accent placeholder:text-secondary/60 dark:placeholder:text-accent/60 shadow-1" />
                </fieldset>
                <fieldset class="space-y-2">
                    <label
                        for="message"
                        class="text-tagline-1 text-secondary dark:text-accent font-medium block">
                        Message
                    </label>
                    <textarea
                        name="message"
                        id="message"
                        placeholder="Enter your message"
                        class="w-full min-h-[115px] block border border-stroke-3 bg-background-1 dark:border-stroke-7 dark:bg-background-6 py-3 px-[18px] rounded-xl focus:outline-none focus:ring-0 focus:ring-offset-0 placeholder:text-tagline-1 placeholder:font-normal font-normal placeholder:text-secondary/60 dark:placeholder:text-accent/60 dark:text-accent shadow-1"></textarea>
                </fieldset>
                <fieldset class="flex mt-4 items-center gap-2 mb-4">
                    <label for="agree-terms" class="flex items-center gap-x-3">
                        <input id="agree-terms" name="consent" type="checkbox" class="sr-only peer" required />
                        <span
                            class="size-4 rounded-full border border-stroke-3 dark:border-stroke-7 relative after:absolute after:size-2.5 after:bg-primary-500 after:rounded-full after:top-1/2 after:left-1/2 after:-translate-x-1/2 after:-translate-y-1/2 after:opacity-0 peer-checked:after:opacity-100 peer-checked:border-primary-500 cursor-pointer"></span>
                    </label>
                    <label
                        for="agree-terms"
                        class="text-tagline-3 text-secondary/60 dark:text-accent/60 cursor-pointer">
                        I consent to the collection and use of my personal data for communication
                        and service improvement.
                    </label>
                </fieldset>

                <button
                    id="submitContact"
                    type="button"
                    class="btn btn-md btn-secondary hover:btn-primary dark:btn-accent w-full before:content-none first-letter:uppercase">
                    Submit
                </button>
            </form>
        </div>
    </aside>
</div>
</div>

<!-- ========================= Client-side scripts ========================= -->
<script>
    (function() {
        // theme: respects saved preference, system preference, toggles with button
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const themeLabel = document.getElementById('themeLabel');
        const body = document.body;

        const saved = localStorage.getItem('site-theme'); // 'dark' | 'light' | null
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

        function applyTheme(t) {
            if (t === 'dark') {
                body.classList.add('dark');
                themeIcon.textContent = '🌙';
                themeLabel.textContent = 'Dark';
            } else {
                body.classList.remove('dark');
                themeIcon.textContent = '☀️';
                themeLabel.textContent = 'Light';
            }
        }

        // initial
        if (saved) {
            applyTheme(saved);
        } else {
            applyTheme(prefersDark ? 'dark' : 'light');
        }

        // toggle
        if (themeToggle) {
            themeToggle.addEventListener('click', function() {
                const isDark = body.classList.contains('dark');
                const next = isDark ? 'light' : 'dark';
                applyTheme(next);
                localStorage.setItem('site-theme', next);
            });
        }

        // simple reveal-on-scroll for cards (lightweight)
        const reveals = document.querySelectorAll('.card, .process-item');
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries, obs) => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.style.opacity = 1;
                        e.target.style.transform = 'none';
                        obs.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0.12
            });
            reveals.forEach(el => {
                el.style.opacity = 0;
                el.style.transform = 'translateY(8px)';
                io.observe(el);
            });
        } else {
            reveals.forEach(el => {
                el.style.opacity = 1;
                el.style.transform = 'none';
            });
        }

        // form: client-side validation + UX messages
        const form = document.getElementById('contactForm');
        const clientMsg = document.getElementById('formClientMessage');
        if (form) {
            form.addEventListener('submit', function(e) {
                // quick client checks
                const name = (form.name.value || '').trim();
                const email = (form.email.value || '').trim();
                const consent = !!form.consent.checked;
                // reset message
                clientMsg.style.display = 'none';
                clientMsg.textContent = '';

                if (!name || !email) {
                    e.preventDefault();
                    clientMsg.style.display = 'block';
                    clientMsg.className = 'alert error';
                    clientMsg.textContent = 'Please provide your name and a valid email.';
                    return;
                }
                const emailRx = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRx.test(email)) {
                    e.preventDefault();
                    clientMsg.style.display = 'block';
                    clientMsg.className = 'alert error';
                    clientMsg.textContent = 'Please provide a valid email address.';
                    return;
                }
                if (!consent) {
                    e.preventDefault();
                    clientMsg.style.display = 'block';
                    clientMsg.className = 'alert error';
                    clientMsg.textContent = 'Please accept the consent checkbox to continue.';
                    return;
                }

                // show a submitting message (server will return final)
                clientMsg.style.display = 'block';
                clientMsg.className = 'alert';
                clientMsg.textContent = 'Submitting…';
            });
        }

        // accessibility: focus visible for keyboard users handled by CSS :focus above

    })();
</script>

<?php
// optional subscribe block and footer (keeps original structure)
@include 'subscribe.php';
echo '</main>'; // keep this depending on your header.php structure
include 'footer.php';
?>