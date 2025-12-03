<?php


// Dynamic SEO variables
$page_title = isset($page_title) ? $page_title : "Services - Mohphret Technologies LLP";
$page_description = isset($page_description) ? $page_description : "Mohphret Technologies LLP is a leading IT services and consulting company specializing in digital transformation, software development, and innovative technology solutions.";
$page_keywords = isset($page_keywords) ? $page_keywords : "IT Services, Software Development, Digital Transformation, Mohphret Technologies LLP";
$page_author = isset($page_author) ? $page_author : "Mohphret Technologies LLP";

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
                <span data-ns-animate data-delay="0.2" class="badge badge-yellow-v2">Services</span>

                <h1 data-ns-animate data-delay="0.2" class="font-normal lg:text-heading-2">Our services</h1>
            </div>
        </div>
    </section>

    <!-- =========================
Services section
===========================-->
    <section class="pt-14 md:pt-16 lg:pt-[28px] xl:pt-[10px] pb-24 md:pb-32 lg:pb-24 xl:pb-[20px]">
        <div class="main-container">

            <div class="space-y-[42px] flex flex-wrap gap-4">
                <div
                    data-ns-animate
                    data-delay="0.4"
                    class="p-7 lg:max-w-full lg:p-[42px] rounded-[20px] border border-stroke-1 dark:border-stroke-7 bg-background-1 dark:bg-background-6">
                    <div class="grid grid-cols-12 items-center xl:gap-[100px] lg:gap-20 gap-y-10">
                        <div class="col-span-12 lg:col-span-6">
                            <div class="space-y-8">
                                <div class="space-y-2">
                                    <h3>IT & Software Solutions</h3>
                                    <p class="max-w-[410px] w-full">
                                        We offer comprehensive IT and software solutions tailored to meet the unique needs of businesses across various industries. Our services include custom software development, system integration, cloud computing, and IT consulting to help organizations optimize their operations and drive growth.
                                    </p>
                                </div>
                                <div>
                                    <a
                                        href="services/it-software-solutions"
                                        class="btn hover:btn-primary btn-white dark:btn-transparent btn-md"><span>Read more</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-12 lg:col-span-6">
                            <div class="flex items-center gap-8">
                                <figure class="w-full rounded-2xl overflow-hidden">
                                    <img
                                        src="uploads/category/software-solutions.jpg"
                                        alt="time increase" class="object-cover" />
                                </figure>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    data-ns-animate
                    data-delay="0.5"
                    class="p-7 lg:max-w-full lg:p-[42px] rounded-[20px] border border-stroke-1 dark:border-stroke-7 bg-background-1 dark:bg-background-6">
                    <div class="grid grid-cols-12 items-center xl:gap-[100px] lg:gap-20 gap-y-10">
                        <div class="col-span-12 lg:col-span-6">
                            <div class="flex items-center gap-8">
                                <figure class="w-full rounded-2xl overflow-hidden">
                                    <img
                                        src="uploads/category/web-design.jpg"
                                        alt="time increase" class="object-cover" />
                                </figure>
                            </div>
                        </div>
                        <div class="col-span-12 lg:col-span-6">
                            <div class="space-y-8">
                                <div class="space-y-2">
                                    <h3>Web & Design Services</h3>
                                    <p class="max-w-[493px] w-full">
                                        Our web and design services focus on creating visually appealing and user-friendly websites that effectively communicate your brand message. We specialize in web design, UI/UX design, graphic design, and branding to help businesses establish a strong online presence and engage their target audience.
                                    </p>
                                </div>
                                <div>
                                    <a
                                        href="services/web-design-services"
                                        class="btn hover:btn-primary dark:btn-transparent btn-white btn-md"><span>Read more</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    data-ns-animate
                    data-delay="0.6"
                    class="p-7 lg:max-w-full lg:p-[42px] rounded-[20px] border border-stroke-1 dark:border-stroke-7 bg-background-1 dark:bg-background-6">
                    <div class="grid grid-cols-12 items-center xl:gap-[100px] lg:gap-20 gap-y-10">
                        <div class="col-span-12 lg:col-span-6">
                            <div class="space-y-8">
                                <div class="space-y-2">
                                    <h3>Digital Marketing Services</h3>
                                    <p class="max-w-[380px] w-full">
                                        Our digital marketing services are designed to help businesses increase their online visibility and reach their target audience effectively. We offer a range of services including SEO, PPC advertising, social media marketing, and content marketing to drive traffic and generate leads.
                                    </p>
                                </div>
                                <div>
                                    <a
                                        href="services/digital-marketing"
                                        class="btn hover:btn-primary dark:btn-transparent btn-white btn-md"><span>View more</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-12 lg:col-span-6">
                            <div class="flex items-start gap-8">
                                <div class="space-y-8">
                                    <figure class="w-full rounded-2xl overflow-hidden">
                                        <img
                                            src="uploads/category/digital-marketing.jpg"
                                            alt="time increase" class="object-cover" />
                                    </figure>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <?php
    include 'subscribe.php';
    echo '</main>';
    include 'footer.php';
    ?>