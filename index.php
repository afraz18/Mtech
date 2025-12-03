<?php


// Dynamic SEO variables
$page_title = isset($page_title) ? $page_title : "Home - Mohphret Technologies LLP";
$page_description = isset($page_description) ? $page_description : "Mohphret Technologies LLP is a leading IT services and consulting company specializing in digital transformation, software development, and innovative technology solutions.";
$page_keywords = isset($page_keywords) ? $page_keywords : "IT Services, Software Development, Digital Transformation, Mohphret Technologies LLP";
$page_author = isset($page_author) ? $page_author : "Mohphret Technologies LLP";

include 'header.php';
?>
<main>
    <!-- =========================
Hero section
===========================-->
    <section
        class="hero-section relative pt-[180px] sm:pt-[100px] 2xl:pt-[264px] pb-[20px] overflow-hidden">
        <figure
            data-ns-animate
            data-delay="0.1"
            data-direction="right"
            data-offset="100"
            class="opacity-0 absolute top-0 right-0 z-[-1] size-[882px]">
            <img
                src="images/home-page-4/web-host-hero-pattern.png"
                alt="web hosting hero"
                class="w-full h-full object-cover" />
        </figure>
        <div class="main-container">
            <div class="grid grid-cols-12 items-start">
                <div class="col-span-12 xl:col-span-6">
                    <div class="text-center xl:text-left relative z-[1]">
                        <span data-ns-animate data-delay="0.1" class="opacity-0 badge badge-cyan">
                            Powered by Mohphret Technologies
                        </span>

                        <div class="mt-5 mb-14 space-y-4 max-w-[800px] xl:max-w-full mx-auto xl:mx-0">
                            <h1 data-ns-animate data-delay="0.2" class="opacity-0">
                                Transform Ideas Into Scalable Solutions
                            </h1>
                            <p data-ns-animate data-delay="0.3" class="opacity-0">
                                Mohphret Technologies LLP builds, manages, and scales next-generation web, mobile, and cloud solutions that
                                empower innovation, automation, and business growth.
                            </p>

                            <div data-ns-animate data-delay="0.35" class="opacity-0">
                                <div
                                    class="flex flex-col sm:flex-row items-center gap-3 px-4 py-3 mt-3 rounded-full bg-primary/10 text-primary font-medium text-sm border border-primary/20 shadow-sm text-center sm:text-left
                                           dark:bg-white/5 dark:text-white dark:border-white/10" style="width: fit-content;"
                                    role="status" aria-live="polite">
                                    <span class="text-primary dark:text-white break-words max-w-[450px]">
                                        <span class="text-primary dark:text-white text-sm sm:text-base leading-tight">
                                            <strong>Exclusive Offer:</strong> Get <span class="font-semibold">Free 1-Year Hosting, Domain &amp; Maintenance.</span><br>
                                            <span class="opacity-80">Hurry! Limited-time offer. <a href="terms-&-conditions" class="underline hover:no-underline opacity-90">Terms &amp; Conditions apply</a></span>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <ul class="flex flex-col md:flex-row gap-4 mb-7 md:mb-14 max-md:w-full">
                            <li data-ns-animate data-delay="0.3" data-direction="left" data-offset="50">
                                <a
                                    href="get-quote"
                                    class="btn btn-xl btn-primary md:w-auto w-[90%] h-[52px] hover:btn-secondary dark:hover:btn-accent dark:hover:btn-transparent">
                                    <span>Get a Free Quote</span>
                                </a>
                            </li>
                            <li data-ns-animate data-delay="0.5" data-direction="left" data-offset="50">
                                <a
                                    href="contact-us"
                                    class="btn btn-white max-md:btn-md w-full md:w-auto max-md:mx-auto btn-xl hover:btn-secondary dark:btn-transparent dark:hover:btn-accent">
                                    <span>Contact Us</span>
                                </a>
                            </li>
                        </ul>

                    </div>
                </div>

                <div class="col-span-12 xl:col-span-6 relative z-[1]">
                    <figure class="max-w-[679px] mx-auto xl:mx-0 mt-12 relative xl:-mt-20">
                        <img
                            data-ns-animate
                            data-delay="0.5"
                            data-direction="up"
                            src="images/home-page-4/home-1.png"
                            alt="web hosting hero"
                            class="w-full h-full opacity-0" />

                    </figure>
                </div>
            </div>
        </div>
    </section>


    <!-- =========================
