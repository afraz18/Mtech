<?php
$page_title = "Frequently Asked Questions - Mohphret Technologies LLP";
$page_description = "Find answers to the most frequently asked questions about Mohphret Technologies LLP, our services, policies, and more.";
$page_keywords = "FAQ, Frequently Asked Questions, Support, Help, Mohphret Technologies LLP";
include 'header.php';
?>
<main>
    <!-- ======================  
 Page Hero 
====================== -->

    <section class="xl:pt-[180px] md:pt-42 sm:pt-36 pt-32 {=$class}" aria-label="Page hero section">
        <div class="main-container">
            <!-- Hero content -->
            <div class="text-center space-y-2 pb-14 lg:pb-[72px]">
                <span data-ns-animate data-delay="0.1" class="badge badge-cyan"
                    class="hero-badge text-tagline-1 inline-block text-secondary dark:text-accent">
                    <a href="index.php"
                        class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-300">Home</a>
                    <span class="mx-2">-</span>
                    <a href="#"
                        class="hover:text-primary-500 dark:hover:text-primary-400 transition-colors duration-300">Frequently
                        asked questions</a>
                </span>
                <h1 data-ns-animate data-delay="0.2" class="font-normal lg:text-heading-2">Frequently asked
                    questions</h1>
                <p data-ns-animate data-delay="0.4" class="max-w-[600px] mx-auto">
                    By offering concise and informative responses, this section helps users find solutions
                    without the need to contact customer support, saving time
                </p>
            </div>
        </div>
    </section>

    <!-- =========================
FAQ section
===========================-->
    <?php

    // get all FAQs grouped by tab
    $stmt = $conn->prepare("SELECT tab, question, answer FROM faqs ORDER BY tab, id");
    $stmt->execute();
    $faqs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // group by tab
    $faqTabs = [];
    foreach ($faqs as $faq) {
        $faqTabs[$faq['tab']][] = $faq;
    }
    ?>

    <section class="py-[10px]">
        <div class="main-container">
            <!-- =========================
FAQ Tab section
===========================-->
            <div class="py-[70px]">
                <!-- for above md devices  -->
                <div role="tablist" data-ns-animate data-delay="0.5"
                    class="hidden md:flex tab-bar justify-center items-center border-b border-stroke-2 dark:border-stroke-6 relative">
                    <!-- active-tab-bar  -->
                    <div class="active-tab-bar"></div>

                    <?php foreach ($faqTabs as $tabName => $questions): ?>
                        <button
                            class="py-3 cursor-pointer focus-visible:outline-0 px-10 -mb-px data-[state=selected]:text-secondary text-secondary/60 dark:data-[state=selected]:text-accent dark:text-accent/60">
                            <span class="text-tagline-1 font-medium"><?= ucwords(str_replace('_', ' ', $tabName)) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- for less md devices  -->
                <div class="tab-mobile flex items-center flex-wrap md:hidden gap-4">
                    <?php foreach ($faqTabs as $tabName => $questions): ?>
                        <button
                            class="py-3 cursor-pointer focus-visible:outline-0 px-10 -mb-px data-[state=selected]:text-secondary text-secondary/60 dark:data-[state=selected]:text-accent dark:text-accent/60">
                            <span class="text-tagline-1 font-medium"><?= ucwords(str_replace('_', ' ', $tabName)) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>



            <!-- general tab  -->
            <!-- =========================
General Faq section
===========================-->
            <?php foreach ($faqTabs as $tabName => $questions): ?>
                <div data-ns-animate data-delay="0.6" data-instant>
                    <div class="tab-content max-w-[850px] mx-auto space-y-4 {=$class}" data-display="block">
                        <?php foreach ($questions as $i => $faq): ?>
                            <div
                                class="accordion-item <?= $i === 0 ? 'active-accordion' : '' ?> bg-background-1 dark:bg-background-6 rounded-[20px] px-8">
                                <button
                                    class="accordion-action flex items-center cursor-pointer justify-between pt-8 pb-8 w-full">
                                    <span class="flex-1 text-left text-heading-6 font-normal text-secondary dark:text-accent">
                                        <?= htmlspecialchars($faq['question']) ?>
                                    </span>
                                    <span class="sm:ml-auto ml-2.5 block accordion-arrow">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" width="16" height="16">
                                            <path stroke-opacity="0.8" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"
                                                class="stroke-secondary dark:stroke-accent" />
                                        </svg>
                                    </span>
                                </button>
                                <div class="accordion-content">
                                    <div class="border-t border-t-stroke-2 dark:border-t-stroke-6 pt-6 pb-8">
                                        <p><?= nl2br(htmlspecialchars($faq['answer'])) ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </section>

    <!-- =========================
