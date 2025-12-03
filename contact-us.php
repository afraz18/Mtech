<?php

$page_title = "Contact Us - Mohphret Technologies LLP";
$page_description = "Get in touch with Mohphret Technologies LLP for inquiries, project collaborations, or technical support.";
$page_keywords = "Contact, Support, Mohphret Technologies LLP, IT Solutions";

// Handle form submission: validate, store into DB, and send email
$form_errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include_once 'config.php'; // provides $conn (uses include_once to avoid duplicate include from header)

    $fullname = trim($_POST['fullname'] ?? '');
    $number = trim($_POST['number'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // basic validation
    if ($fullname === '') {
        $form_errors[] = 'Full name is required.';
    }
    if ($number === '') {
        $form_errors[] = 'Phone number is required.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_errors[] = 'A valid email address is required.';
    }
    if ($subject === '') {
        $form_errors[] = 'Subject is required.';
    }
    if ($message === '') {
        $form_errors[] = 'Message is required.';
    }
    if (!isset($_POST['terms']) || !isset($_POST['dataConsent'])) {
        $form_errors[] = 'Both consents are required to proceed.';
    }

    if (empty($form_errors)) {
        $created_at = date('Y-m-d H:i:s');

        // insert into database using prepared statements
        $stmt = mysqli_prepare($conn, "INSERT INTO contact_messages (fullname, number, email, subject, message, created_at) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssssss', $fullname, $number, $email, $subject, $message, $created_at);
            $exec = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($exec) {
                // prepare and send notification email
                $to = 'info@mohphrettechnologies.com';
                $email_subject = "Website Contact: " . (strlen($subject) > 150 ? substr($subject, 0, 147) . '...' : $subject);
                $email_body = "You have received a new message from the website contact form.\n\n";
                $email_body .= "Full Name: " . $fullname . "\n";
                $email_body .= "Phone: " . $number . "\n";
                $email_body .= "Email: " . $email . "\n";
                $email_body .= "Subject: " . $subject . "\n\n";
                $email_body .= "Message:\n" . $message . "\n";

                // Use a site sender to avoid being blocked by mail providers
                $headers = "From: Mohphret Website <noreply@" . ($_SERVER['HTTP_HOST'] ?? 'mohphrettechnologies.com') . ">\r\n";
                $headers .= "Reply-To: " . $email . "\r\n";
                $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

                $mail_sent = mail($to, $email_subject, $email_body, $headers);

                if ($mail_sent) {
                    // redirect to avoid duplicate form submission
                    header('Location: contact-us.php?status=success');
                    exit;
                } else {
                    // email failed but we saved the message — surface a notice
                    header('Location: contact-us.php?status=stored_mailfail');
                    exit;
                }
            } else {
                $form_errors[] = 'Failed to save your message. Please try again later.';
            }
        } else {
            $form_errors[] = 'Database error (could not prepare statement).';
        }
    }
}

include 'header.php';
?>
<main>
    <!-- =========================
Contact
===========================-->
    <section class="pt-7 pb-14 md:pb-16 lg:pb-20 xl:pb-[100px] xl:pt-[150px]" aria-label="Contact Information and Form">
        <div class="main-container">
            <div class="space-y-[70px]">
                <!-- heading  -->
                <div class="max-w-[680px] mx-auto text-center space-y-3">
                    <span data-ns-animate data-delay="0.2" class="badge badge-yellow-v2">Contact Us</span>
                    <h2 data-ns-animate data-delay="0.2">“Empowering you with seamless support, every step of the way.”
                    </h2>
                    <p data-ns-animate data-delay="0.3">
                        At <strong>MOHPHRET TECHNOLOGIES LLP</strong>, we believe great technology deserves great
                        support — always ready, always reliable.
                    </p>
                </div>

                <div
                    class="flex lg:items-start flex-col justify-center items-center gap-10 lg:flex-row lg:gap-8 xl:gap-[70px]">
                    <!-- contact info cards  -->
                    <div data-ns-animate data-delay="0.4" class="flex flex-col gap-8 md:flex-row lg:flex-col">
                        <!-- contact info one  -->
                        <div
                            class="bg-secondary dark:bg-background-6 rounded-[20px] p-11 space-y-6 w-full md:max-w-[371px] text-center relative overflow-hidden">
                            <!-- bg overlay  -->
                            <figure
                                class="absolute select-none pointer-events-none size-[350px] overflow-hidden top-[-187px] left-[174px] -rotate-[78deg]">
                                <img src="images/gradient/gradient-22.png" alt="Decorative gradient overlay"
                                    class="size-full object-cover" />
                            </figure>
                            <figure class="size-10 overflow-hidden mx-auto">
                                <img src="images/icons/home.svg" alt="Office location icon"
                                    class="size-full object-cover" />
                            </figure>

                            <div class="space-y-2.5">
                                <p class="text-heading-6 text-accent">Our Address</p>
                                <p class="text-accent/60">129, Unity Park, Custom Road, near St. Francis School, Chala,
                                    Vapi, Gujarat 396191</p>
                            </div>
                        </div>

                        <!-- contact info two  -->
                        <div
                            class="card-item bg-secondary dark:bg-background-6 rounded-[20px] p-11 w-full md:max-w-[371px] text-center relative overflow-hidden">
                            <!-- bg overlay  -->
                            <figure
                                class="absolute size-[350px] select-none pointer-events-none overflow-hidden top-[-206px] left-[-36px] rotate-[62deg]">
                                <img src="images/gradient/gradient-17.png" alt="Decorative gradient overlay"
                                    class="size-full object-cover" />
                            </figure>

                            <div class="space-y-6">
                                <figure class="size-10 overflow-hidden mx-auto">
                                    <img src="images/icons/mail-open.svg" alt="Email icon"
                                        class="size-full object-cover" />
                                </figure>

                                <div class="space-y-2.5">
                                    <p class="text-heading-6 text-accent">Email Us</p>
                                    <p class="text-accent/60">
                                        <a href="mailto:info@mohphrettechnologies.com">info@mohphrettechnologies.com</a>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- contact info three  -->
                        <div
                            class="bg-secondary dark:bg-background-6 rounded-[20px] p-11 w-full md:max-w-[371px] text-center relative overflow-hidden">
                            <!-- bg-overlay  -->
                            <figure
                                class="size-[450px] top-[-264px] left-[-255px] absolute select-none pointer-events-none">
                                <img src="images/gradient/gradient-6.png" alt="Decorative gradient overlay" />
                            </figure>

                            <div class="space-y-6">
                                <figure class="size-10 overflow-hidden mx-auto">
                                    <img src="images/icons/phone-right.svg" alt="Phone icon"
                                        class="size-full object-cover" />
                                </figure>

                                <div class="space-y-2.5">
                                    <p class="text-heading-6 text-accent">Call Us</p>
                                    <p class="text-accent/60">
                                        <a href="tel:+919714584578">+91 9714584578</a><br>
                                        <a href="tel:+918511911658">+91 8511911658</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- contact form  -->
                    <div data-ns-animate data-delay="0.3"
                        class="max-w-[847px] w-full mx-auto bg-white dark:bg-background-6 rounded-4xl p-6 md:p-8 lg:p-11">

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
                                Thank you — your message has been sent. We will contact you shortly.
                            </div>
                        <?php elseif (isset($_GET['status']) && $_GET['status'] === 'stored_mailfail'): ?>
                            <div class="mb-4 p-4 rounded bg-yellow-50 border border-yellow-200 text-yellow-800">
                                Your message was saved but the notification email couldn't be sent. We'll follow up soon.
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" class="space-y-8">

                            <!-- name and phone number -->
                            <div class="flex items-center flex-col md:flex-row gap-8 justify-between">

                                <!-- name -->
                                <div class="space-y-2 lg:max-w-[364px] w-full">
                                    <label for="fullname"
                                        class="block text-tagline-2 text-secondary dark:text-accent font-medium">Full
                                        Name</label>
                                    <input type="text" id="fullname" name="fullname" placeholder="Enter your full name"
                                        required autocomplete="name"
                                        class="w-full px-[18px] py-3 h-[48px] xl:h-[41px] rounded-full border border-stroke-3 dark:border-stroke-7 bg-background-1 dark:bg-background-6 text-tagline-2 dark:text-accent placeholder:text-secondary/60 dark:placeholder:text-accent/60 focus:outline-none focus:border-secondary dark:focus-visible:border-stroke-4/20" />
                                </div>

                                <!-- phone number -->
                                <div class="space-y-2 max-w-[364px] w-full">
                                    <label for="number"
                                        class="block text-tagline-2 text-secondary dark:text-accent font-medium">Phone
                                        Number</label>
                                    <input type="tel" id="number" name="number" placeholder="Enter your phone number"
                                        required autocomplete="tel"
                                        class="w-full px-[18px] py-3 h-[48px] xl:h-[41px] rounded-full border border-stroke-3 dark:border-stroke-7 bg-background-1 dark:bg-background-6 text-tagline-2 dark:text-accent placeholder:text-secondary/60 dark:placeholder:text-accent/60 focus:outline-none focus:border-secondary dark:focus-visible:border-stroke-4/20" />
                                </div>
                            </div>

                            <!-- email -->
                            <div class="space-y-2">
                                <label for="email"
                                    class="block text-tagline-2 text-secondary dark:text-accent font-medium">Email
                                    Address</label>
                                <input type="email" id="email" name="email" placeholder="Enter your email address"
                                    required autocomplete="email"
                                    class="w-full px-[18px] py-3 h-[48px] xl:h-[41px] rounded-full border border-stroke-3 dark:border-stroke-7 bg-background-1 dark:bg-background-6 text-tagline-2 dark:text-accent placeholder:text-secondary/60 dark:placeholder:text-accent/60 focus:outline-none focus:border-secondary dark:focus-visible:border-stroke-4/20" />
                            </div>

                            <!-- subject -->
                            <div class="space-y-2">
                                <label for="subject"
                                    class="block text-tagline-2 text-secondary dark:text-accent font-medium">Subject</label>
                                <input type="text" id="subject" name="subject" placeholder="How can we assist you?"
                                    required
                                    class="w-full px-[18px] py-3 h-[48px] xl:h-[41px] rounded-full border border-stroke-3 dark:border-stroke-7 bg-background-1 dark:bg-background-6 text-tagline-2 dark:text-accent placeholder:text-secondary/60 dark:placeholder:text-accent/60 focus:outline-none focus:border-secondary dark:focus-visible:border-stroke-4/20" />
                            </div>

                            <!-- message -->
                            <div class="space-y-2">
                                <label for="message"
                                    class="block text-tagline-2 text-secondary dark:text-accent font-medium">Your
                                    Message</label>
                                <textarea id="message" name="message" rows="7" placeholder="Write your message here..."
                                    required
                                    class="w-full px-[18px] py-3 rounded-xl border border-stroke-3 dark:border-stroke-7 bg-background-1 dark:bg-background-6 text-tagline-2 dark:text-accent placeholder:text-secondary/60 dark:placeholder:text-accent/60 focus:outline-none focus:border-secondary dark:focus-visible:border-stroke-4/20"></textarea>
                            </div>

                            <!-- terms checkbox -->
                            <fieldset class="flex items-center gap-2 mb-4">
                                <div class="space-y-3">
                                    <!-- Terms & Conditions + Privacy Policy -->
                                    <div class="flex items-start gap-2">
                                        <input type="checkbox" id="terms" name="terms" required
                                            class="mt-1 h-4 w-4 text-primary-500 border-stroke-1 rounded focus:ring-primary-600 dark:border-stroke-7">
                                        <label for="terms"
                                            class="text-tagline-3 cursor-pointer text-secondary/60 dark:text-accent/60">
                                            I agree to the
                                            <a href="terms-and-conditions.php"
                                                class="text-primary-500 underline text-tagline-3" target="_blank"
                                                rel="noopener">Terms & Conditions</a>
                                            and
                                            <a href="privacy-policy.php"
                                                class="text-primary-500 underline text-tagline-3" target="_blank"
                                                rel="noopener">Privacy Policy</a>.
                                        </label>
                                    </div>

                                    <!-- User Consent for Data -->
                                    <div class="flex items-start gap-2">
                                        <input type="checkbox" id="dataConsent" name="dataConsent" required
                                            class="mt-1 h-4 w-4 text-primary-500 border-stroke-1 rounded focus:ring-primary-600 dark:border-stroke-7">
                                        <label for="dataConsent"
                                            class="text-tagline-3 cursor-pointer text-secondary/60 dark:text-accent/60">
                                            I consent to the collection and use of my personal data for communication
                                            and service improvement.
                                        </label>
                                    </div>

                                    <span class="text-xs text-secondary/60 dark:text-accent/60 italic ml-2">
                                        Both consents are required to proceed.
                                    </span>
                                </div>

                            </fieldset>

                            <!-- submit button -->
                            <button type="submit"
                                class="btn btn-md btn-secondary w-full hover:btn-primary dark:btn-accent before:content-none first-letter:uppercase">
                                Send Message
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- =========================
    Contact Map
    ===========================-->
    <section class="md:pt-[80px] lg:pt-[100px] pb-[10px] md:pb-[10px] lg:pb-[20px]" aria-label="Location Map">
        <div class="main-container">
            <div data-ns-animate data-delay="0.1" class="rounded-[20px] bg-white dark:bg-background-6 p-2.5 shadow-md">
                <div class="w-full overflow-hidden rounded-2xl">
                    <iframe title="" aria-label="Locator map" id="datawrapper-chart-hUoGr" src="https://datawrapper.dwcdn.net/hUoGr/1/" scrolling="no" frameborder="0" style="border: none;" width="1350" height="775" data-external="1"></iframe>
                </div>
            </div>
        </div>
    </section>


    <?php
    include 'subscribe.php';
    echo '</main>';
    include 'footer.php';
    ?>