Indutrys section
===========================-->
    <section data-ns-animate data-delay="0.6" data-instant class="py-14" aria-label="Trusted partners">
        <div class="main-container">
            <div class="text-center space-y-[22px]">
                <!-- marquee -->
                <div class="relative">
                    <div
                        class="absolute left-0 top-0 h-full w-[15%] md:w-[20%] bg-gradient-to-r from-background-2 to-transparent dark:from-background-5 z-40"></div>
                    <div
                        class="absolute right-0 top-0 h-full w-[15%] md:w-[20%] bg-gradient-to-l from-background-2 to-transparent dark:from-background-5 z-40"></div>

                    <div class="logos-marquee-container" role="marquee">
                        <div class="flex items-center gap-8 justify-center py-2.5">
                            <figure class="min-w-[140px] md:min-w-[201px] ml-8">
                                <img
                                    src="https://pronext.co.in/assets/img/logo/logo.png"
                                    alt="Client 1 logo"
                                    loading="lazy"
                                    class="dark:hidden" />
                                <img
                                    src="https://pronext.co.in/assets/img/logo/logo.png"
                                    alt="Client 1 logo"
                                    loading="lazy"
                                    class="hidden dark:inline-block" />
                            </figure>
                            <figure class="min-w-[140px] md:min-w-[201px]">
                                <img
                                    src="https://paintserum.com/assets/images/site_logo/logo-d.png"
                                    alt="Client 2 logo"
                                    loading="lazy"
                                    class="dark:hidden" />
                                <img
                                    src="https://paintserum.com/assets/images/site_logo/logo-l.png"
                                    alt="Client 2 logo"
                                    loading="lazy"
                                    class="hidden dark:inline-block" />
                            </figure>
                            <figure class="min-w-[140px] md:min-w-[201px]">
                                <img
                                    src="https://root-care.co.in/images/root-logo.png"
                                    alt="Client 3 logo"
                                    loading="lazy"
                                    class="dark:hidden" />
                                <img
                                    src="https://root-care.co.in/images/root-logo.png"
                                    alt="Client 3 logo"
                                    loading="lazy"
                                    class="hidden dark:inline-block" />
                            </figure>
                            <figure class="min-w-[140px] md:min-w-[201px]">
                                <img
                                    src="https://kirtiautoconsultant.in/assets/images/logo.png"
                                    alt="Client 4 logo"
                                    loading="lazy"
                                    class="dark:hidden" />
                                <img
                                    src="https://kirtiautoconsultant.in/assets/images/logo-l.png"
                                    alt="Client 4 logo"
                                    loading="lazy"
                                    class="hidden dark:inline-block" />
                            </figure>
                            <figure class="min-w-[140px] md:min-w-[201px]">
                                <img
                                    src="https://drsanguledentalcare.com/images/resources/logo-1-1.png"
                                    alt="Client 5 logo"
                                    loading="lazy"
                                    class="dark:hidden" />
                                <img
                                    src="https://drsanguledentalcare.com/images/resources/logo-1-1.png"
                                    alt="Client 5 logo"
                                    loading="lazy"
                                    class="hidden dark:inline-block" />
                            </figure>
                            <figure class="min-w-[140px] md:min-w-[201px]">
                                <img
                                    src="https://svplacement.in/svlogo.png"
                                    alt="Client 5 logo"
                                    loading="lazy"
                                    class="dark:hidden" />
                                <img
                                    src="https://svplacement.in/svlogo.png"
                                    alt="Client 5 logo"
                                    loading="lazy"
                                    class="hidden dark:inline-block" />
                            </figure>
                            <figure class="min-w-[140px] md:min-w-[201px]">
                                <img
                                    src="https://stafflink.xirademo.com/assets/logo2-DmVPM1du.png"
                                    alt="Client 5 logo"
                                    loading="lazy"
                                    class="dark:hidden" />
                                <img
                                    src="https://stafflink.xirademo.com/assets/logo2-DmVPM1du.png"
                                    alt="Client 5 logo"
                                    loading="lazy"
                                    class="hidden dark:inline-block" />
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- =========================
Solutions section
===========================-->
    <section
        class="pt-14 md:pt-16 lg:pt-[88px] xl:pt-[100px] pb-14 md:pb-16 lg:pb-[10px] xl:pb-[10px]">
        <div class="main-container">
            <div class="grid grid-cols-12 xl:items-start items-center xl:gap-[100px] gap-y-[100px]">

                <div class="col-span-12 xl:col-span-6">
                    <figure data-ns-animate data-delay="0.7" class="max-w-[592px] mx-auto w-full">
                        <img src="images/home-page-4/cloud-solution.png" alt="about" class="w-full" />
                    </figure>
                </div>

                <div class="col-span-12 xl:col-span-6">
                    <div class="xl:max-w-full max-w-[600px] mx-auto xl:mx-0 text-center xl:text-left">
                        <span data-ns-animate data-delay="0.1" class="badge badge-cyan">About Mohphret Technologies</span>

                        <div class="mt-5 space-y-3 mb-8">
                            <h2 data-ns-animate data-delay="0.2">
                                Empowering Businesses with Genuine Web & Cloud Solutions
                            </h2>
                            <p data-ns-animate data-delay="0.3" class="max-w-[600px] mx-auto xl:mx-0">
                                At Mohphret Technologies LLP, we deliver high-performance web hosting, cloud, and SaaS infrastructure solutions designed for speed, security, and reliability — helping businesses build their digital future with confidence.
                            </p>
                        </div>

                        <div class="flex flex-col items-center sm:flex-row gap-9 max-w-[550px] w-full mb-14 mx-auto xl:mx-0">
                            <div
                                data-ns-animate
                                data-delay="0.4"
                                class="flex flex-1 items-center justify-center gap-4 max-w-[250px] w-full">
                                <div class="relative size-[70px]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="70" height="68" viewBox="0 0 70 68" fill="none">
                                        <path
                                            d="M65.75 32.5C65.75 50.4493 51.1993 65 33.25 65C15.3007 65 0.75 50.4493 0.75 32.5C0.75 14.5507 15.3007 0 33.25 0C51.1993 0 65.75 14.5507 65.75 32.5ZM5.625 32.5C5.625 47.7569 17.9931 60.125 33.25 60.125C48.5069 60.125 60.875 47.7569 60.875 32.5C60.875 17.2431 48.5069 4.875 33.25 4.875C17.9931 4.875 5.625 17.2431 5.625 32.5Z"
                                            class="fill-white dark:fill-[#070B10]" />
                                        <path
                                            d="M33.25 2.4375C33.25 1.09131 34.3428 -0.00950909 35.6852 0.0913598C39.9868 0.414576 44.1895 1.59165 48.0447 3.5627C52.6248 5.90436 56.5837 9.29976 59.5957 13.4697C62.6078 17.6396 64.587 22.465 65.3707 27.549C66.1543 32.6329 65.72 37.8303 64.1034 42.7137C62.4868 47.5971 59.7341 52.027 56.0717 55.6392C52.4093 59.2513 47.9418 61.9425 43.0365 63.4915C38.1313 65.0405 32.9284 65.403 27.8557 64.5492C23.5859 63.8305 19.511 62.2674 15.8663 59.9601C14.7289 59.24 14.5087 57.7046 15.312 56.6243C16.1153 55.544 17.6372 55.3297 18.7841 56.0346C21.8023 57.8898 25.1562 59.1513 28.6649 59.7418C32.9766 60.4676 37.3991 60.1594 41.5685 58.8428C45.738 57.5262 49.5354 55.2386 52.6484 52.1683C55.7615 49.0979 58.1013 45.3325 59.4754 41.1816C60.8495 37.0308 61.2187 32.613 60.5526 28.2916C59.8865 23.9702 58.2041 19.8687 55.6439 16.3242C53.0836 12.7798 49.7186 9.89371 45.8255 7.90329C42.6575 6.28361 39.2135 5.29467 35.6844 4.98246C34.3434 4.86384 33.25 3.78369 33.25 2.4375Z"
                                            fill="#864FFE" />
                                    </svg>
                                    <p class="absolute inset-0 flex items-center justify-center text-heading-6 font-normal text-secondary dark:text-accent">
                                        <span data-counter data-number="95" data-speed="1000" data-interval="200" data-rooms="2">95</span>
                                        <span class="font-inherit">%</span>
                                    </p>
                                </div>
                                <p class="text-secondary text-tagline-1 font-medium dark:text-accent">
                                    Faster, more reliable hosting.
                                </p>
                            </div>

                            <div
                                data-ns-animate
                                data-delay="0.5"
                                class="flex flex-1 items-center gap-4 max-w-[227px] w-full">
                                <div class="relative size-[70px]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="70" height="68" viewBox="0 0 70 68" fill="none">
                                        <path
                                            d="M65.75 32.5C65.75 50.4493 51.1993 65 33.25 65C15.3007 65 0.75 50.4493 0.75 32.5C0.75 14.5507 15.3007 0 33.25 0C51.1993 0 65.75 14.5507 65.75 32.5ZM5.625 32.5C5.625 47.7569 17.9931 60.125 33.25 60.125C48.5069 60.125 60.875 47.7569 60.875 32.5C60.875 17.2431 48.5069 4.875 33.25 4.875C17.9931 4.875 5.625 17.2431 5.625 32.5Z"
                                            class="fill-white dark:fill-[#070B10]" />
                                        <path
                                            d="M33.25 2.4375C33.25 1.09131 34.3428 -0.00950909 35.6852 0.0913598C39.9868 0.414576 44.1895 1.59165 48.0447 3.5627C52.6248 5.90436 56.5837 9.29976 59.5957 13.4697C62.6078 17.6396 64.587 22.465 65.3707 27.549C66.1543 32.6329 65.72 37.8303 64.1034 42.7137C62.4868 47.5971 59.7341 52.027 56.0717 55.6392C52.4093 59.2513 47.9418 61.9425 43.0365 63.4915C38.1313 65.0405 32.9284 65.403 27.8557 64.5492C23.5859 63.8305 19.511 62.2674 15.8663 59.9601C14.7289 59.24 14.5087 57.7046 15.312 56.6243C16.1153 55.544 17.6372 55.3297 18.7841 56.0346C21.8023 57.8898 25.1562 59.1513 28.6649 59.7418C32.9766 60.4676 37.3991 60.1594 41.5685 58.8428C45.738 57.5262 49.5354 55.2386 52.6484 52.1683C55.7615 49.0979 58.1013 45.3325 59.4754 41.1816C60.8495 37.0308 61.2187 32.613 60.5526 28.2916C59.8865 23.9702 58.2041 19.8687 55.6439 16.3242C53.0836 12.7798 49.7186 9.89371 45.8255 7.90329C42.6575 6.28361 39.2135 5.29467 35.6844 4.98246C34.3434 4.86384 33.25 3.78369 33.25 2.4375Z"
                                            fill="#C6F56F" />
                                    </svg>
                                    <p class="absolute inset-0 flex items-center justify-center text-heading-6 font-normal text-secondary dark:text-accent">
                                        <span data-counter data-number="120" data-speed="1000" data-interval="100" data-rooms="2">120</span>+
                                    </p>
                                </div>
                                <p class="text-secondary text-tagline-1 font-medium dark:text-accent">
                                    Active websites we host.
                                </p>
                            </div>
                        </div>

                        <div data-ns-animate data-delay="0.6">
                            <a href="about-us" class="btn btn-secondary btn-md dark:btn-accent hover:btn-primary">
                                <span>Learn More About Us</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!--============================= 