Contact section
===========================-->
    <section class="pt-[100px] pb-[200px]">
        <div class="main-container">
            <div class="space-y-[70px]">
                <!-- heading -->
                <div class="max-w-[850px] md:w-full mx-auto text-center space-y-5">
                    <span data-ns-animate data-delay="0.2" class="badge badge-cyan">Contact</span>
                    <div class="space-y-3">
                        <h2 id="contact-heading" data-ns-animate data-delay="0.3">Still have questions?</h2>
                        <p data-ns-animate data-delay="0.4" class="max-w-[442px] sm:w-full mx-auto">
                            If your question isn't listed here, feel free to contact us or start a live chat with
                            our team. We're happy to help!
                        </p>
                    </div>
                </div>

                <!-- form -->
                <div data-ns-animate data-delay="0.5"
                    class="contact-form max-w-[850px] md:w-full mx-auto bg-white dark:bg-background-6 rounded-[20px] p-5 sm:p-[42px] shadow-lg">

                    <!-- Success/Error Message -->
                    <div id="form-message" class="mb-4 hidden text-center font-medium"></div>

                    <form id="contactForm" action="contact_submit.php" method="POST" class="space-y-6">
                        <!-- Full Name -->
                        <div>
                            <label for="fullname"
                                class="block text-tagline-1 text-secondary dark:text-accent font-medium">Full
                                Name</label>
                            <input type="text" id="fullname" name="fullname" placeholder="Enter your name" required
                                class="w-full px-5 py-2 rounded-full border border-stroke-3 dark:border-stroke-6 dark:bg-background-6 dark:text-accent text-tagline-1 placeholder:text-secondary/60 focus:outline-none focus:border-primary-500" />
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label for="phone"
                                class="block text-tagline-1 text-secondary dark:text-accent font-medium">Phone
                                Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required
                                class="w-full px-5 py-2 rounded-full border border-stroke-3 dark:border-stroke-6 dark:bg-background-6 dark:text-accent text-tagline-1 placeholder:text-secondary/60 focus:outline-none focus:border-primary-500" />
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email"
                                class="block text-tagline-1 text-secondary dark:text-accent font-medium">Email
                                Address</label>
                            <input type="email" id="email" name="email" placeholder="Enter your email" required
                                class="w-full px-5 py-2 rounded-full border border-stroke-3 dark:border-stroke-6 dark:bg-background-6 dark:text-accent text-tagline-1 placeholder:text-secondary/60 focus:outline-none focus:border-primary-500" />
                        </div>

                        <!-- Subject -->
                        <div>
                            <label for="subject"
                                class="block text-tagline-1 text-secondary dark:text-accent font-medium">Subject</label>
                            <input type="text" id="subject" name="subject" placeholder="Enter subject" required
                                class="w-full px-5 py-2 rounded-full border border-stroke-3 dark:border-stroke-6 dark:bg-background-6 dark:text-accent text-tagline-1 placeholder:text-secondary/60 focus:outline-none focus:border-primary-500" />
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="message"
                                class="block text-tagline-1 text-secondary dark:text-accent font-medium">Message</label>
                            <textarea id="message" name="message" rows="5" placeholder="Enter your message" required
                                class="w-full px-5 py-3 rounded-xl border border-stroke-3 dark:border-stroke-6 dark:bg-background-6 dark:text-accent text-tagline-1 placeholder:text-secondary/60 focus:outline-none focus:border-primary-500"></textarea>
                        </div>

                        <!-- Terms Checkbox -->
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
                                        <a href="privacy-policy.php" class="text-primary-500 underline text-tagline-3"
                                            target="_blank" rel="noopener">Privacy Policy</a>.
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

                        <!-- Submit Button -->
                        <button type="submit"
                            class="btn btn-md btn-secondary dark:btn-accent w-full hover:btn-primary transition-all">
                            Submit
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Optional: AJAX Submission for Better UX -->
    <script>
        document.getElementById('contactForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            const messageBox = document.getElementById('form-message');

            fetch(form.action, {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    messageBox.classList.remove('hidden');
                    if (data.success) {
                        messageBox.textContent = data.message;
                        messageBox.classList.add('text-green-600');
                        form.reset();
                    } else {
                        messageBox.textContent = data.message;
                        messageBox.classList.add('text-red-600');
                    }
                })
                .catch(err => {
                    messageBox.classList.remove('hidden');
                    messageBox.textContent = 'Something went wrong. Please try again!';
                    messageBox.classList.add('text-red-600');
                });
        });
    </script>


    <?php
    include 'subscribe.php';
    echo '<main>';
    include 'footer.php';
    ?>