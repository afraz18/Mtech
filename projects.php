<?php
$page_title = "Projects - Mohphret Technologies LLP";
$page_description = "Explore our portfolio of innovative projects at Mohphret Technologies LLP, highlighting our expertise in web design, software development, and digital solutions.";
$page_keywords = "Projects, Portfolio, Mohphret Technologies LLP, Web Design, Software Development, Digital Solutions, Case Studies";
include 'header.php';
?>

<main>
    <!-- ======================  
 Page Hero 
====================== -->
    <section class="xl:pt-[180px] md:pt-42 sm:pt-36 pt-32 {=$class}" aria-label="Page hero section">
        <div class="main-container">
            <div class="text-center space-y-2 pb-14 lg:pb-[72px]">
                <span data-ns-animate data-delay="0.1"
                    class="hero-badge text-tagline-1 inline-block text-secondary dark:text-accent">
                    <a href="index.php"
                        class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-300">Home</a>
                    <span class="mx-2">-</span>
                    <a href="projects.php"
                        class="hover:text-primary-500 dark:hover:text-primary-400 transition-colors duration-300">Projects</a>
                </span>
                <h1 data-ns-animate data-delay="0.2" class="font-normal lg:text-heading-2">
                    Selected Projects
                </h1>
                <p class="max-w-[700px] mx-auto mt-4" data-ns-animate data-delay="0.3">

                    Explore our portfolio highlighting diverse industries and innovative solutions. Each project
                    reflects our commitment to design excellence, functionality, and user-centric strategies.
                </p>
            </div>
        </div>
    </section>

    <!-- =========================
 Project Portfolio Section