What We Offer Services Section
=============================== -->
    <section class="lg:pb-[10px] xl:pb-[10px]">
        <div
            data-ns-animate
            data-delay="0.1"
            class="max-w-[1440px] bg-background-3 dark:bg-background-7 rounded-[30px] py-20 md:py-[100px] mx-auto">
            <div class="main-container">
                <div class=" mb-5 md:mb-[50px] space-y-3 text-center">
                    <span data-ns-animate data-delay="0.1" class="badge badge-cyan">What we offer</span>

                    <h2 data-ns-animate data-delay="0.2" style="max-width: 900px; margin: 0 auto;">
                        Comprehensive Services to Build, Launch, and Scale Your Digital Solutions
                    </h2>
                    <p data-ns-animate data-delay="0.3" class="max-w-[744px] mx-auto pb-8">
                        From custom software development to cloud infrastructure management, we provide end-to-end services that empower businesses to innovate, streamline operations, and achieve their digital transformation goals.
                    </p>
                </div>
                <div class="flex flex-col md:flex-row items-start gap-y-24 gap-x-[140px]">
                    <div
                        class="w-full lg:flex-1 lg:sticky lg:top-28 lg:max-w-full max-w-[520px] lg:mx-0 mx-auto text-center lg:text-left space-y-7 lg:space-y-14">

                        <div class="space-y-2 md:max-w-[595px]">
                            <h2 data-ns-animate data-delay="0.4">IT & Software Solutions</h2>
                            <p data-ns-animate data-delay="0.5">
                                We provide a comprehensive range of IT and software services designed to help businesses innovate, streamline operations, and achieve their digital transformation goals.
                            </p>
                            <a href="services/it-software-solutions" class="btn btn-secondary btn-md dark:btn-accent hover:btn-primary mt-4">
                                <span>Explore All Services</span>
                            </a>
                        </div>
                    </div>
                    <div
                        class="w-full lg:flex-1 stack-cards js-stack-cards lg:max-w-full md:max-w-[65%] max-w-[90%] lg:mx-0 mx-auto">

                        <?php
                        $sql_it = "SELECT * FROM services WHERE category = 'IT & Software Solutions' LIMIT 5";
                        $result_it = $conn->query($sql_it);

                        while ($row_it = $result_it->fetch_assoc()) {
                        ?>
                            <div
                                class="stack-cards__item js-stack-cards__item border border-stroke-1/90 dark:border-stroke-5 bg-white dark:bg-background-6 rounded-[20px] space-y-6 p-8 max-sm:min-h-[255px]">
                                <span class="block ns-shape-34 text-heading-2 text-secondary dark:text-accent"></span>
                                <div class="space-y-2">
                                    <h3 class="text-heading-5"><?php echo $row_it['service_name']; ?></h3>
                                    <?php
                                    $desc = strip_tags($row_it['description']);
                                    $max = 120;
                                    if (mb_strlen($desc) > $max) {
                                        $short = mb_substr($desc, 0, $max);
                                        $lastSpace = mb_strrpos($short, ' ');
                                        if ($lastSpace !== false) $short = mb_substr($short, 0, $lastSpace);
                                        echo '<p>' . htmlspecialchars($short, ENT_QUOTES, 'UTF-8') . '...</p>';
                                    } else {
                                        echo '<p>' . htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') . '</p>';
                                    }
                                    ?>
                                </div>
                                <a href="service/<?php echo $row_it['slug']; ?>" class="btn btn-primary btn-md dark:btn-accent hover:btn-secondary mt-4">
                                    <span>Read More</span>
                                </a>
                            </div>
                        <?php
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="lg:pb-[10px] xl:pb-[10px]">
        <div
            data-ns-animate
            data-delay="0.1"
            class="max-w-[1440px] bg-background-3 dark:bg-background-7 rounded-[30px] py-20 md:py-[100px] mx-auto">
            <div class="main-container">
                <div class="flex flex-col md:flex-row items-start gap-y-24 gap-x-[140px]">
                    <div
                        class="w-full lg:flex-1 lg:sticky lg:top-28 lg:max-w-full max-w-[520px] lg:mx-0 mx-auto text-center lg:text-left space-y-7 lg:space-y-14">
                        <div class="space-y-2 md:max-w-[595px]">
                            <h2 data-ns-animate data-delay="0.4">Web & Design Services</h2>
                            <p data-ns-animate data-delay="0.5">
                                We provide a comprehensive range of web and design services designed to help businesses innovate, streamline operations, and achieve their digital transformation goals.
                            </p>
                            <a href="services/web-design-services" class="btn btn-secondary btn-md dark:btn-accent hover:btn-primary mt-4">
                                <span>Explore All Services</span>
                            </a>
                        </div>
                    </div>
                    <div
                        class="w-full lg:flex-1 stack-cards js-stack-cards lg:max-w-full md:max-w-[65%] max-w-[90%] lg:mx-0 mx-auto">

                        <?php
                        $sql_it = "SELECT * FROM services WHERE category = 'Web & Design Services' LIMIT 5";
                        $result_it = $conn->query($sql_it);

                        while ($row_it = $result_it->fetch_assoc()) {
                        ?>
                            <div
                                class="stack-cards__item js-stack-cards__item border border-stroke-1/90 dark:border-stroke-5 bg-white dark:bg-background-6 rounded-[20px] space-y-6 p-8 max-sm:min-h-[255px]">
                                <span class="block ns-shape-34 text-heading-2 text-secondary dark:text-accent"></span>
                                <div class="space-y-2">
                                    <h3 class="text-heading-5"><?php echo $row_it['service_name']; ?></h3>
                                    <?php
                                    $desc = strip_tags($row_it['description']);
                                    $max = 120;
                                    if (mb_strlen($desc) > $max) {
                                        $short = mb_substr($desc, 0, $max);
                                        $lastSpace = mb_strrpos($short, ' ');
                                        if ($lastSpace !== false) $short = mb_substr($short, 0, $lastSpace);
                                        echo '<p>' . htmlspecialchars($short, ENT_QUOTES, 'UTF-8') . '...</p>';
                                    } else {
                                        echo '<p>' . htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') . '</p>';
                                    }
                                    ?>
                                </div>
                                <a href="service/<?php echo $row_it['slug']; ?>" class="btn btn-primary btn-md dark:btn-accent hover:btn-secondary mt-4">
                                    <span>Read More</span>
                                </a>
                            </div>
                        <?php
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="lg:pb-[10px] xl:pb-[10px]">
        <div
            data-ns-animate
            data-delay="0.1"
            class="max-w-[1440px] bg-background-3 dark:bg-background-7 rounded-[30px] py-20 md:py-[100px] mx-auto">
            <div class="main-container">
                <div class="flex flex-col md:flex-row items-start gap-y-24 gap-x-[140px]">
                    <div
                        class="w-full lg:flex-1 lg:sticky lg:top-28 lg:max-w-full max-w-[520px] lg:mx-0 mx-auto text-center lg:text-left space-y-7 lg:space-y-14">

                        <div class="space-y-2 md:max-w-[595px]">
                            <h2 data-ns-animate data-delay="0.4">Digital Marketing Services</h2>
                            <p data-ns-animate data-delay="0.5">
                                We provide a comprehensive range of digital marketing services designed to help businesses innovate, streamline operations, and achieve their digital transformation goals.
                            </p>
                            <a href="services/digital-marketing" class="btn btn-secondary btn-md dark:btn-accent hover:btn-primary mt-4">
                                <span>Explore All Services</span>
                            </a>
                        </div>
                    </div>
                    <div
                        class="w-full lg:flex-1 stack-cards js-stack-cards lg:max-w-full md:max-w-[65%] max-w-[90%] lg:mx-0 mx-auto">

                        <?php
                        $sql_it = "SELECT * FROM services WHERE category = 'Digital Marketing Services' LIMIT 5";
                        $result_it = $conn->query($sql_it);

                        while ($row_it = $result_it->fetch_assoc()) {
                        ?>
                            <div
                                class="stack-cards__item js-stack-cards__item border border-stroke-1/90 dark:border-stroke-5 bg-white dark:bg-background-6 rounded-[20px] space-y-6 p-8 max-sm:min-h-[255px]">
                                <span class="block ns-shape-34 text-heading-2 text-secondary dark:text-accent"></span>
                                <div class="space-y-2">
                                    <h3 class="text-heading-5"><?php echo $row_it['service_name']; ?></h3>
                                    <?php
                                    $desc = strip_tags($row_it['description']);
                                    $max = 120;
                                    if (mb_strlen($desc) > $max) {
                                        $short = mb_substr($desc, 0, $max);
                                        $lastSpace = mb_strrpos($short, ' ');
                                        if ($lastSpace !== false) $short = mb_substr($short, 0, $lastSpace);
                                        echo '<p>' . htmlspecialchars($short, ENT_QUOTES, 'UTF-8') . '...</p>';
                                    } else {
                                        echo '<p>' . htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') . '</p>';
                                    }
                                    ?>
                                </div>
                                <a href="service/<?php echo $row_it['slug']; ?>" class="btn btn-primary btn-md dark:btn-accent hover:btn-secondary mt-4">
                                    <span>Read More</span>
                                </a>
                            </div>
                        <?php
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================
Our Success section
===========================-->
    <section class="pt-14 md:pt-16 lg:pt-[88px] xl:pt-[100px] pb-14 md:pb-16 lg:pb-[88px] xl:pb-[100px]">
        <div class="main-container">
            <div class="mb-14 md:mb-[70px] space-y-3 text-center">
                <h2 data-ns-animate data-delay="0.2">
                    Over a decade of digital innovation.
                </h2>
                <p data-ns-animate data-delay="0.3" class="max-w-[744px] mx-auto">
                    Mohphret Technologies LLP has been at the forefront of delivering cutting-edge web hosting, cloud, and SaaS solutions that empower businesses worldwide to thrive in the digital age.
                </p>
            </div>

            <div data-ns-animate data-delay="0.5"
                class="flex py-6 bg-secondary dark:bg-background-6 rounded-[20px] flex-col gap-y-6 md:flex-row items-center justify-center [&>*:not(:last-child)]:max-md:border-b [&>*:not(:last-child)]:md:border-r [&>*:not(:last-child)]:max-md:border-b-accent/20 dark:[&>*:not(:last-child)]:max-md:border-b-stroke-5 [&>*:not(:last-child)]:md:border-r-accent/20 dark:[&>*:not(:last-child)]:md:border-r-stroke-5">
                <div class="py-6 space-y-6 flex-1">
                    <div class="w-20 h-[52px] bg-ns-yellow rounded-full mx-auto flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M22 11.0799V11.9999C21.9988 14.1563 21.3005 16.2545 20.0093 17.9817C18.7182 19.7088 16.9033 20.9723 14.8354 21.5838C12.7674 22.1952 10.5573 22.1218 8.53447 21.3744C6.51168 20.6271 4.78465 19.246 3.61096 17.4369C2.43727 15.6279 1.87979 13.4879 2.02168 11.3362C2.16356 9.18443 2.99721 7.13619 4.39828 5.49694C5.79935 3.85768 7.69279 2.71525 9.79619 2.24001C11.8996 1.76477 14.1003 1.9822 16.07 2.85986"
                                stroke="#1A1A1C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M22 4L12 14.01L9 11.01" stroke="#1A1A1C" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>

                    <h3
                        class="text-white flex items-center justify-center text-center text-xl leading-[1.5] font-normal">
                        <span data-counter data-number="80" data-speed="1000" data-interval="180" data-rooms="2"
                            data-height-space="2.6">20</span>+
                        Projects completed
                    </h3>
                </div>
                <div class="py-6 space-y-6 flex-1">
                    <div class="w-20 h-[52px] bg-ns-cyan rounded-full mx-auto flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M23 21.0009V19.0009C22.9993 18.1146 22.7044 17.2536 22.1614 16.5532C21.6184 15.8527 20.8581 15.3524 20 15.1309"
                                stroke="#1A1A1C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21"
                                stroke="#1A1A1C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M16 3.13086C16.8604 3.35116 17.623 3.85156 18.1676 4.55317C18.7122 5.25478 19.0078 6.11769 19.0078 7.00586C19.0078 7.89403 18.7122 8.75694 18.1676 9.45855C17.623 10.1602 16.8604 10.6606 16 10.8809"
                                stroke="#1A1A1C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z"
                                stroke="#1A1A1C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>

                    <h3
                        class="text-white flex items-center justify-center gap-0.5 text-center text-xl leading-[1.5] font-normal">
                        <span data-counter data-number="12" data-speed="1500" data-interval="180" data-du data-rooms="2"
                            data-height-space="2.6">12</span>
                        Team members
                    </h3>
                </div>
                <div class="py-6 space-y-6 flex-1">
                    <div class="w-20 h-[52px] bg-ns-red rounded-full mx-auto flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M7 22H4C3.46957 22 2.96086 21.7893 2.58579 21.4142C2.21071 21.0391 2 20.5304 2 20V13C2 12.4696 2.21071 11.9609 2.58579 11.5858C2.96086 11.2107 3.46957 11 4 11H7M14 9V5C14 4.20435 13.6839 3.44129 13.1213 2.87868C12.5587 2.31607 11.7956 2 11 2L7 11V22H18.28C18.7623 22.0055 19.2304 21.8364 19.5979 21.524C19.9654 21.2116 20.2077 20.7769 20.28 20.3L21.66 11.3C21.7035 11.0134 21.6842 10.7207 21.6033 10.4423C21.5225 10.1638 21.3821 9.90629 21.1919 9.68751C21.0016 9.46873 20.7661 9.29393 20.5016 9.17522C20.2371 9.0565 19.9499 8.99672 19.66 9H14Z"
                                stroke="#1A1A1C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>

                    <h3
                        class="text-white flex items-center justify-center gap-0.5 text-center text-xl leading-[1.5] font-normal">
                        <span data-counter data-number="99" data-speed="1500" data-interval="180" data-rooms="2"
                            data-height-space="2.6">99</span>%
                        Satisfied clients
                    </h3>
                </div>
            </div>
        </div>
    </section>
    <!-- =========================
Reviews section
===========================-->
    <section class="xl:py-[100px] md:py-20 py-14 space-y-[70px]">
        <div class="main-container">
            <div class="space-y-5 max-w-[804px] mx-auto text-center">
                <span data-ns-animate data-delay="0.1" class="badge badge-cyan">Reviews</span>
                <div class="space-y-3">
                    <h2 data-ns-animate data-delay="0.2">
                        What Our Clients Say About Us
                    </h2>
                    <p data-ns-animate data-delay="0.3">
                        From startups to enterprises, our clients across India trust Mohphret Technologies LLP
                        for reliable solutions, seamless project delivery, and dedicated support that drives their growth.
                    </p>
                </div>
            </div>
        </div>
        <div>
            <div data-ns-animate data-delay="0.4" class="cards-marquee-container">
                <div class="flex items-center gap-8">
                    <!-- Review 1 -->
                    <div
                        class="bg-background-1/90 hover:bg-white dark:bg-background-5 dark:hover:bg-background-8 hover:shadow-1 transition-colors duration-300 ease-linear rounded-[20px] p-8 min-w-[358px] max-w-[358px] shrink-0 w-full ml-8">
                        <p class="text-wrap">
                            Mohphret built our custom ERP system in record time. The automation features have reduced our manual work by almost 60%! Their support team is always quick to respond.
                        </p>
                        <div class="my-8 h-px w-full bg-stroke-4 dark:bg-stroke-8"></div>
                        <div class="flex items-center gap-3">
                            <div>
                                <h3 class="text-tagline-1 font-medium text-secondary dark:text-accent">
                                    Priya Sharma
                                </h3>
                                <p class="text-tagline-2 text-secondary/60 font-normal dark:text-accent/60">
                                    Operations Head, Bharat Textiles
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Review 2 -->
                    <div
                        class="bg-background-1/90 hover:bg-white dark:bg-background-5 dark:hover:bg-background-8 hover:shadow-1 transition-colors duration-300 ease-linear rounded-[20px] p-8 min-w-[358px] max-w-[358px] shrink-0 w-full">
                        <p class="text-wrap">
                            Excellent web development service! Our e-commerce site now runs smoother and faster. The free 1-year hosting and maintenance was a huge bonus for our startup.
                        </p>
                        <div class="my-8 h-px w-full bg-stroke-4 dark:bg-stroke-8"></div>
                        <div class="flex items-center gap-3">
                            <div>
                                <h3 class="text-tagline-1 font-medium text-secondary dark:text-accent">
                                    Rajesh Patel
                                </h3>
                                <p class="text-tagline-2 text-secondary/60 font-normal dark:text-accent/60">
                                    Founder, CraftKart India
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Review 3 -->
                    <div
                        class="bg-background-1/90 hover:bg-white dark:bg-background-5 dark:hover:bg-background-8 hover:shadow-1 transition-colors duration-300 ease-linear rounded-[20px] p-8 min-w-[358px] max-w-[358px] shrink-0 w-full">
                        <p class="text-wrap">
                            Mohphret Technologies helped us launch our EdTech app with real-time analytics. The team’s commitment and technical expertise truly stand out.
                        </p>
                        <div class="my-8 h-px w-full bg-stroke-4 dark:bg-stroke-8"></div>
                        <div class="flex items-center gap-3">
                            <div>
                                <h3 class="text-tagline-1 font-medium text-secondary dark:text-accent">
                                    Ananya Verma
                                </h3>
                                <p class="text-tagline-2 text-secondary/60 font-normal dark:text-accent/60">
                                    Co-Founder, Learnify India
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Review 4 -->
                    <div
                        class="bg-background-1/90 hover:bg-white dark:bg-background-5 dark:hover:bg-background-8 hover:shadow-1 transition-colors duration-300 ease-linear rounded-[20px] p-8 min-w-[358px] max-w-[358px] shrink-0 w-full">
                        <p class="text-wrap">
                            Their team modernized our legacy system with IoT integration. The impact on efficiency and data insights has been phenomenal. Highly recommend Mohphret!
                        </p>
                        <div class="my-8 h-px w-full bg-stroke-4 dark:bg-stroke-8"></div>
                        <div class="flex items-center gap-3">
                            <div>
                                <h3 class="text-tagline-1 font-medium text-secondary dark:text-accent">
                                    Vivek Reddy
                                </h3>
                                <p class="text-tagline-2 text-secondary/60 font-normal dark:text-accent/60">
                                    IT Manager, Southern PowerTech
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Review 5 -->
                    <div
                        class="bg-background-1/90 hover:bg-white dark:bg-background-5 dark:hover:bg-background-8 hover:shadow-1 transition-colors duration-300 ease-linear rounded-[20px] p-8 min-w-[358px] max-w-[358px] shrink-0 w-full">
                        <p class="text-wrap">
                            The Mohphret team is simply outstanding! From design to deployment, every step was transparent and efficient. Our FinTech platform now runs seamlessly.
                        </p>
                        <div class="my-8 h-px w-full bg-stroke-4 dark:bg-stroke-8"></div>
                        <div class="flex items-center gap-3">
                            <div>
                                <h3 class="text-tagline-1 font-medium text-secondary dark:text-accent">
                                    Neha Kapoor
                                </h3>
                                <p class="text-tagline-2 text-secondary/60 font-normal dark:text-accent/60">
                                    Product Head, PayConnect India
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================
Blog section
===========================-->
    <section class="xl:py-[100px] md:py-20 py-14">
        <div class="main-container">
            <div class="text-center mb-[70px] space-y-5">
                <span data-ns-animate data-delay="0.1" class="badge badge-cyan">Blogs & Articles</span>
                <div class="space-y-3">
                    <h2 data-ns-animate data-delay="0.2">Our Latest News & Insights</h2>
                    <p data-ns-animate data-delay="0.3" class="max-w-[738px] mx-auto">
                        Stay updated with the latest trends, tips, and insights in the world of IT solutions and
                        digital innovation through our informative blogs and articles.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-12 xl:gap-8 md:gap-6 gap-y-6 items-start">
                <?php
                $sql_blog = "SELECT *
                             FROM blogs_and_articles
                             ORDER BY RAND()
                             LIMIT 3";
                $result_blog = $conn->query($sql_blog);
                while ($row = $result_blog->fetch_assoc()) {
                ?>
                    <!-- Blog Card  -->
                    <article data-ns-animate data-delay="0.4" class="col-span-12 md:col-span-6 xl:col-span-4">
                        <div
                            class="bg-background-1 dark:bg-background-6 rounded-[20px] overflow-hidden relative md:min-h-[552px] hscale-100 hover:scale-[102%] transition-transform duration-500 hover:transition-transform hover:duration-500">
                            <figure class="md:min-h-[260px]">
                                <img
                                    src="uploads/blogs-&-articles/<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>"
                                    loading="lazy"
                                    class="w-full h-full object-cover" />
                            </figure>
                            <div class="sm:p-6 p-4 space-y-6">
                                <div class="flex items-center gap-3">
                                    <span class="badge badge-gray-light"> <?php echo htmlspecialchars($row['categories'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <div class="flex items-center gap-2.5">
                                        <span
                                            rel="author"
                                            class="text-tagline-3 font-normal text-secondary/60 dark:text-accent/60">
                                            By <?php echo htmlspecialchars($row['Author'], ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                        <span>
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="5"
                                                height="5"
                                                viewBox="0 0 5 5"
                                                fill="none">
                                                <circle cx="2.5" cy="2.5" r="2.5" fill="#140078ff" />
                                            </svg>
                                        </span>
                                        <time
                                            datetime="2025-03-20"
                                            class="text-tagline-3 font-normal text-secondary/60 dark:text-accent/60">
                                            <?php
                                            $date = new DateTime($row['created_at']);
                                            echo htmlspecialchars($date->format('F j, Y'), ENT_QUOTES, 'UTF-8');
                                            ?>
                                        </time>
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <h3 class="text-heading-5">
                                        <a
                                            href="blog/<?php echo $row['slug']; ?>"
                                            aria-label="Read full article about electronic prescription">
                                            <?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    </h3>
                                    <p>
                                        <?php
                                        $desc = strip_tags($row['short_description']);
                                        $max = 120;
                                        if (mb_strlen($desc) > $max) {
                                            $short = mb_substr($desc, 0, $max);
                                            $lastSpace = mb_strrpos($short, ' ');
                                            if ($lastSpace !== false) $short = mb_substr($short, 0, $lastSpace);
                                            echo htmlspecialchars($short, ENT_QUOTES, 'UTF-8') . '...';
                                        } else {
                                            echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8');
                                        }
                                        ?>
                                    </p>
                                </div>
                                <div>
                                    <a
                                        href="blog/<?php echo $row['slug']; ?>"
                                        class="btn btn-md btn-white hover:btn-secondary dark:hover:btn-accent inline-block dark:btn-white-dark"
                                        aria-label="Read full article about electronic prescription">
                                        <span>Read more</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php
                }
                ?>

            </div>
        </div>
    </section>

    <!-- =========================
FAQ section
===========================-->
    <section class="py-28 dark:bg-background-6">
        <div class="main-container">
            <div class="text-center space-y-5 max-w-[620px] mx-auto mb-[70px]">
                <span data-ns-animate data-delay="0.1" class="badge badge-yellow-v2">Frequently Asked Questions</span>
                <div class="space-y-3">
                    <h2 data-ns-animate data-delay="0.2">Commonly asked questions</h2>
                    <p data-ns-animate data-delay="0.3">
                        Find answers to some of the most frequently asked questions about our services, processes, and how we can help your business thrive in the digital age.
                    </p>
                </div>
            </div>
            <div data-ns-animate data-delay="0.4" class="accordion max-w-[770px] mx-auto space-y-6">
                <?php
                include 'config.php';

                // Fetch all FAQs ordered by display_order
                $sql = "SELECT `id`, `question`, `answer`, `display_order` FROM `faqs` ORDER BY RAND()
                             LIMIT 5";
                $result = $conn->query($sql);
                ?>

                <div class="accordion-wrapper space-y-4">
                    <?php
                    if ($result->num_rows > 0) {
                        $i = 0;
                        while ($row = $result->fetch_assoc()) {
                            $active = ($i === 0) ? 'active-accordion' : ''; // Make first accordion open by default
                    ?>
                            <div class="accordion-item <?= $active ?> bg-background-2 dark:bg-background-5 rounded-[20px] px-4 sm:px-8">
                                <button class="accordion-action flex items-center cursor-pointer justify-between py-4 md:py-8 w-full">
                                    <span class="flex-1 text-left text-heading-6 font-normal text-secondary dark:text-accent">
                                        <?= htmlspecialchars($row['question']) ?>
                                    </span>
                                    <span class="sm:ml-auto ml-2.5 block accordion-arrow">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" width="16" height="16">
                                            <path stroke-opacity="0.8" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"
                                                class="stroke-secondary dark:stroke-accent" />
                                        </svg>
                                    </span>
                                </button>
                                <div class="accordion-content">
                                    <div class="border-t border-t-stroke-2 dark:border-t-stroke-6 pt-6 pb-8">
                                        <p><?= nl2br(htmlspecialchars($row['answer'])) ?></p>
                                    </div>
                                </div>
                            </div>
                    <?php
                            $i++;
                        }
                    } else {
                        echo '<p>No FAQs found.</p>';
                    }
                    ?>
                </div>

            </div>
    </section>

    <?php
    include 'subscribe.php';
    echo '</main>';
    include 'footer.php';
    ?>