===========================-->
    <section class="xl:py-[100px] lg:py-[90px] md:py-20 py-16">
        <div class="main-container">

            <div class="mb-14">
                <div class="grid grid-cols-12 lg:gap-14 gap-y-12">

                    <!-- Project 1 -->
                    <div class="col-span-12">
                        <figure data-ns-animate data-delay="0.4" class="space-y-6">
                            <div
                                class="relative w-full max-h-[576px] xl:h-[576px] h-full rounded-[20px] overflow-hidden group">
                                <div
                                    class="absolute inset-0 bg-black/40 z-10 opacity-0 transition-opacity duration-500 ease-in-out group-hover:opacity-100">
                                </div>
                                <img src="images/home-page-15/portfolio-1.jpg"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-all duration-500 ease-in-out"
                                    alt="Cove Skincare Brand" />
                                <a href="case-study-page.html"
                                    class="group-hover:opacity-100 opacity-0 transition-all duration-500 ease-in-out absolute top-[55%] group-hover:top-1/2 -translate-y-1/2 left-1/2 -translate-x-1/2 btn btn-md btn-white dark:btn-accent hover:!btn-white dark:hover:!btn-white-dark group-hover:shadow-3 border-0 transform hover:scale-[102%] z-20">
                                    <span>View Case Study</span>
                                </a>
                            </div>
                            <div
                                class="flex sm:items-center sm:flex-row flex-col sm:gap-4 gap-2 sm:justify-between justify-start">
                                <h3 class="text-heading-6 sm:text-heading-5">Cove</h3>
                                <p class="max-w-[257px] sm:text-right text-left">
                                    Brand & web design for a sustainable skincare company
                                </p>
                            </div>
                        </figure>
                    </div>

                    <!-- Project 2 -->
                    <div class="col-span-12 lg:col-span-6">
                        <figure data-ns-animate data-delay="0.5" class="space-y-6">
                            <div
                                class="relative w-full lg:max-h-[400px] md:max-h-[280px] xl:h-[576px] h-full rounded-[20px] overflow-hidden group">
                                <div
                                    class="absolute inset-0 bg-black/40 z-10 opacity-0 transition-opacity duration-500 ease-in-out group-hover:opacity-100">
                                </div>
                                <img src="images/home-page-15/portfolio-2.jpg"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-all duration-500 ease-in-out"
                                    alt="Studio North Portfolio" />
                                <a href="case-study-page.html"
                                    class="group-hover:opacity-100 opacity-0 transition-all duration-500 ease-in-out absolute top-[55%] group-hover:top-1/2 -translate-y-1/2 left-1/2 -translate-x-1/2 btn btn-md btn-white dark:btn-accent hover:!btn-white dark:hover:!btn-white-dark group-hover:shadow-3 border-0 transform hover:scale-[102%] z-20">
                                    <span>View Case Study</span>
                                </a>
                            </div>
                            <div
                                class="flex sm:items-center sm:flex-row flex-col sm:gap-4 gap-2 sm:justify-between justify-start">
                                <h3 class="text-heading-6 sm:text-heading-5">Studio North</h3>
                                <p class="max-w-[257px] sm:text-right text-left">
                                    Interactive portfolio website for a creative film production house
                                </p>
                            </div>
                        </figure>
                    </div>

                    <!-- Project 3 -->
                    <div class="col-span-12 lg:col-span-6">
                        <figure data-ns-animate data-delay="0.6" class="space-y-6">
                            <div
                                class="relative w-full lg:max-h-[400px] md:max-h-[280px] xl:h-[576px] h-full rounded-[20px] overflow-hidden group">
                                <div
                                    class="absolute inset-0 bg-black/40 z-10 opacity-0 transition-opacity duration-500 ease-in-out group-hover:opacity-100">
                                </div>
                                <img src="images/home-page-15/portfolio-3.jpg" alt="Lumina AI Landing Page"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-all duration-500 ease-in-out" />
                                <a href="case-study-page.html"
                                    class="group-hover:opacity-100 opacity-0 transition-all duration-500 ease-in-out absolute top-[55%] group-hover:top-1/2 -translate-y-1/2 left-1/2 -translate-x-1/2 btn btn-md btn-white dark:btn-accent hover:!btn-white dark:hover:!btn-white-dark group-hover:shadow-3 border-0 transform hover:scale-[102%] z-20">
                                    <span>View Case Study</span>
                                </a>
                            </div>
                            <div
                                class="flex sm:items-center sm:flex-row flex-col sm:gap-4 gap-2 sm:justify-between justify-start">
                                <h3 class="text-heading-6 sm:text-heading-5">Lumina AI</h3>
                                <p class="max-w-[257px] sm:text-right text-left">
                                    Landing page and UI system for a fast-growing AI startup
                                </p>
                            </div>
                        </figure>
                    </div>

                    <!-- Project 4 -->
                    <div class="col-span-12">
                        <figure data-ns-animate data-delay="0.7" class="space-y-6">
                            <div
                                class="relative w-full max-h-[576px] xl:h-[576px] h-full rounded-[20px] overflow-hidden group">
                                <div
                                    class="absolute inset-0 bg-black/40 z-10 opacity-0 transition-opacity duration-500 ease-in-out group-hover:opacity-100">
                                </div>
                                <img src="images/home-page-15/portfolio-4.jpg"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-all duration-500 ease-in-out"
                                    alt="Monaco Type Foundry" />
                                <a href="case-study-page.html"
                                    class="group-hover:opacity-100 opacity-0 transition-all duration-500 ease-in-out absolute top-[55%] group-hover:top-1/2 -translate-y-1/2 left-1/2 -translate-x-1/2 btn btn-md btn-white dark:btn-accent hover:!btn-white dark:hover:!btn-white-dark group-hover:shadow-3 border-0 transform hover:scale-[102%] z-20">
                                    <span>View Case Study</span>
                                </a>
                            </div>
                            <div
                                class="flex sm:items-center sm:flex-row flex-col sm:gap-4 gap-2 sm:justify-between justify-start">
                                <h3 class="text-heading-6 sm:text-heading-5">Monaco Type Foundry</h3>
                                <p class="max-w-[257px] sm:text-right text-left">
                                    E-commerce experience for a modern font shop
                                </p>
                            </div>
                        </figure>
                    </div>

                </div>
            </div>

            <div data-ns-animate data-delay="0.8" class="text-center">
                <a href="our-services-page-01.html"
                    class="btn btn-secondary btn-xl dark:btn-transparent hover:btn-white dark:hover:btn-accent w-[90%] md:w-auto">
                    <span>See All Projects</span>
                </a>
            </div>
        </div>
    </section>

    <?php
    include 'subscribe.php';
    echo '<main>';
    include 'footer.php';
    ?>